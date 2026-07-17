<?php

/**
 * ============================================================
 * FICHIER : app/Presentation/Http/Resources/V1/UtilisateurResource.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Formate et filtre la structure JSON retournée pour un utilisateur.
 * C'est le garant de la cohérence de l'interface publique de l'API.
 *
 * QUEL EST SON RÔLE :
 * Filtrer les données sensibles (mot de passe hashé, tokens 2FA secrets)
 * et adapter la structure (renvoyer le label lisible du type ou du statut).
 *
 * POURQUOI CETTE ARCHITECTURE :
 * API Resource de Laravel. Permet de dissocier le schéma physique
 * de la base de données (colonnes) de la structure de l'API (contrat API).
 *
 * ============================================================
 */

namespace App\Presentation\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UtilisateurResource extends JsonResource
{
    /**
     * Transforme la ressource en tableau pour l'API.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'prenom'        => $this->prenom,
            'nom'           => $this->nom,
            'nom_complet'   => $this->prenom . ' ' . $this->nom,
            'email'         => $this->email,
            'telephone'     => $this->telephone,
            'type'          => [
                'valeur' => $this->type->value,
                'label'  => $this->type->label(),
            ],
            'statut'        => [
                'valeur' => $this->statut->value,
                'label'  => $this->statut->label(),
            ],
            'code_parrainage' => $this->code_parrainage,
            'parraine_par'    => $this->parraine_par,
            'email_verifie'   => $this->email_verifie_le !== null,
            'telephone_verifie' => $this->telephone_verifie_le !== null,
            'locale'          => $this->locale,
            'fuseau_horaire'  => $this->fuseau_horaire,
            'cree_le'         => $this->created_at->toIso8601String(),
            'derniere_connexion' => $this->derniere_connexion_le ? $this->derniere_connexion_le->toIso8601String() : null,

            // Relations optionnelles (chargées uniquement si présente)
            'profil'        => $this->whenLoaded('profilPrestataire'),
            'portefeuille'  => $this->whenLoaded('portefeuille'),
        ];
    }
}
