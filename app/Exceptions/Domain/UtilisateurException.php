<?php

namespace App\Exceptions\Domain;

class UtilisateurException extends ExceptionDomaine
{
    /**
     * Exception levée quand l'email est déjà pris.
     *
     * @return static
     */
    public static function emailDejaUtilise(): static
    {
        $exception = new static(
            "Un compte existe déjà avec cette adresse email."
        );
        $exception->codeHttp   = 400;
        $exception->codeErreur = 'EMAIL_DEJA_UTILISE';
        return $exception;
    }

    /**
     * Exception levée quand le prestataire n'existe pas.
     *
     * @return static
     */
    public static function prestataireInexistant(): static
    {
        $exception = new static(
            "Le prestataire spécifié n'existe pas."
        );
        $exception->codeHttp   = 404;
        $exception->codeErreur = 'PRESTATAIRE_INEXISTANT';
        return $exception;
    }

    /**
     * Exception levée quand le profil pro n'existe pas.
     *
     * @return static
     */
    public static function profilProfessionnelInexistant(): static
    {
        $exception = new static(
            "Le prestataire ne possède pas de profil professionnel."
        );
        $exception->codeHttp   = 400;
        $exception->codeErreur = 'PROFIL_PRESTATAIRE_INEXISTANT';
        return $exception;
    }

    /**
     * Exception levée quand le motif de rejet KYC est manquant.
     *
     * @return static
     */
    public static function motifRejetObligatoire(): static
    {
        $exception = new static(
            "Un motif de rejet est obligatoire pour invalider un dossier KYC."
        );
        $exception->codeHttp   = 422;
        $exception->codeErreur = 'MOTIF_REJET_OBLIGATOIRE';
        return $exception;
    }
}
