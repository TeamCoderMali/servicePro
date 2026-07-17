<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Paiement/Models/Paiement.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Représente la trace d'un paiement effectué sur la plateforme.
 * Est directement couplé aux flux de Stripe.
 *
 * QUEL EST SON RÔLE :
 * Stocker l'état de la transaction financière côté banque/passerelle,
 * faire le lien avec la réservation et historiser les remboursements.
 *
 * ============================================================
 */

namespace App\Domain\Paiement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Domain\Reservation\Models\Reservation;
use App\Domain\Utilisateur\Models\Utilisateur;
use App\Domain\Paiement\Enums\StatutPaiement;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paiement extends Model
{
    use HasFactory;

    protected $table = 'paiements';

    /**
     * Clé primaire ULID.
     */
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'reservation_id',
        'payeur_id',
        'passerelle',
        'passerelle_paiement_id',
        'passerelle_statut_brut',
        'passerelle_intent_id',
        'montant',
        'devise',
        'statut',
        'paye_le',
        'rembourse_le',
        'montant_rembourse',
        'metadonnees',
    ];

    protected function casts(): array
    {
        return [
            'statut' => StatutPaiement::class,
            'montant' => 'float',
            'montant_rembourse' => 'float',
            'paye_le' => 'datetime',
            'rembourse_le' => 'datetime',
            'metadonnees' => 'array',
        ];
    }

    /**
     * ============================================================
     * RELATIONS D'ASSOCIATION
     * ============================================================
     */

    /**
     * Obtient la réservation payée.
     */
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class, 'reservation_id');
    }

    /**
     * Obtient le payeur (client).
     */
    public function payeur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'payeur_id');
    }
}
