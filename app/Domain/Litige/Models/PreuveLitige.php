<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Litige/Models/PreuveLitige.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Stocke les fichiers justificatifs (photos, contrats, captures d'écran)
 * soumis par les parties pour appuyer leur demande dans le litige.
 *
 * QUEL EST SON RÔLE :
 * Lier le fichier physique stocké de manière sécurisée (S3/Local privé)
 * à son auteur et à la procédure de litige.
 *
 * ============================================================
 */

namespace App\Domain\Litige\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domain\Utilisateur\Models\Utilisateur;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PreuveLitige extends Model
{
    protected $table = 'preuves_litiges';

    /**
     * Cette table est immutable (on ne modifie pas une preuve déposée).
     * Elle contient uniquement 'created_at'.
     */
    public $timestamps = false;

    protected $fillable = [
        'litige_id',
        'uploade_par',
        'chemin_fichier',
        'type_fichier',
        'description',
        'created_at',
    ];

    /**
     * Boot methode pour forcer le created_at à la création.
     */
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
     * Obtient le litige auquel cette preuve est rattachée.
     */
    public function litige(): BelongsTo
    {
        return $this->belongsTo(Litige::class, 'litige_id');
    }

    /**
     * Obtient l'utilisateur qui a déposé cette preuve.
     */
    public function auteur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'uploade_par');
    }
}
