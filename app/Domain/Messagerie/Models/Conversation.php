<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Messagerie/Models/Conversation.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Représente le fil de discussion (Chat) entre un client et un prestataire.
 * Peut être autonome ou lié à une réservation spécifique.
 *
 * QUEL EST SON RÔLE :
 * Regrouper les messages de discussion, gérer l'ordonnancement par rapport
 * au dernier message et fournir un point de contrôle pour la modération.
 *
 * ============================================================
 */

namespace App\Domain\Messagerie\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Domain\Utilisateur\Models\Utilisateur;
use App\Domain\Reservation\Models\Reservation;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    use HasFactory;

    protected $table = 'conversations';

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
        'dernier_message_le',
    ];

    protected function casts(): array
    {
        return [
            'dernier_message_le' => 'datetime',
        ];
    }

    /**
     * ============================================================
     * RELATIONS D'ASSOCIATION
     * ============================================================
     */

    /**
     * Obtient la réservation liée (si applicable).
     */
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class, 'reservation_id');
    }

    /**
     * Obtient le client participant.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'client_id');
    }

    /**
     * Obtient le prestataire participant.
     */
    public function prestataire(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'prestataire_id');
    }

    /**
     * Obtient tous les messages de la conversation.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'conversation_id')->orderBy('created_at', 'asc');
    }
}
