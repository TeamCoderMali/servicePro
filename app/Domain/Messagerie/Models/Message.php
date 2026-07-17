<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Messagerie/Models/Message.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Représente un message individuel au sein d'une conversation.
 * Permet l'envoi de texte et de fichiers joints.
 *
 * QUEL EST SON RÔLE :
 * Enregistrer le contenu, l'expéditeur, l'état de lecture par le destinataire,
 * et s'associer aux WebSockets de broadcasting pour le temps réel.
 *
 * ============================================================
 */

namespace App\Domain\Messagerie\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Domain\Utilisateur\Models\Utilisateur;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    use SoftDeletes;

    protected $table = 'messages';

    /**
     * Clé primaire ULID.
     */
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * Cette table n'a pas besoin du timestamp 'updated_at' standard
     * car les messages envoyés sont immodifiables (on peut juste les supprimer).
     */
    public $timestamps = false;

    protected $fillable = [
        'id',
        'conversation_id',
        'expediteur_id',
        'contenu',
        'chemin_piece_jointe',
        'type_piece_jointe',
        'est_lu',
        'lu_le',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'est_lu' => 'boolean',
            'lu_le' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    /**
     * ============================================================
     * RELATIONS D'ASSOCIATION
     * ============================================================
     */

    /**
     * Obtient la conversation parente.
     */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class, 'conversation_id');
    }

    /**
     * Obtient l'expéditeur du message.
     */
    public function expediteur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'expediteur_id');
    }

    /**
     * ============================================================
     * MÉTHODES MÉTIER (LOGIQUE DU DOMAINE)
     * ============================================================
     */

    /**
     * Marque le message comme lu.
     *
     * @return void
     */
    public function marquerCommeLu(): void
    {
        if (!$this->est_lu) {
            $this->update([
                'est_lu' => true,
                'lu_le' => now()
            ]);
        }
    }
}
