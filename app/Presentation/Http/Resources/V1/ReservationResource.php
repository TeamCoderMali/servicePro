<?php

/**
 * ============================================================
 * FICHIER : app/Presentation/Http/Resources/V1/ReservationResource.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Formate et structure la réponse JSON pour une réservation.
 *
 * ============================================================
 */

namespace App\Presentation\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'reference'     => $this->reference,
            'client_id'     => $this->client_id,
            'prestataire_id'=> $this->prestataire_id,
            'service_id'    => $this->service_id,
            'statut'        => [
                'valeur' => $this->statut->value,
                'label'  => $this->statut->label(),
                'couleur'=> $this->statut->couleur(),
            ],
            'planifie_le'   => $this->planifie_le->toIso8601String(),
            'debut_reel'    => $this->debut_effectif_le ? $this->debut_effectif_le->toIso8601String() : null,
            'fin_reelle'    => $this->fin_effective_le ? $this->fin_effective_le->toIso8601String() : null,
            'duree_minutes' => $this->duree_estimee_minutes,
            'type_intervention' => $this->type_intervention,
            'localisation'  => [
                'adresse'   => $this->adresse_intervention,
                'latitude'  => $this->latitude_intervention,
                'longitude' => $this->longitude_intervention,
            ],
            'notes' => [
                'client' => $this->notes_client,
            ],
            'tarifs' => [
                'base'       => $this->montant_base,
                'reduction'  => $this->montant_reduction,
                'total'      => $this->montant_total,
                'devise'     => config('plateforme.devise', 'EUR'),
                'symbole'    => config('plateforme.symbole_devise', '€'),
            ],
            'annule_le'         => $this->annule_le ? $this->annule_le->toIso8601String() : null,
            'motif_annulation'  => $this->motif_annulation,
            'annule_par'        => $this->annule_par,
            'valide_le'         => $this->valide_le ? $this->valide_le->toIso8601String() : null,

            // Chargement conditionnel des relations
            'client'       => new UtilisateurResource($this->whenLoaded('client')),
            'prestataire'  => new UtilisateurResource($this->whenLoaded('prestataire')),
        ];
    }
}
