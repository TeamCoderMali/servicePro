<?php

/**
 * ============================================================
 * FICHIER : app/Infrastructure/Repositories/UtilisateurRepository.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Implémente le contrat d'accès aux données de l'interface
 * UtilisateurRepositoryInterface en utilisant l'ORM Eloquent de Laravel.
 *
 * QUEL EST SON RÔLE :
 * Exécuter les requêtes SQL sur la table `utilisateurs` et faire les jointures
 * avec `profils_prestataires` pour récupérer les prestataires.
 *
 * POURQUOI CETTE ARCHITECTURE :
 * Placé dans la couche Infrastructure, ce repository isole les détails
 * techniques de l'ORM (Eloquent, requêtes de distance SQL) pour que
 * le domaine et l'application restent propres.
 *
 * ============================================================
 */

namespace App\Infrastructure\Repositories;

use App\Domain\Utilisateur\Repositories\UtilisateurRepositoryInterface;
use App\Domain\Utilisateur\Models\Utilisateur;
use App\Domain\Utilisateur\Enums\TypeUtilisateur;
use App\Domain\Utilisateur\Enums\StatutCompte;
use App\Domain\Prestataire\Enums\StatutKyc;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UtilisateurRepository implements UtilisateurRepositoryInterface
{
    /**
     * Recherche un utilisateur par son identifiant unique (ULID).
     *
     * @param string $id L'ULID de l'utilisateur
     * @return Utilisateur|null
     */
    public function trouverParId(string $id): ?Utilisateur
    {
        return Utilisateur::find($id);
    }

    /**
     * Recherche un utilisateur par son adresse email.
     *
     * @param string $email L'adresse email
     * @return Utilisateur|null
     */
    public function trouverParEmail(string $email): ?Utilisateur
    {
        return Utilisateur::where('email', $email)->first();
    }

    /**
     * Recherche un utilisateur par son code de parrainage unique.
     *
     * @param string $code
     * @return Utilisateur|null
     */
    public function trouverParCodeParrainage(string $code): ?Utilisateur
    {
        return Utilisateur::where('code_parrainage', $code)->first();
    }

    /**
     * Enregistre un nouvel utilisateur ou met à jour un utilisateur existant.
     * Si l'ID n'est pas fourni dans les données, génère un ULID unique.
     *
     * @param array $donnees Données à enregistrer
     * @return Utilisateur Le modèle enregistré
     */
    public function sauvegarder(array $donnees): Utilisateur
    {
        // 1. Génère un ULID pour les nouveaux comptes
        if (!isset($donnees['id'])) {
            $donnees['id'] = (string) Str::ulid();
        }

        // 2. Génère un code de parrainage si non fourni
        if (!isset($donnees['code_parrainage'])) {
            $donnees['code_parrainage'] = strtoupper(Str::random(8));
        }

        // 3. Hash le mot de passe si présent et brut
        if (isset($donnees['mot_de_passe']) && !Str::startsWith($donnees['mot_de_passe'], '$2y$')) {
            $donnees['mot_de_passe'] = bcrypt($donnees['mot_de_passe']);
        }

        // 4. Utilise Eloquent pour enregistrer les données
        return Utilisateur::updateOrCreate(
            ['id' => $donnees['id']],
            $donnees
        );
    }

    /**
     * Récupère la liste de tous les prestataires validés KYC et actifs.
     * Charge également la relation du profil professionnel pour éviter le problème N+1.
     *
     * @param int $limite Nombre maximum de résultats
     * @return Collection Collection d'Utilisateurs prestataires
     */
    public function obtenirPrestatairesActifs(int $limite = 15): Collection
    {
        return Utilisateur::where('type', TypeUtilisateur::PRESTATAIRE)
            ->where('statut', StatutCompte::ACTIF)
            ->whereHas('profilPrestataire', function ($query) {
                $query->where('statut_kyc', StatutKyc::APPROUVE);
            })
            ->with('profilPrestataire')
            ->limit($limite)
            ->get();
    }

    /**
     * Recherche géographique de prestataires dans un rayon donné (km).
     * Utilise la formule mathématique de Haversine pour calculer les distances sphériques sur Terre.
     *
     * @param float $latitude Latitude du centre de recherche (point GPS utilisateur)
     * @param float $longitude Longitude du centre
     * @param int $rayonKm Rayon maximal
     * @return Collection Collection de prestataires avec attribut 'distance' calculé
     */
    public function rechercherPrestatairesProches(float $latitude, float $longitude, int $rayonKm = 20): Collection
    {
        // 6371 représente le rayon de la Terre en kilomètres
        return Utilisateur::where('type', TypeUtilisateur::PRESTATAIRE)
            ->where('statut', StatutCompte::ACTIF)
            ->whereHas('profilPrestataire', function ($query) use ($latitude, $longitude, $rayonKm) {
                $query->where('statut_kyc', StatutKyc::APPROUVE)
                      ->whereNotNull('latitude')
                      ->whereNotNull('longitude')
                      // Formule de Haversine appliquée en SQL brut pour filtrer les lignes
                      ->whereRaw(
                          "(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) <= ?",
                          [$latitude, $longitude, $latitude, $rayonKm]
                      );
            })
            ->with(['profilPrestataire' => function ($query) use ($latitude, $longitude) {
                // Rajoute le calcul de la distance dans les colonnes du profil
                $query->select('*')
                      ->selectRaw(
                          "(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) as distance_km",
                          [$latitude, $longitude, $latitude]
                      );
            }])
            ->get();
    }
}
