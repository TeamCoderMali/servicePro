<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Reservation/Repositories/ReservationRepositoryInterface.php
 * ============================================================
 *
 * POURQUOI CETTE INTERFACE EXISTE :
 * Déclare le contrat pour la persistance des réservations.
 *
 * QUEL EST SON RÔLE :
 * Fournir des méthodes pour enregistrer, modifier et rechercher les réservations
 * selon différents statuts ou par rapport aux clients/prestataires.
 *
 * ============================================================
 */

namespace App\Domain\Reservation\Repositories;

use App\Domain\Reservation\Models\Reservation;
use App\Domain\Reservation\Enums\StatutReservation;
use Illuminate\Support\Collection;

interface ReservationRepositoryInterface
{
    public function trouverParId(string $id): ?Reservation;

    public function trouverParReference(string $reference): ?Reservation;

    public function sauvegarder(array $donnees): Reservation;

    /**
     * Récupère l'historique des réservations d'un client.
     *
     * @param string $clientId
     * @param array $statuts Filtrer par un ou plusieurs statuts
     * @return Collection
     */
    public function obtenirPourClient(string $clientId, array $statuts = []): Collection;

    /**
     * Récupère les réservations reçues par un prestataire.
     *
     * @param string $prestataireId
     * @param array $statuts
     * @return Collection
     */
    public function obtenirPourPrestataire(string $prestataireId, array $statuts = []): Collection;

    /**
     * Obtient toutes les réservations au statut TERMINE dont la date de fin effective
     * dépasse le délai de validation automatique configuré.
     * Utilisé par les workers d'arrière-plan pour valider automatiquement et libérer les fonds.
     *
     * @param int $heuresDelai Nombre d'heures après lesquelles la validation est automatique
     * @return Collection
     */
    public function obtenirReservationsATerminerAutomatiquement(int $heuresDelai): Collection;
}
