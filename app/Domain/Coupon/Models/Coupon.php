<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Coupon/Models/Coupon.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Représente un coupon de réduction applicable lors d'une réservation.
 * C'est un instrument commercial critique pour stimuler l'activité.
 *
 * QUEL EST SON RÔLE :
 * Valider l'applicabilité d'une réduction (dates, montants, limites)
 * et calculer le montant de la remise.
 *
 * POURQUOI CETTE ARCHITECTURE :
 * Placé dans Domain/Coupon/Models pour isoler les règles de promotion.
 *
 * ============================================================
 */

namespace App\Domain\Coupon\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Domain\Utilisateur\Models\Utilisateur;
use App\Domain\Categorie\Models\Categorie;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Coupon extends Model
{
    use HasFactory;

    protected $table = 'coupons';

    protected $fillable = [
        'code',
        'type',
        'valeur',
        'montant_minimum_commande',
        'reduction_maximale',
        'limite_utilisation',
        'limite_par_utilisateur',
        'fois_utilise',
        'valide_du',
        'valide_jusqu_au',
        'est_actif',
        'categorie_id',
        'prestataire_id',
        'cree_par',
    ];

    protected function casts(): array
    {
        return [
            'valeur' => 'float',
            'montant_minimum_commande' => 'float',
            'reduction_maximale' => 'float',
            'limite_utilisation' => 'integer',
            'limite_par_utilisateur' => 'integer',
            'fois_utilise' => 'integer',
            'valide_du' => 'datetime',
            'valide_jusqu_au' => 'datetime',
            'est_actif' => 'boolean',
        ];
    }

    /**
     * ============================================================
     * RELATIONS D'ASSOCIATION
     * ============================================================
     */

    /**
     * Obtient la catégorie à laquelle ce coupon est restreint.
     */
    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    /**
     * Obtient le prestataire auquel ce coupon est restreint.
     */
    public function prestataire(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'prestataire_id');
    }

    /**
     * Obtient le créateur (administrateur) du coupon.
     */
    public function createur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'cree_par');
    }

    /**
     * ============================================================
     * MÉTHODES MÉTIER (LOGIQUE DU DOMAINE)
     * ============================================================
     */

    /**
     * Vérifie si le coupon peut être appliqué à une commande.
     *
     * @param float $montantCommande Montant total du panier (base)
     * @param string|null $prestataireId ID du prestataire concerné
     * @param int|null $categorieId ID de la catégorie concernée
     * @return bool Vrai si valide
     */
    public function estValidePour(float $montantCommande, ?string $prestataireId = null, ?int $categorieId = null): bool
    {
        // 1. Statut actif
        if (!$this->est_actif) {
            return false;
        }

        // 2. Dates de validité
        $maintenant = now();
        if ($maintenant->lt($this->valide_du)) {
            return false;
        }
        if ($this->valide_jusqu_au && $maintenant->gt($this->valide_jusqu_au)) {
            return false;
        }

        // 3. Limite d'utilisation globale
        if ($this->limite_utilisation !== null && $this->fois_utilise >= $this->limite_utilisation) {
            return false;
        }

        // 4. Montant minimum de commande
        if ($this->montant_minimum_commande !== null && $montantCommande < $this->montant_minimum_commande) {
            return false;
        }

        // 5. Restriction de prestataire
        if ($this->prestataire_id !== null && $this->prestataire_id !== $prestataireId) {
            return false;
        }

        // 6. Restriction de catégorie
        if ($this->categorie_id !== null && $this->categorie_id !== $categorieId) {
            return false;
        }

        return true;
    }

    /**
     * Calcule le montant de la réduction pour un montant de commande donné.
     *
     * @param float $montantCommande
     * @return float Réduction calculée
     */
    public function calculerReduction(float $montantCommande): float
    {
        if ($this->type === 'montant_fixe') {
            // La réduction ne peut pas dépasser le montant de la commande
            return min($this->valeur, $montantCommande);
        }

        // Pourcentage
        $reduction = $montantCommande * ($this->valeur / 100);

        // Plafonne la réduction si spécifié
        if ($this->reduction_maximale !== null) {
            $reduction = min($reduction, $this->reduction_maximale);
        }

        return round($reduction, 2);
    }
}
