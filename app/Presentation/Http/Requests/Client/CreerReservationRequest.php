<?php

/**
 * ============================================================
 * FICHIER : app/Presentation/Http/Requests/Client/CreerReservationRequest.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Gère la validation des demandes de réservations soumises par les clients.
 *
 * QUEL EST SON RÔLE :
 * Valider que le service existe, que la date est dans le futur,
 * et s'assurer que l'adresse d'intervention est fournie
 * si le service est à domicile.
 *
 * ============================================================
 */

namespace App\Presentation\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

class CreerReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Autorise uniquement les clients authentifiés à effectuer des réservations
        return $this->user() && $this->user()->type->value === 'client';
    }

    public function rules(): array
    {
        return [
            'service_id'             => ['required', 'string', 'exists:services,id'],
            // La date de réservation doit être dans le futur (au moins 2h à l'avance selon config)
            'planifie_le'            => ['required', 'date', 'after:now'],
            'type_intervention'      => ['required', 'string', 'in:domicile,distance'],
            // L'adresse est obligatoire si type_intervention = 'domicile'
            'adresse_intervention'   => ['required_if:type_intervention,domicile', 'nullable', 'string', 'max:500'],
            'latitude_intervention'  => ['required_if:type_intervention,domicile', 'nullable', 'numeric', 'between:-90,90'],
            'longitude_intervention' => ['required_if:type_intervention,domicile', 'nullable', 'numeric', 'between:-180,180'],
            'notes_client'           => ['nullable', 'string', 'max:1000'],
            'code_coupon'            => ['nullable', 'string', 'exists:coupons,code'],
        ];
    }

    public function messages(): array
    {
        return [
            'service_id.exists' => 'Le service choisi n\'existe pas ou a été désactivé.',
            'planifie_le.after' => 'La date et l\'heure de réservation doivent se situer dans le futur.',
            'adresse_intervention.required_if' => 'L\'adresse d\'intervention est obligatoire pour les services à domicile.',
        ];
    }
}
