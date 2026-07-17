<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Paiement/Services/PaiementService.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Gère toutes les opérations financières de bas niveau comme la liaison
 * avec Stripe, le traitement des recharges et des demandes de retrait.
 *
 * ============================================================
 */

namespace App\Domain\Paiement\Services;

use App\Domain\Paiement\Repositories\PaiementRepositoryInterface;
use App\Domain\Utilisateur\Repositories\UtilisateurRepositoryInterface;
use App\Domain\Paiement\Models\Paiement;
use App\Domain\Paiement\Models\Retrait;
use App\Domain\Paiement\Enums\StatutPaiement;
use App\Domain\Paiement\Enums\TypeTransaction;
use App\Exceptions\Domain\PaiementException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class PaiementService
{
    public function __construct(
        protected PaiementRepositoryInterface $paiementRepository,
        protected UtilisateurRepositoryInterface $utilisateurRepository
    ) {
        // Configure Stripe globalement avec la clé secrète configurée
        Stripe::setApiKey(config('plateforme.paiement.stripe.cle_secrete'));
    }

    /**
     * Initie une recharge de portefeuille via Stripe en créant un Payment Intent.
     *
     * @param string $utilisateurId
     * @param float $montant
     * @return array Informations pour le frontend (client_secret, paiement_id)
     */
    public function initierRecharge(string $utilisateurId, float $montant): array
    {
        $montantMin = (float) config('plateforme.paiement.montant_min', 5.00);
        if ($montant < $montantMin) {
            throw PaiementException::montantTropBas($montantMin);
        }

        $utilisateur = $this->utilisateurRepository->trouverParId($utilisateurId);
        if (!$utilisateur) {
            throw new \RuntimeException("Utilisateur inexistant.");
        }

        // Stripe attend des montants en centimes d'euros (ex: 10.00€ = 1000 centimes)
        $centimes = (int) round($montant * 100);

        try {
            // Crée le PaymentIntent Stripe
            $intent = PaymentIntent::create([
                'amount' => $centimes,
                'currency' => strtolower(config('plateforme.devise', 'EUR')),
                'metadata' => [
                    'utilisateur_id' => $utilisateurId,
                    'type_operation' => 'recharge_portefeuille',
                ],
            ]);

            return [
                'intent_id' => $intent->id,
                'client_secret' => $intent->client_secret,
                'montant' => $montant,
            ];
        } catch (\Exception $e) {
            throw PaiementException::erreurPasserelle($e->getMessage());
        }
    }

    /**
     * Confirme et applique la recharge de portefeuille suite à un webhook Stripe de succès.
     *
     * @param string $intentId
     * @param array $donneesBrutes Réponse Stripe brute pour audit log
     * @return void
     */
    public function completerRechargeStripe(string $intentId, array $donneesBrutes): void
    {
        DB::transaction(function () use ($intentId, $donneesBrutes) {

            $intent = PaymentIntent::retrieve($intentId);
            if ($intent->status !== 'succeeded') {
                return;
            }

            $utilisateurId = $intent->metadata->utilisateur_id ?? null;
            if (!$utilisateurId) {
                return;
            }

            $montant = $intent->amount / 100; // Conversion en euros

            $portefeuille = $this->paiementRepository->trouverPortefeuilleParUtilisateur($utilisateurId);
            if (!$portefeuille) {
                $portefeuille = $this->paiementRepository->initialiserPortefeuille($utilisateurId);
            }

            // Crédite le portefeuille de l'utilisateur
            $portefeuille->crediterDisponible(
                $montant,
                TypeTransaction::RECHARGE_PORTEFEUILLE,
                "Recharge de portefeuille par carte bancaire (Réf Stripe: {$intentId})"
            );
        });
    }

    /**
     * Demande un retrait de fonds (crée une demande de virement).
     *
     * @param string $prestataireId
     * @param float $montant
     * @param string $methode virement_bancaire ou paypal
     * @param array $coordonnees IBAN, BIC, ou email PayPal
     * @return Retrait
     */
    public function demanderRetrait(string $prestataireId, float $montant, string $methode, array $coordonnees): Retrait
    {
        $retraitMin = (float) config('plateforme.paiement.retrait_min', 20.00);
        if ($montant < $retraitMin) {
            throw PaiementException::retraitMinimumNonAtteint($retraitMin);
        }

        $portefeuille = $this->paiementRepository->trouverPortefeuilleParUtilisateur($prestataireId);
        if (!$portefeuille || $portefeuille->solde_disponible < $montant) {
            throw PaiementException::soldeInsuffisant($portefeuille ? $portefeuille->solde_disponible : 0.00, $montant);
        }

        return DB::transaction(function () use ($prestataireId, $montant, $methode, $coordonnees, $portefeuille) {

            // 1. Calcule les frais de retrait de la plateforme
            $tauxFrais = (float) config('plateforme.commission.frais_retrait', 1.5);
            $frais = round($montant * ($tauxFrais / 100), 2);
            $montantNet = $montant - $frais;

            // 2. Débite immédiatement le solde disponible du portefeuille
            $portefeuille->debiterDisponible(
                $montant,
                TypeTransaction::RETRAIT,
                "Demande de retrait de fonds"
            );

            // 3. Enregistre la demande de retrait en attente de traitement bancaire
            return $this->paiementRepository->sauvegarderRetrait([
                'prestataire_id' => $prestataireId,
                'montant' => $montant,
                'frais' => $frais,
                'montant_net' => $montantNet,
                'methode' => $methode,
                'coordonnees_bancaires' => $coordonnees, // Sera chiffré automatiquement par le cast
                'statut' => 'en_attente',
            ]);
        });
    }

    /**
     * Traite et valide une demande de retrait en attente.
     *
     * @param string $retraitId
     * @param string $administrateurId
     * @param bool $valider
     * @param string|null $notesAdmin
     * @return void
     */
    public function traiterDemandeRetrait(
        string $retraitId,
        string $administrateurId,
        bool $valider,
        ?string $notesAdmin = null
    ): void {
        $retrait = $this->paiementRepository->trouverRetraitParId($retraitId);
        if (!$retrait || $retrait->statut !== 'en_attente') {
            throw new \RuntimeException("La demande de retrait n'est pas traitable ou n'existe pas.");
        }

        DB::transaction(function () use ($retrait, $administrateurId, $valider, $notesAdmin) {
            if ($valider) {
                // Marque le virement comme effectué
                $retrait->update([
                    'statut' => 'effectue',
                    'traite_par' => $administrateurId,
                    'traite_le' => now(),
                    'notes_admin' => $notesAdmin,
                ]);
            } else {
                // Rejet : on rembourse le prestataire sur son portefeuille disponible
                $retrait->update([
                    'statut' => 'echoue',
                    'traite_par' => $administrateurId,
                    'traite_le' => now(),
                    'notes_admin' => $notesAdmin ?? "Retrait refusé par l'administrateur.",
                ]);

                $portefeuille = $this->paiementRepository->trouverPortefeuilleParUtilisateur($retrait->prestataire_id);
                if ($portefeuille) {
                    $portefeuille->crediterDisponible(
                        $retrait->montant,
                        TypeTransaction::AJUSTEMENT_ADMIN,
                        "Retour de fonds suite au rejet du retrait"
                    );
                }
            }
        });
    }
}
