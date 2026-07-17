<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Reservation/DTOs/ReservationDTO.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Encapsule les données requises pour créer une réservation.
 *
 * ============================================================
 */

namespace App\Domain\Reservation\DTOs;

use Carbon\Carbon;

readonly class ReservationDTO
{
    public function __construct(
        public string $clientId,
        public string $serviceId,
        public Carbon $planifieLe,
        public string $typeIntervention,
        public ?string $adresseIntervention = null,
        public ?float $latitudeIntervention = null,
        public ?float $longitudeIntervention = null,
        public ?string $notesClient = null,
        public ?string $codeCoupon = null
    ) {}

    public static function depuisTableau(array $donnees, string $clientId): self
    {
        return new self(
            clientId: $clientId,
            serviceId: $donnees['service_id'],
            planifieLe: Carbon::parse($donnees['planifie_le']),
            typeIntervention: $donnees['type_intervention'],
            adresseIntervention: $donnees['adresse_intervention'] ?? null,
            latitudeIntervention: isset($donnees['latitude_intervention']) ? (float) $donnees['latitude_intervention'] : null,
            longitudeIntervention: isset($donnees['longitude_intervention']) ? (float) $donnees['longitude_intervention'] : null,
            notesClient: $donnees['notes_client'] ?? null,
            codeCoupon: $donnees['code_coupon'] ?? null
        );
    }
}
