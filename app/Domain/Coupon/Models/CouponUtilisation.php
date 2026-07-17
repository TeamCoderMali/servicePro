<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Coupon/Models/CouponUtilisation.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Offre une traçabilité précise et auditable de chaque utilisation
 * de coupon de réduction par chaque utilisateur.
 *
 * QUEL EST SON RÔLE :
 * Assurer que la limite d'utilisation par client/utilisateur
 * n'est pas dépassée et stocker le montant effectivement déduit.
 *
 * ============================================================
 */

namespace App\Domain\Coupon\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domain\Utilisateur\Models\Utilisateur;
use App\Domain\Reservation\Models\Reservation;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CouponUtilisation extends Model
{
    protected $table = 'coupon_utilisations';

    public $timestamps = false;

    protected $fillable = [
        'coupon_id',
        'utilisateur_id',
        'reservation_id',
        'montant_reduit',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'montant_reduit' => 'float',
            'created_at' => 'datetime',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->created_at = $model->freshTimestamp();
        });
    }

    /**
     * ============================================================
     * RELATIONS D'ASSOCIATION
     * ============================================================
     */

    /**
     * Obtient le coupon.
     */
    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class, 'coupon_id');
    }

    /**
     * Obtient le client utilisateur.
     */
    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateur_id');
    }

    /**
     * Obtient la réservation associée.
     */
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class, 'reservation_id');
    }
}
