<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Paiement/Models/TransactionPortefeuille.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Représente une ligne comptable du Ledger interne des portefeuilles.
 * Cette table est strictement immutable. Elle n'est jamais modifiée ou supprimée.
 *
 * QUEL EST SON RÔLE :
 * Enregistrer l'historique complet, précis et auditable de tous les mouvements.
 * Lier le mouvement financier à l'entité source (réservation, virement, etc.)
 * grâce à une relation polymorphique.
 *
 * ============================================================
 */

namespace App\Domain\Paiement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class TransactionPortefeuille extends Model
{
    protected $table = 'transactions_portefeuille';

    /**
     * Clé primaire ULID.
     */
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * Désactive les timestamps automatiques de Laravel.
     * Cette table est immutable et n'a qu'un champ 'created_at'.
     */
    public $timestamps = false;

    protected $fillable = [
        'id',
        'portefeuille_id',
        'type',
        'categorie',
        'montant',
        'solde_avant',
        'solde_apres',
        'referenceable_type',
        'referenceable_id',
        'description',
        'metadonnees',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'montant' => 'float',
            'solde_avant' => 'float',
            'solde_apres' => 'float',
            'metadonnees' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /**
     * ============================================================
     * RELATIONS D'ASSOCIATION
     * ============================================================
     */

    /**
     * Obtient le portefeuille associé.
     */
    public function portefeuille(): BelongsTo
    {
        return $this->belongsTo(Portefeuille::class, 'portefeuille_id');
    }

    /**
     * Relation polymorphique vers l'entité métier source.
     * Permet d'obtenir l'objet lié (ex: une Reservation ou un Retrait).
     *
     * @return MorphTo
     */
    public function source(): MorphTo
    {
        return $this->morphTo('referenceable');
    }
}
