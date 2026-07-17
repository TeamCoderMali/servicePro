<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Prestataire/Models/CreneauBloque.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Représente un blocage exceptionnel (congés, rendez-vous personnel)
 * sur le calendrier d'un prestataire.
 *
 * QUEL EST SON RÔLE :
 * Interdire les réservations sur des plages de dates/heures spécifiques
 * même si le planning hebdomadaire régulier les autorise.
 *
 * ============================================================
 */

namespace App\Domain\Prestataire\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domain\Utilisateur\Models\Utilisateur;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class CreneauBloque extends Model
{
    protected $table = 'creneaux_bloques';

    protected $fillable = [
        'prestataire_id',
        'bloque_du',
        'bloque_jusqu_au',
        'motif',
    ];

    protected function casts(): array
    {
        return [
            'bloque_du' => 'datetime',
            'bloque_jusqu_au' => 'datetime',
        ];
    }

    /**
     * ============================================================
     * RELATIONS D'ASSOCIATION
     * ============================================================
     */

    /**
     * Obtient le prestataire concerné.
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
     * Détermine si une période donnée (début/fin) chevauche ce blocage.
     *
     * @param Carbon $debut
     * @param Carbon $fin
     * @return bool Vrai si chevauchement (donc réservations impossibles)
     */
    public function chevauche(Carbon $debut, Carbon $fin): bool
    {
        // Formule de chevauchement d'intervalles :
        // (Debut1 <= Fin2) ET (Fin1 >= Debut2)
        return $debut->lt($this->bloque_jusqu_au) && $fin->gt($this->bloque_du);
    }
}
