<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Utilisateur/DTOs/InscriptionDTO.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Encapsule les données d'inscription entrantes pour garantir
 * qu'elles sont typées, valides et immuables lors de leur passage
 * du Controller au Service métier.
 *
 * QUEL EST SON RÔLE :
 * Servir de structure de données robuste, évitant de passer
 * de simples tableaux associatifs non structurés ($request->all()).
 *
 * POURQUOI CETTE ARCHITECTURE :
 * Dans Clean Architecture, les DTOs franchissent les frontières
 * entre la couche Présentation (Request/Controller) et la couche Domaine.
 *
 * ============================================================
 */

namespace App\Domain\Utilisateur\DTOs;

use App\Domain\Utilisateur\Enums\TypeUtilisateur;

readonly class InscriptionDTO
{
    /**
     * Construit le DTO d'inscription.
     *
     * @param string $prenom
     * @param string $nom
     * @param string $email
     * @param string $motDePasse Mot de passe en clair (sera hashé par le repository/service)
     * @param TypeUtilisateur $type Rôle (client ou prestataire)
     * @param string|null $telephone
     * @param string|null $codeParrainageUtilise Code de parrainage saisi lors de l'inscription
     */
    public function __construct(
        public string $prenom,
        public string $nom,
        public string $email,
        public string $motDePasse,
        public TypeUtilisateur $type,
        public ?string $telephone = null,
        public ?string $codeParrainageUtilise = null
    ) {}

    /**
     * Fabrique un DTO à partir d'un tableau de requêtes validées (Factory method).
     *
     * @param array $donnees
     * @return self
     */
    public static function depuisTableau(array $donnees): self
    {
        return new self(
            prenom: $donnees['prenom'],
            nom: $donnees['nom'],
            email: $donnees['email'],
            motDePasse: $donnees['mot_de_passe'],
            type: is_string($donnees['type']) ? TypeUtilisateur::from($donnees['type']) : $donnees['type'],
            telephone: $donnees['telephone'] ?? null,
            codeParrainageUtilise: $donnees['code_parrainage'] ?? null
        );
    }

    /**
     * Convertit le DTO en tableau associatif pour insertion rapide Eloquent.
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'prenom' => $this->prenom,
            'nom' => $this->nom,
            'email' => $this->email,
            'mot_de_passe' => $this->motDePasse,
            'type' => $this->type->value,
            'telephone' => $this->telephone,
        ];
    }
}
