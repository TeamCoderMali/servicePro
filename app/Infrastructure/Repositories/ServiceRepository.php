<?php

/**
 * ============================================================
 * FICHIER : app/Infrastructure/Repositories/ServiceRepository.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Implémentation technique du dépôt de services en BDD.
 *
 * ============================================================
 */

namespace App\Infrastructure\Repositories;

use App\Domain\Service\Repositories\ServiceRepositoryInterface;
use App\Domain\Service\Models\Service;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ServiceRepository implements ServiceRepositoryInterface
{
    public function trouverParId(string $id): ?Service
    {
        return Service::with(['prestataire', 'categorie'])->find($id);
    }

    public function sauvegarder(array $donnees): Service
    {
        if (!isset($donnees['id'])) {
            $donnees['id'] = (string) Str::ulid();
        }

        return Service::updateOrCreate(
            ['id' => $donnees['id']],
            $donnees
        );
    }

    public function supprimer(string $id): bool
    {
        $service = Service::find($id);
        if ($service) {
            return $service->delete();
        }
        return false;
    }

    public function obtenirParPrestataire(string $prestataireId): Collection
    {
        return Service::where('prestataire_id', $prestataireId)
            ->with('categorie')
            ->get();
    }

    public function obtenirParCategorie(int $categorieId): Collection
    {
        return Service::where('categorie_id', $categorieId)
            ->where('est_actif', true)
            ->with('prestataire')
            ->get();
    }
}
