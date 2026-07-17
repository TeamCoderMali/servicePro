<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Prestataire/Enums/StatutDisponibilite.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Indique la disponibilité générale d'un prestataire.
 * Cela permet aux clients de filtrer les prestataires
 * disponibles immédiatement vs sur rendez-vous.
 * ============================================================
 */

namespace App\Domain\Prestataire\Enums;

enum StatutDisponibilite: string
{
    /** Le prestataire est disponible et accepte des réservations. */
    case DISPONIBLE = 'disponible';

    /** Le prestataire est occupé mais accepte des réservations futures. */
    case OCCUPE = 'occupe';

    /** Le prestataire est en vacances et n'accepte aucune réservation. */
    case EN_VACANCES = 'en_vacances';

    /** Le compte est inactif (soft pause). */
    case INACTIF = 'inactif';

    /**
     * Retourne le libellé lisible.
     */
    public function label(): string
    {
        return match($this) {
            self::DISPONIBLE   => 'Disponible',
            self::OCCUPE       => 'Occupé',
            self::EN_VACANCES  => 'En vacances',
            self::INACTIF      => 'Inactif',
        };
    }

    /**
     * Indique si des réservations peuvent être effectuées.
     *
     * @return bool
     */
    public function accepteReservations(): bool
    {
        return $this === self::DISPONIBLE;
    }
}
