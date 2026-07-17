<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Utilisateur/Models/Favori.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Permet aux clients de sauvegarder leurs prestataires favoris
 * pour des réservations récurrentes plus rapides.
 *
 * QUEL EST SON RÔLE :
 * Lier le client au prestataire sauvegardé, uniquement avec un horodatage.
 *
 * ============================================================
 */

namespace App\Domain\Utilisateur\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domain\Utilisateur\Models\Utilisateur;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Favori extends Model
{
    protected $table = 'favoris';

    public $timestamps = false;

    protected $fillable = [
        'client_id',
        'prestataire_id',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->created_at = $model->freshTimestamp();
        });
    }

    /**
     * ============================================================
     * RELATIONS D'ASSOCIATION
     * ============================================================
     */

    /**
     * Obtient le client.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'client_id');
    }

    /**
     * Obtient le prestataire favori.
     */
    public function prestataire(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'prestataire_id');
    }
}
