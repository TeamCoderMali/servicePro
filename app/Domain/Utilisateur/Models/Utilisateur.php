<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Utilisateur/Models/Utilisateur.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * C'est le modèle d'accès aux données pour la table 'utilisateurs'.
 * Elle représente l'entité centrale de notre domaine utilisateur.
 *
 * QUEL EST SON RÔLE :
 * Gérer l'authentification (via Sanctum/JWT), les rôles et permissions (via Spatie),
 * la traçabilité des modifications (via Activitylog) et les relations avec
 * les autres entités (profils, réservations, portefeuilles, parrainages).
 *
 * POURQUOI CETTE ARCHITECTURE :
 * Située dans le dossier Domain/Utilisateur/Models (Clean Architecture / DDD),
 * elle isole le modèle de données utilisateur et sa logique de persistance
 * au sein de son propre sous-domaine.
 *
 * POURQUOI CE DESIGN PATTERN :
 * Utilise le pattern Active Record de Laravel (Eloquent) couplé aux
 * principes DDD en encapsulant les états et les relations du domaine.
 *
 * ============================================================
 */

namespace App\Domain\Utilisateur\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use App\Domain\Utilisateur\Enums\TypeUtilisateur;
use App\Domain\Utilisateur\Enums\StatutCompte;
use App\Domain\Prestataire\Models\ProfilPrestataire;
use App\Domain\Paiement\Models\Portefeuille;
use App\Domain\Reservation\Models\Reservation;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Utilisateur extends Authenticatable implements JWTSubject
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;
    use SoftDeletes;
    use HasRoles;
    use LogsActivity;

    /**
     * Le nom de la table associée au modèle.
     * Par défaut, Laravel cherche la forme plurielle en anglais.
     * Nous forçons ici le nom de la table en français.
     *
     * @var string
     */
    protected $table = 'utilisateurs';

    /**
     * Indique si les clés primaires sont des ULID.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * Le type de clé primaire (ULID).
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Les attributs qui sont assignables en masse (Mass Assignment).
     * Les noms de colonnes sont en français.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'type',
        'prenom',
        'nom',
        'email',
        'telephone',
        'mot_de_passe',
        'statut',
        'email_verifie_le',
        'telephone_verifie_le',
        'deux_facteurs_actif',
        'deux_facteurs_secret',
        'deux_facteurs_codes_recuperation',
        'locale',
        'fuseau_horaire',
        'code_parrainage',
        'parraine_par',
        'derniere_connexion_le',
        'derniere_connexion_ip',
    ];

    /**
     * Les attributs qui doivent être masqués pour la sérialisation (ex: JSON).
     * Garantit la sécurité des données sensibles.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'mot_de_passe',
        'remember_token',
        'deux_facteurs_secret',
        'deux_facteurs_codes_recuperation',
    ];

    /**
     * Les casts de types pour les attributs.
     * Convertit automatiquement les types BDD en objets/types PHP.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => TypeUtilisateur::class,
            'statut' => StatutCompte::class,
            'email_verifie_le' => 'datetime',
            'telephone_verifie_le' => 'datetime',
            'deux_facteurs_actif' => 'boolean',
            'derniere_connexion_le' => 'datetime',
        ];
    }

    /**
     * ============================================================
     * CONFIGURATION AUDIT / LOGS D'ACTIVITÉ (Spatie)
     * ============================================================
     */

    /**
     * Configure les options de journalisation des activités pour ce modèle.
     * Définit quels attributs enregistrer lors d'une modification.
     *
     * @return LogOptions Les options configurées
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['prenom', 'nom', 'email', 'telephone', 'statut', 'type'])
            ->logOnlyDirty() // N'enregistre que les champs modifiés
            ->dontLogEmptyChanges() // Évite de créer un log s'il n'y a pas de changement
            ->setDescriptionForEvent(fn(string $eventName) => "L'utilisateur a été {$eventName}.");
    }

    /**
     * ============================================================
     * CONTRAT JWT (PHPOpenSourceSaver\JWTAuth)
     * ============================================================
     */

    /**
     * Obtient l'identifiant unique à stocker dans le sujet du JWT.
     * Cet identifiant est l'ULID de l'utilisateur.
     *
     * @return mixed L'ULID du modèle
     */
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /**
     * Retourne un tableau associatif contenant les revendications personnalisées à ajouter au JWT.
     * Permet d'injecter des données utiles au frontend directement dans le token.
     *
     * @return array Le tableau des claims personnalisés
     */
    public function getJWTCustomClaims(): array
    {
        return [
            'type'   => $this->type->value,
            'statut' => $this->statut->value,
            'nom_complet' => $this->prenom . ' ' . $this->nom,
        ];
    }

    /**
     * ============================================================
     * RELATIONS D'ASSOCIATION (ORM Eloquent)
     * ============================================================
     */

    /**
     * Obtient le profil prestataire lié à l'utilisateur (si type = prestataire).
     *
     * @return HasOne Relation Eloquent HasOne
     */
    public function profilPrestataire(): HasOne
    {
        return $this->hasOne(ProfilPrestataire::class, 'utilisateur_id');
    }

    /**
     * Obtient le portefeuille lié à l'utilisateur.
     * Chaque utilisateur a un unique portefeuille (Client, Prestataire, Admin...).
     *
     * @return HasOne Relation Eloquent HasOne
     */
    public function portefeuille(): HasOne
    {
        return $this->hasOne(Portefeuille::class, 'utilisateur_id');
    }

    /**
     * Obtient les réservations effectuées par cet utilisateur en tant que Client.
     *
     * @return HasMany Relation Eloquent HasMany
     */
    public function reservationsClient(): HasMany
    {
        return $this->hasMany(Reservation::class, 'client_id');
    }

    /**
     * Obtient les réservations reçues par cet utilisateur en tant que Prestataire.
     *
     * @return HasMany Relation Eloquent HasMany
     */
    public function reservationsPrestataire(): HasMany
    {
        return $this->hasMany(Reservation::class, 'prestataire_id');
    }

    /**
     * Obtient les services proposés par cet utilisateur en tant que Prestataire.
     *
     * @return HasMany Relation Eloquent HasMany
     */
    public function services(): HasMany
    {
        return $this->hasMany(\App\Domain\Service\Models\Service::class, 'prestataire_id');
    }

    /**
     * Obtient le parrain de cet utilisateur.
     * Un utilisateur peut être parrainé par un autre utilisateur.
     *
     * @return BelongsTo Relation Eloquent BelongsTo
     */
    public function parrain(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parraine_par');
    }

    /**
     * Obtient les filleuls parrainés par cet utilisateur.
     * Un utilisateur peut avoir parrainé plusieurs filleuls.
     *
     * @return HasMany Relation Eloquent HasMany
     */
    public function filleuls(): HasMany
    {
        return $this->hasMany(self::class, 'parraine_par');
    }

    /**
     * ============================================================
     * MÉTHODES MÉTIER (LOGIQUE DU DOMAINE)
     * ============================================================
     */

    /**
     * Récupère le mot de passe de l'utilisateur pour l'authentification.
     * Surcharge la méthode standard de Laravel pour correspondre à notre champ en français.
     *
     * @return string Le mot de passe crypté
     */
    public function getAuthPassword(): string
    {
        return $this->mot_de_passe;
    }
}
