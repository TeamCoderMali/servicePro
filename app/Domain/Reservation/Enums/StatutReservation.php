<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Reservation/Enums/StatutReservation.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Modélise le cycle de vie complet d'une réservation.
 * C'est l'un des Enums les plus importants car il gouverne
 * toute la logique de paiement escrow et de notification.
 *
 * WORKFLOW NORMAL :
 * en_attente → confirme → en_cours → termine → evalue
 *
 * WORKFLOW ANNULATION :
 * en_attente → annule
 * confirme   → annule (avec politique de remboursement)
 *
 * WORKFLOW LITIGE :
 * termine → litige → (resolu_client | resolu_prestataire)
 * ============================================================
 */

namespace App\Domain\Reservation\Enums;

enum StatutReservation: string
{
    /**
     * Réservation créée, paiement capturé en escrow.
     * Le prestataire doit accepter ou refuser.
     */
    case EN_ATTENTE = 'en_attente';

    /**
     * Prestataire a accepté. Le service est planifié.
     */
    case CONFIRME = 'confirme';

    /**
     * Service en cours d'exécution.
     * Le prestataire a démarré le service.
     */
    case EN_COURS = 'en_cours';

    /**
     * Service terminé. En attente de validation client.
     * Le timer de validation automatique tourne.
     */
    case TERMINE = 'termine';

    /**
     * Client a validé. Fonds libérés au prestataire.
     * Un avis peut maintenant être laissé.
     */
    case VALIDE = 'valide';

    /**
     * Réservation annulée. Remboursement selon politique.
     */
    case ANNULE = 'annule';

    /**
     * Litige ouvert. Fonds gelés en escrow pendant médiation.
     */
    case EN_LITIGE = 'en_litige';

    /**
     * Prestataire a refusé la réservation.
     * Remboursement intégral automatique.
     */
    case REFUSE = 'refuse';

    /**
     * Retourne le libellé lisible du statut.
     */
    public function label(): string
    {
        return match($this) {
            self::EN_ATTENTE  => 'En attente de confirmation',
            self::CONFIRME    => 'Confirmée',
            self::EN_COURS    => 'En cours',
            self::TERMINE     => 'Terminée',
            self::VALIDE      => 'Validée',
            self::ANNULE      => 'Annulée',
            self::EN_LITIGE   => 'En litige',
            self::REFUSE      => 'Refusée',
        };
    }

    /**
     * Indique si les fonds escrow doivent être bloqués pour ce statut.
     * Les fonds restent bloqués de EN_ATTENTE à TERMINE.
     *
     * @return bool
     */
    public function fondsBloquesEnEscrow(): bool
    {
        return in_array($this, [
            self::EN_ATTENTE,
            self::CONFIRME,
            self::EN_COURS,
            self::TERMINE,
            self::EN_LITIGE,
        ]);
    }

    /**
     * Indique si la réservation est dans un état "actif" (en vie).
     * Utilisé pour les filtres et dashboards.
     *
     * @return bool
     */
    public function estActif(): bool
    {
        return in_array($this, [
            self::EN_ATTENTE,
            self::CONFIRME,
            self::EN_COURS,
        ]);
    }

    /**
     * Indique si la réservation est terminée (dans tous les sens du terme).
     *
     * @return bool
     */
    public function estTermine(): bool
    {
        return in_array($this, [
            self::VALIDE,
            self::ANNULE,
            self::REFUSE,
        ]);
    }

    /**
     * Indique si un avis peut être laissé.
     * On ne peut évaluer qu'après validation.
     *
     * @return bool
     */
    public function peutLaisserAvis(): bool
    {
        return $this === self::VALIDE;
    }

    /**
     * Couleur associée au statut pour l'interface.
     */
    public function couleur(): string
    {
        return match($this) {
            self::EN_ATTENTE => 'warning',
            self::CONFIRME   => 'info',
            self::EN_COURS   => 'primary',
            self::TERMINE    => 'secondary',
            self::VALIDE     => 'success',
            self::ANNULE     => 'danger',
            self::EN_LITIGE  => 'dark',
            self::REFUSE     => 'danger',
        };
    }
}
