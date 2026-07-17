<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Administration/Models/Signalement.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Permet aux utilisateurs de signaler des abus (fraudes, spams, profils frauduleux, avis insultants).
 *
 * QUEL EST SON RÔLE :
 * Lier le signalant à une cible polymorphique (n'importe quel autre modèle
 * de la base de données) et suivre l'état du traitement par la modération.
 *
 * ============================================================
 */

namespace App\Domain\Administration\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domain\Utilisateur\Models\Utilisateur;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Signalement extends Model
{
    protected $table = 'signalements';

    /**
     * Cette table est immutable en termes de modification historique,
     * mais son statut de traitement change. On utilise created_at uniquement
     * pour le log de création.
     */
    public $timestamps = false;

    protected $fillable = [
        'signale_par',
        'signalable_type',
        'signalable_id',
        'motif',
        'description',
        'statut',
        'examine_par',
        'examine_le',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'examine_le' => 'datetime',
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
     * Obtient l'utilisateur qui a fait le signalement.
     */
    public function signalant(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'signale_par');
    }

    /**
     * Obtient l'administrateur qui a traité ce signalement.
     */
    public function modérateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'examine_par');
    }

    /**
     * Relation polymorphique vers l'objet signalé (User, Avis, Service, Message...).
     *
     * @return MorphTo
     */
    public function cible(): MorphTo
    {
        return $this->morphTo('signalable');
    }
}
