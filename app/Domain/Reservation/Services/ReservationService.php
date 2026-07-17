<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Reservation/Services/ReservationService.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Gère les cas d'utilisation complexes du cycle de réservation.
 * C'est ici que sont appliquées les règles métier de facturation,
 * de remboursement lors d'annulation et de libération escrow.
 *
 * ============================================================
 */

namespace App\Domain\Reservation\Services;

use App\Domain\Reservation\Repositories\ReservationRepositoryInterface;
use App\Domain\Utilisateur\Repositories\UtilisateurRepositoryInterface;
use App\Domain\Service\Repositories\ServiceRepositoryInterface;
use App\Domain\Paiement\Repositories\PaiementRepositoryInterface;
use App\Domain\Reservation\DTOs\ReservationDTO;
use App\Domain\Reservation\Models\Reservation;
use App\Domain\Reservation\Enums\StatutReservation;
use App\Domain\Paiement\Enums\TypeTransaction;
use App\Domain\Coupon\Models\Coupon;
use App\Domain\Paiement\Models\Portefeuille;
use App\Exceptions\Domain\ExceptionDomaine;
use App\Exceptions\Domain\ReservationException;
use App\Exceptions\Domain\PaiementException;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReservationService
{
    public function __construct(
        protected ReservationRepositoryInterface $reservationRepository,
        protected UtilisateurRepositoryInterface $utilisateurRepository,
        protected ServiceRepositoryInterface $serviceRepository,
        protected PaiementRepositoryInterface $paiementRepository
    ) {}

    /**
     * Crée une réservation et capture les fonds dans le portefeuille du client (Escrow).
     *
     * @param ReservationDTO $dto
     * @return Reservation
     * @throws ExceptionDomaine
     */
    public function reserver(ReservationDTO $dto): Reservation
    {
        // 1. Récupération du service et du prestataire
        $service = $this->serviceRepository->trouverParId($dto->serviceId);
        if (!$service || !$service->est_actif) {
            throw ReservationException::prestataireIndisponible();
        }

        $prestataire = $this->utilisateurRepository->trouverParId($service->prestataire_id);
        $profilPrestataire = $prestataire->profilPrestataire;

        // 2. Vérifie l'éligibilité du prestataire (KYC valide + disponible)
        if (!$profilPrestataire || !$profilPrestataire->estEligible()) {
            throw ReservationException::prestataireIndisponible();
        }

        // 3. Vérification des créneaux bloqués
        $duree = $service->duree_estimee_minutes ?? 60;
        $debut = $dto->planifieLe;
        $fin = (clone $debut)->addMinutes($duree);

        $isSqlite = DB::connection()->getDriverName() === 'sqlite';
        $creneauOccupe = $profilPrestataire->utilisateur->reservationsPrestataire()
            ->where('statut', StatutReservation::CONFIRME)
            ->where(function ($query) use ($debut, $fin, $isSqlite) {
                $query->where('planifie_le', '<', $fin);
                if ($isSqlite) {
                    $query->whereRaw("datetime(planifie_le, '+' || duree_estimee_minutes || ' minutes') > ?", [$debut->toDateTimeString()]);
                } else {
                    $query->whereRaw("DATE_ADD(planifie_le, INTERVAL duree_estimee_minutes MINUTE) > ?", [$debut]);
                }
            })
            ->exists();

        if ($creneauOccupe) {
            throw ReservationException::creneauIndisponible($debut->toDateTimeString());
        }

        return DB::transaction(function () use ($dto, $service, $profilPrestataire, $duree) {

            // 4. Calcul de la tarification de base
            $montantBase = $service->calculerPrixPourDuree($duree);
            $montantReduction = 0.00;
            $couponId = null;

            // 5. Application du coupon de réduction si présent
            if ($dto->codeCoupon) {
                $coupon = Coupon::where('code', $dto->codeCoupon)->first();
                if ($coupon && $coupon->estValidePour($montantBase, $service->prestataire_id, $service->categorie_id)) {
                    $montantReduction = $coupon->calculerReduction($montantBase);
                    $couponId = $coupon->id;
                    // Incrémente l'usage du coupon
                    $coupon->increment('fois_utilise');
                }
            }

            $montantTotal = $montantBase - $montantReduction;

            // 6. Calcul des commissions de la plateforme
            $tauxCommission = $profilPrestataire->getTauxCommissionApplicable();
            $montantCommission = round($montantTotal * ($tauxCommission / 100), 2);
            $gainsPrestataire = $montantTotal - $montantCommission;

            // 7. Vérification du solde du portefeuille client avant de créer la réservation
            $portefeuilleClient = $this->paiementRepository->trouverPortefeuilleParUtilisateur($dto->clientId);
            if (!$portefeuilleClient) {
                $portefeuilleClient = $this->paiementRepository->initialiserPortefeuille($dto->clientId);
            }
            if ($portefeuilleClient->solde_disponible < $montantTotal) {
                throw PaiementException::soldeInsuffisant($portefeuilleClient->solde_disponible, $montantTotal);
            }

            // 8. Création physique de la réservation
            $reservation = $this->reservationRepository->sauvegarder([
                'client_id' => $dto->clientId,
                'prestataire_id' => $service->prestataire_id,
                'service_id' => $service->id,
                'statut' => StatutReservation::EN_ATTENTE->value,
                'planifie_le' => $dto->planifieLe,
                'duree_estimee_minutes' => $duree,
                'type_intervention' => $dto->typeIntervention,
                'adresse_intervention' => $dto->adresseIntervention,
                'latitude_intervention' => $dto->latitudeIntervention,
                'longitude_intervention' => $dto->longitudeIntervention,
                'notes_client' => $dto->notesClient,
                'montant_base' => $montantBase,
                'montant_reduction' => $montantReduction,
                'montant_total' => $montantTotal,
                'taux_commission' => $tauxCommission,
                'montant_commission' => $montantCommission,
                'gains_prestataire' => $gainsPrestataire,
                'coupon_id' => $couponId,
            ]);

            // 9. Blocage du montant total en Escrow (solde_en_attente) et enregistrement de la transaction de débit
            $portefeuilleClient->bloquerEnEscrow(
                $montantTotal,
                TypeTransaction::PAIEMENT_RESERVATION,
                "Réservation du service : {$service->titre}",
                $reservation
            );

            // Enregistre l'usage historique du coupon
            if ($couponId) {
                $reservation->coupon()->associate($couponId);
                // Crée la ligne d'utilisation
                DB::table('coupon_utilisations')->insert([
                    'coupon_id' => $couponId,
                    'utilisateur_id' => $dto->clientId,
                    'reservation_id' => $reservation->id,
                    'montant_reduit' => $montantReduction,
                    'created_at' => now()
                ]);
            }

            return $reservation;
        });
    }

    /**
     * Valide le service accompli (libération définitive de l'escrow vers le prestataire).
     *
     * @param string $reservationId
     * @return void
     */
    public function validerPrestation(string $reservationId): void
    {
        $reservation = $this->reservationRepository->trouverParId($reservationId);
        if (!$reservation) {
            throw ReservationException::introuvable($reservationId);
        }

        DB::transaction(function () use ($reservation) {

            // 1. Effectue la transition logique
            $reservation->valider();

            // 2. Débloque les fonds de l'escrow client (l'argent quitte définitivement son portefeuille)
            $portefeuilleClient = $this->paiementRepository->trouverPortefeuilleParUtilisateur($reservation->client_id);
            $portefeuilleClient->retirerDeEscrow($reservation->montant_total);

            // 3. Crédite le prestataire de ses gains nets
            $portefeuillePrestataire = $this->paiementRepository->trouverPortefeuilleParUtilisateur($reservation->prestataire_id);
            if (!$portefeuillePrestataire) {
                $portefeuillePrestataire = $this->paiementRepository->initialiserPortefeuille($reservation->prestataire_id);
            }
            $portefeuillePrestataire->crediterDisponible(
                $reservation->gains_prestataire,
                TypeTransaction::LIBERATION_ESCROW,
                "Gains pour prestation réalisée (Réf: {$reservation->reference})",
                $reservation
            );

            // 4. Crédite l'administrateur de la commission
            $adminPortefeuille = Portefeuille::whereHas('utilisateur', function($q) {
                $q->where('type', 'super_admin');
            })->first();

            if ($adminPortefeuille) {
                $adminPortefeuille->crediterDisponible(
                    $reservation->montant_commission,
                    TypeTransaction::COMMISSION,
                    "Commission prélevée sur réservation (Réf: {$reservation->reference})",
                    $reservation
                );
            }

            // 5. Met à jour les statistiques de réputation dénormalisées du prestataire
            $profil = $reservation->prestataire->profilPrestataire;
            if ($profil) {
                $profil->increment('nombre_reservations_terminees');
            }
        });
    }

    /**
     * Annule une réservation en appliquant la politique de remboursement.
     * Si l'annulation est effectuée à moins de 24h du début du service :
     * - Client remboursé à 50%
     * - Prestataire dédommagé à 50% (moins commission plateforme)
     * Sinon :
     * - Client remboursé à 100%
     *
     * @param string $reservationId
     * @param string $auteurId ID de l'auteur de l'annulation
     * @param string $motif
     * @return void
     */
    public function annulerReservation(string $reservationId, string $auteurId, string $motif): void
    {
        $reservation = $this->reservationRepository->trouverParId($reservationId);
        if (!$reservation) {
            throw ReservationException::introuvable($reservationId);
        }

        $auteur = $this->utilisateurRepository->trouverParId($auteurId);

        DB::transaction(function () use ($reservation, $auteur, $motif) {

            $maintenant = now();
            $planifieLe = $reservation->planifie_le;
            $heuresRestantes = $maintenant->diffInHours($planifieLe, false);

            // 1. Transition logique
            $reservation->annuler($auteur->id, $motif);

            // 2. Récupération des portefeuilles
            $portefeuilleClient = $this->paiementRepository->trouverPortefeuilleParUtilisateur($reservation->client_id);
            $portefeuillePrestataire = $this->paiementRepository->trouverPortefeuilleParUtilisateur($reservation->prestataire_id);

            // 3. Politique de remboursement
            if ($auteur->type->value === 'client' && $heuresRestantes < 24) {
                // Annulation tardive client : 50% de frais
                $fraisAnnulation = round($reservation->montant_total * 0.5, 2);
                $remboursementClient = $reservation->montant_total - $fraisAnnulation;

                // Rembourse seulement 50% au client depuis l'escrow vers son solde disponible
                $portefeuilleClient->rembourserDepuisEscrow(
                    $remboursementClient,
                    TypeTransaction::REMBOURSEMENT,
                    "Remboursement partiel (50%) pour annulation tardive (Réf: {$reservation->reference})",
                    $reservation
                );
                // Le reste (frais d'annulation) est retiré de l'escrow
                $portefeuilleClient->retirerDeEscrow($fraisAnnulation);

                // Dédommagement prestataire (50% moins commission)
                $gainsPrestaDedohmagement = round($fraisAnnulation * (1 - ($reservation->taux_commission / 100)), 2);
                $commissionPlateforme = $fraisAnnulation - $gainsPrestaDedohmagement;

                if ($portefeuillePrestataire) {
                    $portefeuillePrestataire->crediterDisponible(
                        $gainsPrestaDedohmagement,
                        TypeTransaction::LIBERATION_ESCROW,
                        "Dédommagement pour annulation tardive client (Réf: {$reservation->reference})",
                        $reservation
                    );
                }

                // Commission admin
                $adminPortefeuille = Portefeuille::whereHas('utilisateur', function($q) {
                    $q->where('type', 'super_admin');
                })->first();
                if ($adminPortefeuille) {
                    $adminPortefeuille->crediterDisponible(
                        $commissionPlateforme,
                        TypeTransaction::COMMISSION,
                        "Frais d'annulation client (Réf: {$reservation->reference})",
                        $reservation
                    );
                }
            } else {
                // Annulation normale (prestataire, admin ou client > 24h) : 100% remboursé
                $portefeuilleClient->rembourserDepuisEscrow(
                    $reservation->montant_total,
                    TypeTransaction::REMBOURSEMENT,
                    "Remboursement intégral de réservation (Réf: {$reservation->reference})",
                    $reservation
                );
            }
        });
    }
}
