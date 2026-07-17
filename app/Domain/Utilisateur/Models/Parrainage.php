<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Utilisateur/Models/Parrainage.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Suit l'attribution des bonus financiers du programme de parrainage.
 *
 * QUEL EST SON RÔLE :
 * Lier le parrain et le filleul, suivre si la condition de première réservation
 * a été validée pour libérer le solde bonus de parrainage.
 *
 * ============================================================
 */

namespace App\Domain\Utilisateur\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domain\Utilisateur\Models\Utilisateur;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Parrainage extends Model
{
    protected $table = 'parrainages';

    /**
     * Seulement created_at.
     */
    public $timestamps = false;

    protected $fillable = [
        'parrain_id',
        'filleul_id',
        'statut',
        'montant_recompense',
        'recompense_le',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'montant_recompense' => 'float',
            'recompense_le' => 'datetime',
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
     * Obtient le parrain.
     */
    public function parrain(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'parrain_id');
    }

    /**
     * Obtient le filleul.
     */
    public function filleul(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'filleul_id');
    }
}
