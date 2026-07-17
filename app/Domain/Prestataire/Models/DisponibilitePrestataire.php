<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Prestataire/Models/DisponibilitePrestataire.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Représente un créneau hebdomadaire régulier de travail pour un prestataire.
 * Permet de définir les plages horaires par défaut pour les réservations.
 *
 * QUEL EST SON RÔLE :
 * Offrir des helpers pour vérifier si une heure donnée rentre dans
 * les heures de travail du prestataire.
 *
 * ============================================================
 */

namespace App\Domain\Prestataire\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domain\Utilisateur\Models\Utilisateur;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class DisponibilitePrestataire extends Model
{
    protected $table = 'disponibilites_prestataire';

    /**
     * Cette table n'a pas besoin de timestamps Eloquent par défaut
     * car c'est un tableau de réglages récurrents.
     */
    public $timestamps = false;

    protected $fillable = [
        'prestataire_id',
        'jour_semaine',
        'heure_debut',
        'heure_fin',
        'est_disponible',
    ];

    protected function casts(): array
    {
        return [
            'jour_semaine' => 'integer',
            'est_disponible' => 'boolean',
        ];
    }

    /**
     * ============================================================
     * RELATIONS D'ASSOCIATION
     * ============================================================
     */

    /**
     * Obtient le prestataire associé.
     */
    public function prestataire(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'prestataire_id');
    }

    /**
     * ============================================================
     * MÉTHODES MÉTIER (LOGIQUE DU DOMAINE)
     * ============================================================
     */

    /**
     * Vérifie si une heure donnée (HH:MM:SS) se situe dans cette plage de disponibilité.
     *
     * @param string $heure Heure au format "H:i:s"
     * @return bool
     */
    public function contientHeure(string $heure): bool
    {
        if (!$this->est_disponible) {
            return false;
        }

        $cible = Carbon::createFromFormat('H:i:s', $heure);
        $debut = Carbon::createFromFormat('H:i:s', $this->heure_debut);
        $fin = Carbon::createFromFormat('H:i:s', $this->heure_fin);

        return $cible->betweenEqual($debut, $fin);
    }
}
