<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Avis/Models/Avis.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Représente la note et le commentaire laissés par un client après un service.
 * C'est le fondement de la confiance sur la plateforme (social proof).
 *
 * QUEL EST SON RÔLE :
 * Valider la note (1-5), stocker le commentaire, autoriser la réponse du prestataire
 * et gérer la modération admin (avis signalés).
 *
 * ============================================================
 */

namespace App\Domain\Avis\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Domain\Utilisateur\Models\Utilisateur;
use App\Domain\Reservation\Models\Reservation;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Avis extends Model
{
    use HasFactory;

    protected $table = 'avis';

    /**
     * Clé primaire ULID.
     */
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'reservation_id',
        'client_id',
        'prestataire_id',
        'note',
        'commentaire',
        'reponse_prestataire',
        'repondu_le',
        'est_visible',
        'signale_le',
        'motif_signalement',
        'modere_par',
    ];

    protected function casts(): array
    {
        return [
            'note' => 'integer',
            'repondu_le' => 'datetime',
            'est_visible' => 'boolean',
            'signale_le' => 'datetime',
        ];
    }

    /**
     * ============================================================
     * RELATIONS D'ASSOCIATION
     * ============================================================
     */

    /**
     * Obtient la réservation associée à cet avis.
     */
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class, 'reservation_id');
    }

    /**
     * Obtient le client rédacteur.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'client_id');
    }

    /**
     * Obtient le prestataire évalué.
     */
    public function prestataire(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'prestataire_id');
    }

    /**
     * Obtient le modérateur admin.
     */
    public function moderateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'modere_par');
    }
}
