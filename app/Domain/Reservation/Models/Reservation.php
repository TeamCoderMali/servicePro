<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Reservation/Models/Reservation.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Représente l'entité transactionnelle centrale de la plateforme.
 * Stocke l'intégralité d'un contrat de service entre un client et un prestataire.
 *
 * QUEL EST SON RÔLE :
 * Gérer les changements de statut, appliquer les transitions métier autorisées,
 * figer les montants de facturation et les commissions applicables.
 *
 * POURQUOI CETTE ARCHITECTURE :
 * Placé dans Domain/Reservation/Models pour représenter le cœur de l'arborescence métier.
 *
 * ============================================================
 */

namespace App\Domain\Reservation\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Domain\Utilisateur\Models\Utilisateur;
use App\Domain\Service\Models\Service;
use App\Domain\Coupon\Models\Coupon;
use App\Domain\Reservation\Enums\StatutReservation;
use App\Exceptions\Domain\ReservationException;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'reservations';

    /**
     * Clé primaire ULID.
     */
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'reference',
        'client_id',
        'prestataire_id',
        'service_id',
        'statut',
        'planifie_le',
        'debut_effectif_le',
        'fin_effective_le',
        'duree_estimee_minutes',
        'type_intervention',
        'adresse_intervention',
        'latitude_intervention',
        'longitude_intervention',
        'notes_client',
        'notes_prestataire',
        'montant_base',
        'montant_reduction',
        'montant_total',
        'taux_commission',
        'montant_commission',
        'gains_prestataire',
        'coupon_id',
        'annule_le',
        'motif_annulation',
        'annule_par',
        'valide_le',
        'validation_automatique',
    ];

    protected function casts(): array
    {
        return [
            'statut' => StatutReservation::class,
            'planifie_le' => 'datetime',
            'debut_effectif_le' => 'datetime',
            'fin_effective_le' => 'datetime',
            'duree_estimee_minutes' => 'integer',
            'latitude_intervention' => 'float',
            'longitude_intervention' => 'float',
            'montant_base' => 'float',
            'montant_reduction' => 'float',
            'montant_total' => 'float',
            'taux_commission' => 'float',
            'montant_commission' => 'float',
            'gains_prestataire' => 'float',
            'annule_le' => 'datetime',
            'valide_le' => 'datetime',
            'validation_automatique' => 'boolean',
        ];
    }

    /**
     * ============================================================
     * RELATIONS D'ASSOCIATION
     * ============================================================
     */

    /**
     * Obtient le client qui a réservé.
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'client_id');
    }

    /**
     * Obtient le prestataire réservé.
     */
    public function prestataire(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'prestataire_id');
    }

    /**
     * Obtient la fiche du service réservé.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    /**
     * Obtient le coupon utilisé (si applicable).
     */
    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class, 'coupon_id');
    }

    /**
     * Obtient l'auteur de l'annulation.
     */
    public function auteurAnnulation(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'annule_par');
    }

    /**
     * ============================================================
     * MACHINE À ÉTATS / CONTRÔLE DE TRANSITIONS (DDD)
     * ============================================================
     */

    /**
     * Transitionne la réservation vers l'état 'CONFIRME' (accepté par le prestataire).
     *
     * @return void
     * @throws ReservationException Si transition interdite
     */
    public function accepter(): void
    {
        if ($this->statut !== StatutReservation::EN_ATTENTE) {
            throw ReservationException::transitionInterdite('accepter', $this->statut->value);
        }

        $this->update([
            'statut' => StatutReservation::CONFIRME
        ]);
    }

    /**
     * Transitionne la réservation vers l'état 'REFUSE' (refusé par le prestataire).
     *
     * @return void
     */
    public function refuser(): void
    {
        if ($this->statut !== StatutReservation::EN_ATTENTE) {
            throw ReservationException::transitionInterdite('refuser', $this->statut->value);
        }

        $this->update([
            'statut' => StatutReservation::REFUSE
        ]);
    }

    /**
     * Démarre la prestation (prestataire arrive ou commence à distance).
     *
     * @return void
     */
    public function demarrer(): void
    {
        if ($this->statut !== StatutReservation::CONFIRME) {
            throw ReservationException::transitionInterdite('demarrer', $this->statut->value);
        }

        $this->update([
            'statut' => StatutReservation::EN_COURS,
            'debut_effectif_le' => now()
        ]);
    }

    /**
     * Finalise la prestation côté prestataire (en attente de validation client).
     *
     * @return void
     */
    public function terminer(): void
    {
        if ($this->statut !== StatutReservation::EN_COURS) {
            throw ReservationException::transitionInterdite('terminer', $this->statut->value);
        }

        $this->update([
            'statut' => StatutReservation::TERMINE,
            'fin_effective_le' => now()
        ]);
    }

    /**
     * Valide la fin de la prestation (validation client ou automatique).
     * Cette action libère définitivement les fonds escrow vers le portefeuille du prestataire.
     *
     * @param bool $automatique Indique si déclenché par un Job cron de timeout
     * @return void
     */
    public function valider(bool $automatique = false): void
    {
        if ($this->statut !== StatutReservation::TERMINE) {
            throw ReservationException::transitionInterdite('valider', $this->statut->value);
        }

        $this->update([
            'statut' => StatutReservation::VALIDE,
            'valide_le' => now(),
            'validation_automatique' => $automatique
        ]);
    }

    /**
     * Annule la réservation.
     *
     * @param string $auteurId ID de l'utilisateur à l'origine (client, presta ou admin)
     * @param string $motif Motif de l'annulation
     * @return void
     */
    public function annuler(string $auteurId, string $motif): void
    {
        // On ne peut annuler que si non finalisé
        if ($this->statut->estTermine() || $this->statut === StatutReservation::EN_LITIGE) {
            throw ReservationException::transitionInterdite('annuler', $this->statut->value);
        }

        $this->update([
            'statut' => StatutReservation::ANNULE,
            'annule_le' => now(),
            'motif_annulation' => $motif,
            'annule_par' => $auteurId
        ]);
    }

    /**
     * Place la réservation sous litige.
     *
     * @return void
     */
    public function ouvrirLitige(): void
    {
        // On ne peut ouvrir un litige qu'après fin de service ou si en_cours
        if (!in_array($this->statut, [StatutReservation::TERMINE, StatutReservation::EN_COURS, StatutReservation::CONFIRME])) {
            throw ReservationException::transitionInterdite('ouvrirLitige', $this->statut->value);
        }

        $this->update([
            'statut' => StatutReservation::EN_LITIGE
        ]);
    }
}
