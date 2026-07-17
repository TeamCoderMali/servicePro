<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Prestataire/Models/DocumentKyc.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Représente un fichier de justificatif d'identité soumis par un prestataire.
 * C'est le cœur de la validation légale.
 *
 * QUEL EST SON RÔLE :
 * Suivre l'approbation d'un document, masquer le chemin physique sur le serveur,
 * et notifier les expirations de validité.
 *
 * ============================================================
 */

namespace App\Domain\Prestataire\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Domain\Utilisateur\Models\Utilisateur;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentKyc extends Model
{
    use HasFactory;

    protected $table = 'documents_kyc';

    /**
     * Clé primaire ULID.
     */
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'utilisateur_id',
        'type_document',
        'chemin_fichier',
        'nom_fichier_original',
        'statut',
        'motif_rejet',
        'examine_par',
        'examine_le',
        'expire_le',
    ];

    protected function casts(): array
    {
        return [
            'examine_le' => 'datetime',
            'expire_le' => 'date',
        ];
    }

    /**
     * ============================================================
     * RELATIONS D'ASSOCIATION
     * ============================================================
     */

    /**
     * Obtient le prestataire propriétaire du document.
     */
    public function prestataire(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateur_id');
    }

    /**
     * Obtient l'administrateur qui a validé ou rejeté ce document.
     */
    public function administrateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'examine_par');
    }
}
