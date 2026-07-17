<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Service/Repositories/ServiceRepositoryInterface.php
 * ============================================================
 *
 * POURQUOI CETTE INTERFACE EXISTE :
 * Déclare le contrat pour la persistance des services (offres prestataires).
 *
 * ============================================================
 */

namespace App\Domain\Service\Repositories;

use App\Domain\Service\Models\Service;
use Illuminate\Support\Collection;

interface ServiceRepositoryInterface
{
    public function trouverParId(string $id): ?Service;

    public function sauvegarder(array $donnees): Service;

    public function supprimer(string $id): bool;

    /**
     * Récupère tous les services d'un prestataire.
     *
     * @param string $prestataireId
     * @return Collection
     */
    public function obtenirParPrestataire(string $prestataireId): Collection;

    /**
     * Récupère tous les services d'une catégorie.
     *
     * @param int $categorieId
     * @return Collection
     */
    public function obtenirParCategorie(int $categorieId): Collection;
}
