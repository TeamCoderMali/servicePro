<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Service/Models/Service.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Représente une offre de service spécifique proposée par un prestataire.
 * C'est le produit de base achetable sur la plateforme.
 *
 * QUEL EST SON RÔLE :
 * Gérer la définition du service, son prix (fixe, horaire ou devis),
 * son mode de livraison (à domicile ou à distance) et ses liaisons.
 *
 * POURQUOI CETTE ARCHITECTURE :
 * Placé dans Domain/Service/Models pour encapsuler toute la logique d'offre.
 *
 * ============================================================
 */

namespace App\Domain\Service\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Domain\Utilisateur\Models\Utilisateur;
use App\Domain\Categorie\Models\Categorie;
use App\Domain\Reservation\Models\Reservation;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'services';

    /**
     * Clé primaire ULID.
     */
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'prestataire_id',
        'categorie_id',
        'titre',
        'description',
        'type_tarification',
        'prix',
        'prix_minimum',
        'prix_maximum',
        'duree_estimee_minutes',
        'type_intervention',
        'est_actif',
        'nombre_reservations',
    ];

    protected function casts(): array
    {
        return [
            'prix' => 'float',
            'prix_minimum' => 'float',
            'prix_maximum' => 'float',
            'duree_estimee_minutes' => 'integer',
            'est_actif' => 'boolean',
            'nombre_reservations' => 'integer',
        ];
    }

    /**
     * ============================================================
     * RELATIONS D'ASSOCIATION
     * ============================================================
     */

    /**
     * Obtient le prestataire qui propose ce service.
     *
     * @return BelongsTo
     */
    public function prestataire(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'prestataire_id');
    }

    /**
     * Obtient la catégorie du service.
     *
     * @return BelongsTo
     */
    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    /**
     * Obtient les réservations de ce service.
     *
     * @return HasMany
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'service_id');
    }

    /**
     * ============================================================
     * MÉTHODES MÉTIER (LOGIQUE DU DOMAINE)
     * ============================================================
     */

    /**
     * Indique si le service requiert un devis sur mesure.
     *
     * @return bool
     */
    public function necessiteDevis(): bool
    {
        return $this->type_tarification === 'devis';
    }

    /**
     * Calcule le prix final estimé pour une durée donnée (en minutes).
     * Utile si le tarif est horaire.
     *
     * @param int $dureeMinutes Durée demandée pour le service
     * @return float Le prix calculé en euros
     */
    public function calculerPrixPourDuree(int $dureeMinutes): float
    {
        if ($this->necessiteDevis()) {
            return 0.00;
        }

        if ($this->type_tarification === 'fixe') {
            return $this->prix;
        }

        // Si tarif horaire, fait une règle de trois sur le tarif par heure
        // (prix représente le tarif horaire si type_tarification = 'horaire')
        $heures = $dureeMinutes / 60;
        return round($this->prix * $heures, 2);
    }
}
