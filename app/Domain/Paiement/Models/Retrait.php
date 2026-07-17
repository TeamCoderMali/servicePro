<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Paiement/Models/Retrait.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Gère les demandes de transfert de fonds (retrait) des prestataires
 * vers leur compte bancaire réel ou leur compte PayPal.
 *
 * QUEL EST SON RÔLE :
 * Sécuriser les informations de coordonnées bancaires (chiffrées en BDD),
 * suivre l'état du virement (Workflow de retrait) et lier l'administrateur
 * qui a traité le virement.
 *
 * ============================================================
 */

namespace App\Domain\Paiement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Domain\Utilisateur\Models\Utilisateur;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Retrait extends Model
{
    use HasFactory;

    protected $table = 'retraits';

    /**
     * Clé primaire ULID.
     */
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'prestataire_id',
        'montant',
        'frais',
        'montant_net',
        'methode',
        'coordonnees_bancaires',
        'statut',
        'traite_par',
        'traite_le',
        'notes_admin',
    ];

    protected function casts(): array
    {
        return [
            'montant' => 'float',
            'frais' => 'float',
            'montant_net' => 'float',
            // Le cast 'encrypted:array' chiffre automatiquement les données
            // avec la clé APP_KEY dans le .env lors de l'écriture en BDD.
            'coordonnees_bancaires' => 'encrypted:array',
            'traite_le' => 'datetime',
        ];
    }

    /**
     * ============================================================
     * RELATIONS D'ASSOCIATION
     * ============================================================
     */

    /**
     * Obtient le prestataire qui demande le retrait.
     */
    public function prestataire(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'prestataire_id');
    }

    /**
     * Obtient l'administrateur qui a traité ou rejeté ce retrait.
     */
    public function administrateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'traite_par');
    }
}
