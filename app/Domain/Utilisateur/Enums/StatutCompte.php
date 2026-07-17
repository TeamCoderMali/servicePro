<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Utilisateur/Enums/StatutCompte.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Modélise le cycle de vie d'un compte utilisateur.
 * Chaque statut correspond à un état précis dans le workflow
 * d'activation/suspension de la plateforme.
 *
 * CYCLE DE VIE :
 * en_attente → actif → suspendu / banni / supprime
 * (ou en_attente → rejete pour les prestataires)
 * ============================================================
 */

namespace App\Domain\Utilisateur\Enums;

enum StatutCompte: string
{
    /**
     * Compte créé mais email non vérifié.
     * L'utilisateur ne peut pas se connecter dans cet état.
     */
    case EN_ATTENTE = 'en_attente';

    /**
     * Compte pleinement actif et fonctionnel.
     */
    case ACTIF = 'actif';

    /**
     * Compte temporairement suspendu par un admin.
     * Peut être réactivé. L'utilisateur voit un message explicatif.
     */
    case SUSPENDU = 'suspendu';

    /**
     * Compte définitivement banni.
     * Différent de suspendu : on ne peut plus le réactiver.
     */
    case BANNI = 'banni';

    /**
     * Compte supprimé (soft delete).
     * Les données sont conservées pendant le délai RGPD
     * avant suppression définitive.
     */
    case SUPPRIME = 'supprime';

    /**
     * Retourne le libellé lisible du statut.
     */
    public function label(): string
    {
        return match($this) {
            self::EN_ATTENTE => 'En attente de vérification',
            self::ACTIF      => 'Actif',
            self::SUSPENDU   => 'Suspendu',
            self::BANNI      => 'Banni',
            self::SUPPRIME   => 'Supprimé',
        };
    }

    /**
     * Indique si le compte peut se connecter.
     * Seul un compte ACTIF peut accéder à la plateforme.
     *
     * @return bool
     */
    public function peutSeConnecter(): bool
    {
        return $this === self::ACTIF;
    }

    /**
     * Indique si ce statut est "bloquant" pour l'accès.
     *
     * @return bool
     */
    public function estBloque(): bool
    {
        return in_array($this, [self::SUSPENDU, self::BANNI, self::SUPPRIME]);
    }

    /**
     * Retourne la couleur CSS associée au statut (pour l'admin).
     *
     * @return string Classe CSS
     */
    public function couleur(): string
    {
        return match($this) {
            self::EN_ATTENTE => 'warning',
            self::ACTIF      => 'success',
            self::SUSPENDU   => 'danger',
            self::BANNI      => 'dark',
            self::SUPPRIME   => 'secondary',
        };
    }
}
