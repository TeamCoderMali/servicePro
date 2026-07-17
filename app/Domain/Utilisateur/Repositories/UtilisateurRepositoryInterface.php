<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Utilisateur/Repositories/UtilisateurRepositoryInterface.php
 * ============================================================
 *
 * POURQUOI CETTE INTERFACE EXISTE :
 * Définit le contrat d'accès et de persistance des données pour les utilisateurs.
 * C'est la frontière entre notre logique domaine et l'infrastructure.
 *
 * QUEL EST SON RÔLE :
 * Déclarer les méthodes requises par les cas d'utilisation (Use Cases)
 * pour interagir avec la table des utilisateurs, sans se soucier du moteur
 * de stockage final (MySQL, PostgreSQL, MongoDB ou de simples fichiers mock).
 *
 * POURQUOI CETTE ARCHITECTURE :
 * Dans Clean Architecture / DDD, le domaine définit ses propres besoins d'accès
 * via des interfaces. L'infrastructure réalise ces besoins. Cela s'appelle
 * l'Inversion de Dépendance (DIP - SOLID).
 *
 * POURQUOI CE DESIGN PATTERN :
 * Le Repository Pattern dissocie la logique métier du mécanisme d'accès aux données.
 *
 * ============================================================
 */

namespace App\Domain\Utilisateur\Repositories;

use App\Domain\Utilisateur\Models\Utilisateur;
use Illuminate\Support\Collection;

interface UtilisateurRepositoryInterface
{
    /**
     * Recherche un utilisateur par son identifiant unique (ULID).
     *
     * @param string $id L'ULID de l'utilisateur
     * @return Utilisateur|null L'utilisateur trouvé ou null s'il n'existe pas
     */
    public function trouverParId(string $id): ?Utilisateur;

    /**
     * Recherche un utilisateur par son adresse email.
     * Utile lors de l'authentification.
     *
     * @param string $email L'adresse email à rechercher
     * @return Utilisateur|null
     */
    public function trouverParEmail(string $email): ?Utilisateur;

    /**
     * Recherche un utilisateur par son code de parrainage unique.
     *
     * @param string $code
     * @return Utilisateur|null
     */
    public function trouverParCodeParrainage(string $code): ?Utilisateur;

    /**
     * Enregistre un nouvel utilisateur ou met à jour un utilisateur existant.
     *
     * @param array $donnees Données à enregistrer
     * @return Utilisateur Le modèle enregistré
     */
    public function sauvegarder(array $donnees): Utilisateur;

    /**
     * Récupère la liste de tous les prestataires validés KYC et actifs.
     *
     * @param int $limite Nombre maximum de résultats
     * @return Collection Collection d'Utilisateurs (avec relations profil)
     */
    public function obtenirPrestatairesActifs(int $limite = 15): Collection;

    /**
     * Recherche géographique de prestataires dans un rayon donné (km).
     *
     * @param float $latitude Latitude du centre de recherche
     * @param float $longitude Longitude du centre
     * @param int $rayonKm Rayon de recherche maximal
     * @return Collection
     */
    public function rechercherPrestatairesProches(float $latitude, float $longitude, int $rayonKm = 20): Collection;
}
