<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Utilisateur/Enums/TypeUtilisateur.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Définit les types d'utilisateurs possibles sur la plateforme.
 * Utiliser un Enum PHP 8.1+ garantit que seules des valeurs
 * valides peuvent être utilisées dans le code (typage fort).
 *
 * POURQUOI UN ENUM BACKED STRING :
 * Les Backed Enums (string) permettent de :
 * - Stocker directement la valeur en BDD (ENUM MySQL)
 * - Comparer facilement : $user->type === TypeUtilisateur::CLIENT
 * - Accéder au label humain avec ->label()
 *
 * DESIGN PATTERN : Value Object (DDD)
 * ============================================================
 */

namespace App\Domain\Utilisateur\Enums;

enum TypeUtilisateur: string
{
    /**
     * Client : utilisateur qui cherche et réserve des services.
     * C'est le demandeur de la plateforme.
     */
    case CLIENT = 'client';

    /**
     * Prestataire : professionnel qui offre des services.
     * Doit passer par la validation KYC avant d'être actif.
     */
    case PRESTATAIRE = 'prestataire';

    /**
     * Administrateur : opérateur de la plateforme.
     * Gère les utilisateurs, validations, litiges...
     */
    case ADMIN = 'admin';

    /**
     * Super Administrateur : niveau le plus élevé.
     * Gère la configuration de l'infrastructure et les admins.
     */
    case SUPER_ADMIN = 'super_admin';

    /**
     * Retourne le libellé humain lisible de chaque type.
     *
     * @return string Label en français
     */
    public function label(): string
    {
        return match($this) {
            self::CLIENT      => 'Client',
            self::PRESTATAIRE => 'Prestataire',
            self::ADMIN       => 'Administrateur',
            self::SUPER_ADMIN => 'Super Administrateur',
        };
    }

    /**
     * Vérifie si cet utilisateur a des droits administratifs.
     * Utilisé dans les Policies pour autoriser rapidement.
     *
     * @return bool Vrai si admin ou super admin
     */
    public function estAdmin(): bool
    {
        return in_array($this, [self::ADMIN, self::SUPER_ADMIN]);
    }

    /**
     * Retourne true si c'est un utilisateur "métier" (pas un admin).
     *
     * @return bool
     */
    public function estUtilisateurMetier(): bool
    {
        return in_array($this, [self::CLIENT, self::PRESTATAIRE]);
    }
}
