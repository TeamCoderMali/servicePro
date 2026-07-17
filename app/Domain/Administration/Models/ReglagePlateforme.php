<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Administration/Models/ReglagePlateforme.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Permet de surcharger les configurations du fichier `config/plateforme.php`
 * de manière dynamique en base de données.
 *
 * QUEL EST SON RÔLE :
 * Offrir une méthode statique pour obtenir un réglage casté dans son bon type PHP,
 * évitant ainsi d'avoir à faire des conversions manuelles dans le code.
 *
 * ============================================================
 */

namespace App\Domain\Administration\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domain\Utilisateur\Models\Utilisateur;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReglagePlateforme extends Model
{
    protected $table = 'reglages_plateforme';

    /**
     * Seulement updated_at. Désactive le timestamps standard de Laravel
     * car la création est faite manuellement (seeder) et on ne fait que modifier.
     */
    public $timestamps = false;

    protected $fillable = [
        'cle',
        'valeur',
        'type_valeur',
        'description',
        'est_modifiable_admin',
        'modifie_par',
        'updated_at',
    ];

    protected static function boot()
    {
        parent::boot();
        static::saving(function ($model) {
            $model->updated_at = $model->freshTimestamp();
        });
    }

    /**
     * ============================================================
     * RELATIONS D'ASSOCIATION
     * ============================================================
     */

    /**
     * Obtient le dernier admin ayant modifié ce réglage.
     */
    public function modificateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'modifie_par');
    }

    /**
     * ============================================================
     * SERVICES STATIQUES DE RÉCUPÉRATION (ACCESSORS)
     * ============================================================
     */

    /**
     * Récupère un réglage par sa clé et le retourne casté dans son type PHP natif.
     * Si le réglage n'existe pas en base de données, utilise le fichier de configuration par défaut.
     *
     * @param string $cle La clé du réglage (ex: "commission_taux_defaut")
     * @param mixed $valeurParDefaut Valeur de secours
     * @return mixed Valeur typée PHP
     */
    public static function obtenir(string $cle, mixed $valeurParDefaut = null): mixed
    {
        $reglage = self::where('cle', $cle)->first();

        if (!$reglage) {
            return $valeurParDefaut;
        }

        return match ($reglage->type_valeur) {
            'integer' => (int) $reglage->valeur,
            'decimal' => (float) $reglage->valeur,
            'boolean' => filter_var($reglage->valeur, FILTER_VALIDATE_BOOLEAN),
            'json'    => json_decode($reglage->valeur, true),
            default   => $reglage->valeur,
        };
    }
}
