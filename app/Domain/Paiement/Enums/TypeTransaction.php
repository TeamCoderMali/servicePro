<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Paiement/Enums/TypeTransaction.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Catégorise chaque mouvement dans le portefeuille (wallet).
 * Chaque transaction doit avoir un type clair pour la
 * comptabilité et les rapports financiers.
 * ============================================================
 */

namespace App\Domain\Paiement\Enums;

enum TypeTransaction: string
{
    /** Paiement client pour une réservation → entre en escrow. */
    case PAIEMENT_RESERVATION = 'paiement_reservation';

    /** Libération escrow vers le portefeuille prestataire. */
    case LIBERATION_ESCROW = 'liberation_escrow';

    /** Remboursement au client (annulation ou litige). */
    case REMBOURSEMENT = 'remboursement';

    /** Commission prélevée par la plateforme. */
    case COMMISSION = 'commission';

    /** Retrait de fonds par le prestataire. */
    case RETRAIT = 'retrait';

    /** Recharge du portefeuille client. */
    case RECHARGE_PORTEFEUILLE = 'recharge_portefeuille';

    /** Bonus de parrainage crédité. */
    case BONUS_PARRAINAGE = 'bonus_parrainage';

    /** Utilisation d'un coupon de réduction. */
    case REDUCTION_COUPON = 'reduction_coupon';

    /** Ajustement manuel par un administrateur. */
    case AJUSTEMENT_ADMIN = 'ajustement_admin';

    /**
     * Retourne le libellé lisible.
     */
    public function label(): string
    {
        return match($this) {
            self::PAIEMENT_RESERVATION  => 'Paiement réservation',
            self::LIBERATION_ESCROW     => 'Libération des fonds',
            self::REMBOURSEMENT         => 'Remboursement',
            self::COMMISSION            => 'Commission plateforme',
            self::RETRAIT               => 'Retrait de fonds',
            self::RECHARGE_PORTEFEUILLE => 'Recharge portefeuille',
            self::BONUS_PARRAINAGE      => 'Bonus parrainage',
            self::REDUCTION_COUPON      => 'Réduction coupon',
            self::AJUSTEMENT_ADMIN      => 'Ajustement administrateur',
        };
    }

    /**
     * Indique si c'est un crédit (argent qui rentre).
     *
     * @return bool
     */
    public function estCredit(): bool
    {
        return in_array($this, [
            self::LIBERATION_ESCROW,
            self::REMBOURSEMENT,
            self::RECHARGE_PORTEFEUILLE,
            self::BONUS_PARRAINAGE,
        ]);
    }

    /**
     * Indique si c'est un débit (argent qui sort).
     *
     * @return bool
     */
    public function estDebit(): bool
    {
        return in_array($this, [
            self::PAIEMENT_RESERVATION,
            self::COMMISSION,
            self::RETRAIT,
            self::REDUCTION_COUPON,
        ]);
    }
}
