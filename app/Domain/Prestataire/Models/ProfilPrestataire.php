<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Prestataire/Models/ProfilPrestataire.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Représente le profil professionnel spécifique d'un prestataire.
 * Permet d'isoler les données d'onboarding pro (KYC, géolocalisation,
 * abonnement, réputation) de la table principale des utilisateurs.
 *
 * QUEL EST SON RÔLE :
 * Contenir les informations professionnelles, calculer la pertinence géographique
 * et gérer le statut de conformité légale (KYC) et commerciale (Premium).
 *
 * POURQUOI CETTE ARCHITECTURE :
 * Situé dans Domain/Prestataire/Models, ce modèle représente l'agrégat
 * métier du Prestataire.
 *
 * POURQUOI CE DESIGN PATTERN :
 * Active Record étendu pour encapsuler les règles métier d'éligibilité.
 *
 * ============================================================
 */

namespace App\Domain\Prestataire\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Domain\Utilisateur\Models\Utilisateur;
use App\Domain\Prestataire\Enums\StatutKyc;
use App\Domain\Prestataire\Enums\StatutDisponibilite;
use App\Domain\Service\Models\Service; // À créer
use App\Domain\Reservation\Models\Reservation;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProfilPrestataire extends Model
{
    use HasFactory;

    /**
     * Table associée.
     *
     * @var string
     */
    protected $table = 'profils_prestataires';

    /**
     * Clé primaire non auto-incrémentée (ULID).
     */
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * Attributs assignables en masse.
     */
    protected $fillable = [
        'id',
        'utilisateur_id',
        'biographie',
        'annees_experience',
        'langues_parlees',
        'adresse',
        'ville',
        'code_postal',
        'pays',
        'latitude',
        'longitude',
        'rayon_intervention_km',
        'abonnement',
        'abonnement_expire_le',
        'statut_kyc',
        'kyc_verifie_le',
        'kyc_verifie_par',
        'note_moyenne',
        'nombre_avis',
        'nombre_reservations_terminees',
        'temps_reponse_minutes',
        'taux_acceptation',
        'est_mis_en_avant',
        'mis_en_avant_jusqu_au',
        'statut_disponibilite',
        'taux_commission_personnalise',
    ];

    /**
     * Casts de types.
     */
    protected function casts(): array
    {
        return [
            'langues_parlees' => 'array',
            'latitude' => 'float',
            'longitude' => 'float',
            'rayon_intervention_km' => 'integer',
            'abonnement_expire_le' => 'datetime',
            'statut_kyc' => StatutKyc::class,
            'kyc_verifie_le' => 'datetime',
            'note_moyenne' => 'float',
            'nombre_avis' => 'integer',
            'nombre_reservations_terminees' => 'integer',
            'temps_reponse_minutes' => 'integer',
            'taux_acceptation' => 'float',
            'est_mis_en_avant' => 'boolean',
            'mis_en_avant_jusqu_au' => 'datetime',
            'statut_disponibilite' => StatutDisponibilite::class,
            'taux_commission_personnalise' => 'float',
        ];
    }

    /**
     * ============================================================
     * RELATIONS D'ASSOCIATION (ORM Eloquent)
     * ============================================================
     */

    /**
     * Obtient l'utilisateur auquel ce profil appartient.
     *
     * @return BelongsTo
     */
    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateur_id');
    }

    /**
     * Obtient l'administrateur qui a validé le KYC de ce prestataire.
     *
     * @return BelongsTo
     */
    public function kycVerificateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'kyc_verifie_par');
    }

    /**
     * ============================================================
     * MÉTHODES MÉTIER (LOGIQUE DU DOMAINE)
     * ============================================================
     */

    /**
     * Détermine si le prestataire est éligible pour recevoir des réservations.
     * Le prestataire doit être approuvé KYC et avoir un statut de disponibilité adéquat.
     *
     * @return bool Vrai si éligible
     */
    public function estEligible(): bool
    {
        // 1. L'identité doit être vérifiée (KYC)
        if ($this->statut_kyc !== StatutKyc::APPROUVE) {
            return false;
        }

        // 2. Le prestataire doit avoir marqué son statut comme disponible ou occupé
        // (En vacances ou Inactif bloque les commandes immédiates)
        return $this->statut_disponibilite->accepteReservations();
    }

    /**
     * Détermine si le prestataire possède un abonnement premium actif.
     *
     * @return bool
     */
    public function estPremium(): bool
    {
        if ($this->abonnement !== 'premium') {
            return false;
        }

        // Si la date d'expiration est renseignée, vérifie qu'elle n'est pas passée
        if ($this->abonnement_expire_le && $this->abonnement_expire_le->isPast()) {
            return false;
        }

        return true;
    }

    /**
     * Calcule le taux de commission applicable pour ce prestataire.
     * Si un taux personnalisé est configuré, il prime.
     * Sinon, on applique le taux défini par son plan d'abonnement (Premium vs Gratuit).
     *
     * @return float Le taux applicable en pourcentage (ex: 15.00)
     */
    public function getTauxCommissionApplicable(): float
    {
        // 1. Priorité au taux négocié personnalisé
        if ($this->taux_commission_personnalise !== null) {
            return $this->taux_commission_personnalise;
        }

        // 2. Sinon, dépend de l'abonnement
        if ($this->estPremium()) {
            return (float) config('plateforme.abonnement.premium.commission_taux');
        }

        return (float) config('plateforme.abonnement.gratuit.commission_taux');
    }
}
