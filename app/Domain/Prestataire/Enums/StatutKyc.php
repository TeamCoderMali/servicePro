<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Prestataire/Enums/StatutKyc.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Gouverne le workflow de vérification d'identité (KYC).
 * Le KYC est critique pour la conformité légale (RGPD,
 * lutte contre la fraude). Sans KYC validé, un prestataire
 * ne peut pas proposer de services.
 * ============================================================
 */

namespace App\Domain\Prestataire\Enums;

enum StatutKyc: string
{
    /** Le prestataire n'a encore soumis aucun document. */
    case NON_SOUMIS = 'non_soumis';

    /** Documents soumis, en attente de validation admin. */
    case EN_ATTENTE = 'en_attente';

    /** Tous les documents validés. Le compte peut proposer des services. */
    case APPROUVE = 'approuve';

    /** Documents rejetés (ex: photo floue, document expiré). */
    case REJETE = 'rejete';

    /** Documents expirés (validité périmée). Renouvellement requis. */
    case EXPIRE = 'expire';

    /**
     * Retourne le libellé lisible.
     */
    public function label(): string
    {
        return match($this) {
            self::NON_SOUMIS => 'Documents non soumis',
            self::EN_ATTENTE => 'En cours de vérification',
            self::APPROUVE   => 'Identité vérifiée ✓',
            self::REJETE     => 'Documents rejetés',
            self::EXPIRE     => 'Documents expirés',
        };
    }

    /**
     * Indique si le prestataire peut publier des services.
     * Seul un KYC APPROUVÉ le permet.
     *
     * @return bool
     */
    public function peutPublierServices(): bool
    {
        return $this === self::APPROUVE;
    }

    /**
     * Indique si une action est requise de la part du prestataire.
     *
     * @return bool
     */
    public function actionRequise(): bool
    {
        return in_array($this, [self::NON_SOUMIS, self::REJETE, self::EXPIRE]);
    }
}
