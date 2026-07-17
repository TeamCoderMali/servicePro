<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Litige/Models/Litige.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Représente une procédure de contestation ouverte suite à une réservation.
 * C'est l'outil légal et de modération financière.
 *
 * QUEL EST SON RÔLE :
 * Gérer le cycle de vie du litige, stocker les preuves associées,
 * et enregistrer la décision arbitrale finale prise par l'administrateur.
 *
 * ============================================================
 */

namespace App\Domain\Litige\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Domain\Utilisateur\Models\Utilisateur;
use App\Domain\Reservation\Models\Reservation;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Litige extends Model
{
    use HasFactory;

    protected $table = 'litiges';

    /**
     * Clé primaire ULID.
     */
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'reservation_id',
        'ouvert_par',
        'statut',
        'motif',
        'description',
        'resolution',
        'type_resolution',
        'montant_resolution',
        'resolu_par',
        'resolu_le',
    ];

    protected function casts(): array
    {
        return [
            'montant_resolution' => 'float',
            'resolu_le' => 'datetime',
        ];
    }

    /**
     * ============================================================
     * RELATIONS D'ASSOCIATION
     * ============================================================
     */

    /**
     * Obtient la réservation contestée.
     */
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class, 'reservation_id');
    }

    /**
     * Obtient l'initiateur du litige.
     */
    public function auteur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'ouvert_par');
    }

    /**
     * Obtient l'arbitre administrateur.
     */
    public function arbitre(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'resolu_par');
    }

    /**
     * Obtient toutes les pièces de preuves déposées pour ce litige.
     */
    public function preuves(): HasMany
    {
        return $this->hasMany(PreuveLitige::class, 'litige_id');
    }
}
