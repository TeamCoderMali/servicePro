<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Paiement/Enums/StatutPaiement.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Modélise tous les états possibles d'un paiement.
 * Ces statuts sont synchronisés avec ceux renvoyés par
 * la passerelle Stripe via les webhooks.
 *
 * WORKFLOW STRIPE :
 * en_attente → en_traitement → reussi
 *                            → echoue
 * reussi → rembourse (totalement ou partiellement)
 * ============================================================
 */

namespace App\Domain\Paiement\Enums;

enum StatutPaiement: string
{
    /** Paiement initié côté plateforme, pas encore traité. */
    case EN_ATTENTE = 'en_attente';

    /** Intent Stripe créé, en attente de confirmation 3DS ou banque. */
    case EN_TRAITEMENT = 'en_traitement';

    /** Paiement confirmé et capturé avec succès. */
    case REUSSI = 'reussi';

    /** Paiement échoué (carte refusée, fonds insuffisants...). */
    case ECHOUE = 'echoue';

    /** Paiement intégralement remboursé. */
    case REMBOURSE = 'rembourse';

    /** Paiement partiellement remboursé (litige partiel). */
    case PARTIELLEMENT_REMBOURSE = 'partiellement_rembourse';

    /** Contestation (chargeback) ouverte par la banque du client. */
    case CONTESTE = 'conteste';

    /**
     * Retourne le libellé lisible.
     */
    public function label(): string
    {
        return match($this) {
            self::EN_ATTENTE              => 'En attente',
            self::EN_TRAITEMENT           => 'En traitement',
            self::REUSSI                  => 'Réussi',
            self::ECHOUE                  => 'Échoué',
            self::REMBOURSE               => 'Remboursé',
            self::PARTIELLEMENT_REMBOURSE => 'Partiellement remboursé',
            self::CONTESTE                => 'Contesté',
            self::CONFIRMEE => 'Confirmé',
        };
    }

    /**
     * Indique si le paiement est dans un état final (ne peut plus changer).
     *
     * @return bool
     */
    public function estFinal(): bool
    {
        return in_array($this, [
            self::REUSSI,
            self::ECHOUE,
            self::REMBOURSE,
        ]);
    }

    /**
     * Indique si les fonds sont disponibles (paiement réussi et non remboursé).
     *
     * @return bool
     */
    public function fondsDisponibles(): bool
    {
        return $this === self::REUSSI;
    }
}
