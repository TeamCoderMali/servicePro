<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Categorie/Models/Categorie.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Représente une catégorie ou sous-catégorie de services de la plateforme.
 * Organise l'offre commerciale sous forme d'arborescence.
 *
 * QUEL EST SON RÔLE :
 * Permettre la classification des services, le filtrage des prestataires
 * et la navigation thématique.
 *
 * POURQUOI CETTE ARCHITECTURE :
 * Situé dans Domain/Categorie/Models pour isoler les classifications de services.
 *
 * ============================================================
 */

namespace App\Domain\Categorie\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Domain\Service\Models\Service;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categorie extends Model
{
    use HasFactory;

    protected $table = 'categories';

    /**
     * Clé primaire auto-incrémentée (standard pour les classifications).
     */
    protected $primaryKey = 'id';

    protected $fillable = [
        'parent_id',
        'nom',
        'slug',
        'description',
        'icone',
        'image',
        'est_active',
        'ordre_affichage',
    ];

    protected function casts(): array
    {
        return [
            'est_active' => 'boolean',
            'ordre_affichage' => 'integer',
        ];
    }

    /**
     * ============================================================
     * RELATIONS D'ASSOCIATION
     * ============================================================
     */

    /**
     * Obtient la catégorie parente.
     *
     * @return BelongsTo
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * Obtient les sous-catégories associées.
     *
     * @return HasMany
     */
    public function sousCategories(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('ordre_affichage');
    }

    /**
     * Obtient les services liés à cette catégorie.
     *
     * @return HasMany
     */
    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'categorie_id');
    }

    /**
     * ============================================================
     * MÉTHODES MÉTIER (LOGIQUE DU DOMAINE)
     * ============================================================
     */

    /**
     * Indique s'il s'agit d'une catégorie racine (pas de parent).
     *
     * @return bool
     */
    public function estRacine(): bool
    {
        return $this->parent_id === null;
    }

    /**
     * Indique s'il s'agit d'une sous-catégorie.
     *
     * @return bool
     */
    public function estSousCategorie(): bool
    {
        return $this->parent_id !== null;
    }
}
