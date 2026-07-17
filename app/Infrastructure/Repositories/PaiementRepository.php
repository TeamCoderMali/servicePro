<?php

/**
 * ============================================================
 * FICHIER : app/Infrastructure/Repositories/PaiementRepository.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Implémentation technique du dépôt de données de la finance.
 *
 * ============================================================
 */

namespace App\Infrastructure\Repositories;

use App\Domain\Paiement\Repositories\PaiementRepositoryInterface;
use App\Domain\Paiement\Models\Paiement;
use App\Domain\Paiement\Models\Portefeuille;
use App\Domain\Paiement\Models\Retrait;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PaiementRepository implements PaiementRepositoryInterface
{
    public function trouverParId(string $id): ?Paiement
    {
        return Paiement::find($id);
    }

    public function trouverParIntentId(string $intentId): ?Paiement
    {
        return Paiement::where('passerelle_intent_id', $intentId)->first();
    }

    public function sauvegarderPaiement(array $donnees): Paiement
    {
        if (!isset($donnees['id'])) {
            $donnees['id'] = (string) Str::ulid();
        }

        return Paiement::updateOrCreate(
            ['id' => $donnees['id']],
            $donnees
        );
    }

    public function trouverPortefeuilleParUtilisateur(string $utilisateurId): ?Portefeuille
    {
        return Portefeuille::where('utilisateur_id', $utilisateurId)->first();
    }

    public function initialiserPortefeuille(string $utilisateurId): Portefeuille
    {
        return Portefeuille::firstOrCreate(
            ['utilisateur_id' => $utilisateurId],
            [
                'id' => (string) Str::ulid(),
                'solde_disponible' => 0.00,
                'solde_en_attente' => 0.00,
                'total_gagne' => 0.00,
                'total_depense' => 0.00,
                'devise' => config('plateforme.devise', 'EUR'),
            ]
        );
    }

    public function trouverRetraitParId(string $id): ?Retrait
    {
        return Retrait::find($id);
    }

    public function sauvegarderRetrait(array $donnees): Retrait
    {
        if (!isset($donnees['id'])) {
            $donnees['id'] = (string) Str::ulid();
        }

        return Retrait::updateOrCreate(
            ['id' => $donnees['id']],
            $donnees
        );
    }

    public function obtenirRetraitsEnAttente(): Collection
    {
        return Retrait::where('statut', 'en_attente')
            ->orderBy('created_at', 'asc')
            ->get();
    }
}
