<?php

/**
 * ============================================================
 * FICHIER : app/Exceptions/Domain/ReservationException.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Regroupe toutes les exceptions possibles lors du workflow
 * de réservation. Chaque méthode statique est un constructeur
 * nommé (Named Constructor Pattern) qui crée l'exception
 * avec un message et un code d'erreur précis.
 *
 * AVANTAGE DU NAMED CONSTRUCTOR :
 * Au lieu de : throw new Exception("La réservation est déjà confirmée")
 * On écrit  : throw ReservationException::dejaConfirmee($reservationId)
 * → Beaucoup plus lisible et maintenable
 * ============================================================
 */

namespace App\Exceptions\Domain;

class ReservationException extends ExceptionDomaine
{
    /**
     * Exception levée quand une réservation n'est pas trouvée.
     *
     * @param  string $reservationId L'ULID de la réservation introuvable
     * @return static
     */
    public static function introuvable(string $reservationId): static
    {
        $exception = new static(
            "La réservation '{$reservationId}' n'existe pas ou n'est plus accessible."
        );
        $exception->codeHttp    = 404;
        $exception->codeErreur  = 'RESERVATION_INTROUVABLE';
        return $exception;
    }

    /**
     * Exception levée quand on tente de réserver un prestataire
     * sur un créneau déjà occupé.
     *
     * @param  string $creneau Date/heure du créneau demandé
     * @return static
     */
    public static function creneauIndisponible(string $creneau): static
    {
        $exception = new static(
            "Le créneau '{$creneau}' n'est plus disponible. Veuillez choisir une autre date."
        );
        $exception->codeHttp   = 409; // Conflict
        $exception->codeErreur = 'CRENEAU_INDISPONIBLE';
        return $exception;
    }

    /**
     * Exception levée quand l'annulation est trop tardive selon la politique.
     *
     * @param  int $heuresRestantes Heures restantes avant le service
     * @return static
     */
    public static function annulationTropTardive(int $heuresRestantes): static
    {
        $exception = new static(
            "Annulation impossible : le service commence dans {$heuresRestantes}h. "
            . "Seul un remboursement partiel est possible."
        );
        $exception->codeHttp   = 422;
        $exception->codeErreur = 'ANNULATION_TROP_TARDIVE';
        return $exception;
    }

    /**
     * Exception levée quand on tente une action interdite selon le statut actuel.
     *
     * @param  string $action  Action tentée (ex: "confirmer")
     * @param  string $statut  Statut actuel de la réservation
     * @return static
     */
    public static function transitionInterdite(string $action, string $statut): static
    {
        $exception = new static(
            "L'action '{$action}' est impossible sur une réservation au statut '{$statut}'."
        );
        $exception->codeHttp   = 422;
        $exception->codeErreur = 'TRANSITION_STATUT_INTERDITE';
        return $exception;
    }

    /**
     * Exception levée quand un utilisateur non autorisé tente d'agir sur une réservation.
     *
     * @return static
     */
    public static function accesRefuse(): static
    {
        $exception = new static(
            "Vous n'êtes pas autorisé à effectuer cette action sur cette réservation."
        );
        $exception->codeHttp   = 403;
        $exception->codeErreur = 'RESERVATION_ACCES_REFUSE';
        return $exception;
    }

    /**
     * Exception levée quand le prestataire n'est pas disponible.
     *
     * @return static
     */
    public static function prestataireIndisponible(): static
    {
        $exception = new static(
            "Ce prestataire n'accepte pas de nouvelles réservations pour le moment."
        );
        $exception->codeHttp   = 422;
        $exception->codeErreur = 'PRESTATAIRE_INDISPONIBLE';
        return $exception;
    }
}
