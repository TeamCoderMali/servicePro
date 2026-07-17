<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Service/DTOs/ServiceDTO.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Encapsule les données requises pour créer ou modifier un service.
 *
 * ============================================================
 */

namespace App\Domain\Service\DTOs;

readonly class ServiceDTO
{
    public function __construct(
        public string $prestataireId,
        public int $categorieId,
        public string $titre,
        public string $description,
        public string $typeTarification,
        public ?float $prix = null,
        public ?float $prixMinimum = null,
        public ?float $prixMaximum = null,
        public ?int $dureeEstimeeMinutes = null,
        public string $typeIntervention = 'les_deux'
    ) {}

    public static function depuisTableau(array $donnees, string $prestataireId): self
    {
        return new self(
            prestataireId: $prestataireId,
            categorieId: (int) $donnees['categorie_id'],
            titre: $donnees['titre'],
            description: $donnees['description'],
            typeTarification: $donnees['type_tarification'],
            prix: isset($donnees['prix']) ? (float) $donnees['prix'] : null,
            prixMinimum: isset($donnees['prix_minimum']) ? (float) $donnees['prix_minimum'] : null,
            prixMaximum: isset($donnees['prix_maximum']) ? (float) $donnees['prix_maximum'] : null,
            dureeEstimeeMinutes: isset($donnees['duree_estimee_minutes']) ? (int) $donnees['duree_estimee_minutes'] : null,
            typeIntervention: $donnees['type_intervention'] ?? 'les_deux'
        );
    }

    public function toArray(): array
    {
        return [
            'prestataire_id' => $this->prestataireId,
            'categorie_id' => $this->categorieId,
            'titre' => $this->titre,
            'description' => $this->description,
            'type_tarification' => $this->typeTarification,
            'prix' => $this->prix,
            'prix_minimum' => $this->prixMinimum,
            'prix_maximum' => $this->prixMaximum,
            'duree_estimee_minutes' => $this->dureeEstimeeMinutes,
            'type_intervention' => $this->typeIntervention,
        ];
    }
}
