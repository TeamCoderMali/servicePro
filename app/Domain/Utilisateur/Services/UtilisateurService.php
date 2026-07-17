<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Utilisateur/Services/UtilisateurService.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Classe de service métier de la couche Domaine. Elle contient toute
 * la logique pure liée au cycle de vie d'un utilisateur.
 *
 * QUEL EST SON RÔLE :
 * Exécuter les cas d'utilisation (Use Cases) comme :
 * - Inscription (avec initialisation portefeuille et lien de parrainage)
 * - Soumission et validation KYC (Know Your Customer)
 * - Activation de la double authentification (2FA)
 *
 * POURQUOI CETTE ARCHITECTURE :
 * Service Layer (Clean Architecture). Isoler la logique métier des controleurs.
 *
 * POURQUOI CE DESIGN PATTERN :
 * Domain Service (DDD) qui coordonne des actions métier à travers plusieurs agrégats
 * (Utilisateur, Portefeuille, Parrainage).
 *
 * ============================================================
 */

namespace App\Domain\Utilisateur\Services;

use App\Domain\Utilisateur\Repositories\UtilisateurRepositoryInterface;
use App\Domain\Paiement\Repositories\PaiementRepositoryInterface;
use App\Domain\Utilisateur\DTOs\InscriptionDTO;
use App\Domain\Utilisateur\Models\Utilisateur;
use App\Domain\Utilisateur\Models\Parrainage;
use App\Domain\Utilisateur\Enums\TypeUtilisateur;
use App\Domain\Utilisateur\Enums\StatutCompte;
use App\Domain\Prestataire\Enums\StatutKyc;
use App\Domain\Prestataire\Enums\StatutDisponibilite;
use App\Exceptions\Domain\UtilisateurException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UtilisateurService
{
    /**
     * Coordonne les dépendances via l'injection par constructeur.
     */
    public function __construct(
        protected UtilisateurRepositoryInterface $utilisateurRepository,
        protected PaiementRepositoryInterface $paiementRepository
    ) {}

    /**
     * Enregistre un nouvel utilisateur sur la plateforme.
     * Cette méthode est transactionnelle car elle crée l'utilisateur,
     * son portefeuille virtuel et gère l'association de parrainage si applicable.
     *
     * @param InscriptionDTO $dto Données structurées d'inscription
     * @return Utilisateur L'utilisateur créé
     * @throws UtilisateurException
     */
    public function inscrire(InscriptionDTO $dto): Utilisateur
    {
        // 1. Vérifie si l'email est déjà utilisé
        if ($this->utilisateurRepository->trouverParEmail($dto->email)) {
            throw UtilisateurException::emailDejaUtilise();
        }

        return DB::transaction(function () use ($dto) {

            // 2. Traitement du parrainage (si un code de parrainage a été fourni)
            $parrainId = null;
            if ($dto->codeParrainageUtilise) {
                $parrain = $this->utilisateurRepository->trouverParCodeParrainage($dto->codeParrainageUtilise);
                if ($parrain) {
                    $parrainId = $parrain->id;
                }
            }

            // 3. Enregistrement de l'utilisateur
            $donneesUtilisateur = $dto->toArray();
            $donneesUtilisateur['parraine_par'] = $parrainId;
            $donneesUtilisateur['statut'] = StatutCompte::EN_ATTENTE->value; // En attente de validation email

            $utilisateur = $this->utilisateurRepository->sauvegarder($donneesUtilisateur);

            // 4. Initialisation automatique de son portefeuille
            $this->paiementRepository->initialiserPortefeuille($utilisateur->id);

            // 5. Si c'est un prestataire, initialise son profil professionnel à vide
            if ($dto->type === TypeUtilisateur::PRESTATAIRE) {
                $utilisateur->profilPrestataire()->create([
                    'id' => (string) Str::ulid(),
                    'statut_kyc' => StatutKyc::NON_SOUMIS->value,
                    'statut_disponibilite' => StatutDisponibilite::DISPONIBLE->value,
                    'abonnement' => 'gratuit',
                ]);
            }

            // 6. Si parrainage valide, enregistre la liaison dans la table parrainages
            if ($parrainId) {
                Parrainage::create([
                    'parrain_id' => $parrainId,
                    'filleul_id' => $utilisateur->id,
                    'statut' => 'en_attente',
                    'created_at' => now(),
                ]);
            }

            return $utilisateur;
        });
    }

    /**
     * Traite la validation ou le rejet du dossier KYC d'un prestataire.
     * Cette action doit uniquement être exécutée par un administrateur.
     *
     * @param string $prestataireId ID du prestataire concerné
     * @param bool $valide Vrai pour approuver, faux pour rejeter
     * @param string|null $rejetMotif Obligatoire en cas de rejet
     * @param string $administrateurId ID de l'administrateur valideur
     * @return void
     */
    public function validerKyc(
        string $prestataireId,
        bool $valide,
        ?string $rejetMotif,
        string $administrateurId
    ): void {
        $prestataire = $this->utilisateurRepository->trouverParId($prestataireId);

        if (!$prestataire || $prestataire->type !== TypeUtilisateur::PRESTATAIRE) {
            throw UtilisateurException::prestataireInexistant();
        }

        $profil = $prestataire->profilPrestataire;
        if (!$profil) {
            throw UtilisateurException::profilProfessionnelInexistant();
        }

        DB::transaction(function () use ($profil, $valide, $rejetMotif, $administrateurId) {
            if ($valide) {
                // Validation
                $profil->update([
                    'statut_kyc' => StatutKyc::APPROUVE->value,
                    'kyc_verifie_le' => now(),
                    'kyc_verifie_par' => $administrateurId
                ]);
            } else {
                // Rejet
                if (empty($rejetMotif)) {
                    throw UtilisateurException::motifRejetObligatoire();
                }
                $profil->update([
                    'statut_kyc' => StatutKyc::REJETE->value,
                    'kyc_verifie_le' => null,
                    'kyc_verifie_par' => $administrateurId
                ]);
            }
        });
    }
}
