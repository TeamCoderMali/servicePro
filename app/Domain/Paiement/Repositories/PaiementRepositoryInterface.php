<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Paiement/Repositories/PaiementRepositoryInterface.php
 * ============================================================
 *
 * POURQUOI CETTE INTERFACE EXISTE :
 * Déclare le contrat pour la persistance des paiements.
 *
 * ============================================================
 */

namespace App\Domain\Paiement\Repositories;

use App\Domain\Paiement\Models\Paiement;
use App\Domain\Paiement\Models\Portefeuille;
use App\Domain\Paiement\Models\Retrait;
use Illuminate\Support\Collection;

interface PaiementRepositoryInterface
{
    // ---- Paiements Stripe ----
    public function trouverParId(string $id): ?Paiement;
    public function trouverParIntentId(string $intentId): ?Paiement;
    public function sauvegarderPaiement(array $donnees): Paiement;

    // ---- Portefeuille ----
    public function trouverPortefeuilleParUtilisateur(string $utilisateurId): ?Portefeuille;
    public function initialiserPortefeuille(string $utilisateurId): Portefeuille;

    // ---- Retraits ----
    public function trouverRetraitParId(string $id): ?Retrait;
    public function sauvegarderRetrait(array $donnees): Retrait;
    public function obtenirRetraitsEnAttente(): Collection;
}
