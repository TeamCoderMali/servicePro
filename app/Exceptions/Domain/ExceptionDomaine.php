<?php

/**
 * ============================================================
 * FICHIER : app/Exceptions/Domain/ExceptionDomaine.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Classe de base pour toutes les exceptions métier de la plateforme.
 * Hérite de RuntimeException car ce sont des erreurs logiques
 * (pas des erreurs système).
 *
 * POURQUOI DES EXCEPTIONS PERSONNALISÉES :
 * 1. Distinguer les erreurs métier des erreurs techniques
 * 2. Formater automatiquement les réponses API en JSON
 * 3. Faciliter le débogage (code erreur métier unique)
 * 4. Centraliser la gestion des erreurs dans Handler.php
 *
 * PATTERN UTILISÉ : Domain Exception (DDD)
 * ============================================================
 */

namespace App\Exceptions\Domain;

use RuntimeException;
use Throwable;

abstract class ExceptionDomaine extends RuntimeException
{
    /**
     * Code HTTP à retourner dans la réponse API.
     * Les sous-classes peuvent le surcharger.
     *
     * @var int
     */
    protected int $codeHttp = 400;

    /**
     * Code d'erreur métier unique (pour le frontend).
     * Permet au frontend de réagir spécifiquement à chaque erreur.
     *
     * @var string
     */
    protected string $codeErreur = 'ERREUR_DOMAINE';

    /**
     * Constructeur de l'exception domaine.
     *
     * @param string         $message   Message lisible par l'humain
     * @param int            $code      Code PHP de l'exception (pas HTTP)
     * @param Throwable|null $previous  Exception précédente pour le chaînage
     */
    public function __construct(
        string $message = '',
        int $code = 0,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }

    /**
     * Retourne le code HTTP approprié pour la réponse API.
     *
     * @return int Code HTTP (400, 403, 404, 409, 422...)
     */
    public function getCodeHttp(): int
    {
        return $this->codeHttp;
    }

    /**
     * Retourne le code d'erreur métier unique.
     * Le frontend peut utiliser ce code pour afficher
     * un message localisé spécifique.
     *
     * @return string Ex: 'RESERVATION_DEJA_CONFIRME'
     */
    public function getCodeErreur(): string
    {
        return $this->codeErreur;
    }

    /**
     * Sérialise l'exception en tableau pour la réponse JSON API.
     *
     * @return array Structure de la réponse d'erreur
     */
    public function toArray(): array
    {
        return [
            'message'     => $this->getMessage(),
            'code_erreur' => $this->getCodeErreur(),
            'code_http'   => $this->getCodeHttp(),
        ];
    }
}
