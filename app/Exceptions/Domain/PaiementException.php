<?php

/**
 * ============================================================
 * FICHIER : app/Exceptions/Domain/PaiementException.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Toutes les exceptions liées aux transactions financières.
 * Sont particulièrement importantes car les erreurs de
 * paiement doivent être claires, précises et ne jamais
 * perdre d'argent.
 * ============================================================
 */

namespace App\Exceptions\Domain;

class PaiementException extends ExceptionDomaine
{
    /**
     * Fonds insuffisants dans le portefeuille interne.
     *
     * @param  float $solde     Solde actuel
     * @param  float $montant   Montant requis
     * @return static
     */
    public static function soldeInsuffisant(float $solde, float $montant): static
    {
        $exception = new static(
            "Solde insuffisant : votre portefeuille contient {$solde}€ mais {$montant}€ sont requis."
        );
        $exception->codeHttp   = 422;
        $exception->codeErreur = 'SOLDE_INSUFFISANT';
        return $exception;
    }

    /**
     * Erreur retournée par la passerelle de paiement Stripe.
     *
     * @param  string $messageStripe Message de Stripe
     * @return static
     */
    public static function erreurPasserelle(string $messageStripe): static
    {
        $exception = new static(
            "Le paiement a échoué : {$messageStripe}"
        );
        $exception->codeHttp   = 402; // Payment Required
        $exception->codeErreur = 'ERREUR_PASSERELLE_PAIEMENT';
        return $exception;
    }

    /**
     * Tentative de remboursement d'un paiement non remboursable.
     *
     * @return static
     */
    public static function remboursementImpossible(): static
    {
        $exception = new static(
            "Ce paiement ne peut pas être remboursé dans son état actuel."
        );
        $exception->codeHttp   = 422;
        $exception->codeErreur = 'REMBOURSEMENT_IMPOSSIBLE';
        return $exception;
    }

    /**
     * Montant en dessous du minimum autorisé.
     *
     * @param  float $montantMin Le minimum requis
     * @return static
     */
    public static function montantTropBas(float $montantMin): static
    {
        $exception = new static(
            "Le montant minimum est de {$montantMin}€."
        );
        $exception->codeHttp   = 422;
        $exception->codeErreur = 'MONTANT_TROP_BAS';
        return $exception;
    }

    /**
     * Tentative de retrait inférieure au minimum.
     *
     * @param  float $montantMin
     * @return static
     */
    public static function retraitMinimumNonAtteint(float $montantMin): static
    {
        $exception = new static(
            "Le montant minimum de retrait est de {$montantMin}€."
        );
        $exception->codeHttp   = 422;
        $exception->codeErreur = 'RETRAIT_MINIMUM_NON_ATTEINT';
        return $exception;
    }
}
