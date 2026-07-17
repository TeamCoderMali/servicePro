<?php

/**
 * ============================================================
 * FICHIER : app/Domain/Paiement/Models/Portefeuille.php
 * ============================================================
 *
 * POURQUOI CETTE CLASSE EXISTE :
 * Représente le compte virtuel interne d'un utilisateur sur la plateforme.
 * C'est le support des soldes escrow (bloqués) et disponibles.
 *
 * QUEL EST SON RÔLE :
 * Offrir une API interne pour créditer/débiter un compte utilisateur
 * tout en respectant les contraintes comptables (solde >= 0, etc.).
 *
 * ============================================================
 */

namespace App\Domain\Paiement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Domain\Utilisateur\Models\Utilisateur;
use App\Domain\Paiement\Enums\TypeTransaction;
use App\Exceptions\Domain\PaiementException;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Portefeuille extends Model
{
    use HasFactory;

    protected $table = 'portefeuilles';

    /**
     * Clé primaire ULID.
     */
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'utilisateur_id',
        'solde_disponible',
        'solde_en_attente',
        'total_gagne',
        'total_depense',
        'total_commission_paye',
        'devise',
        'est_gele',
    ];

    protected function casts(): array
    {
        return [
            'solde_disponible' => 'float',
            'solde_en_attente' => 'float',
            'total_gagne' => 'float',
            'total_depense' => 'float',
            'total_commission_paye' => 'float',
            'est_gele' => 'boolean',
        ];
    }

    /**
     * ============================================================
     * RELATIONS D'ASSOCIATION
     * ============================================================
     */

    /**
     * Obtient le propriétaire du portefeuille.
     */
    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateur_id');
    }

    /**
     * Obtient toutes les transactions associées à ce portefeuille (Ledger).
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(TransactionPortefeuille::class, 'portefeuille_id');
    }

    /**
     * ============================================================
     * MÉTHODES MÉTIER (LOGIQUE DE COMPTABILITÉ DOUBLE / LEDGER)
     * ============================================================
     */

    /**
     * Crédite le solde disponible (ex: versement direct, recharge).
     *
     * @param float $montant Montant à créditer
     * @param TypeTransaction $categorie Raison comptable
     * @param string $description
     * @param Model|null $reference Entité liée (Reservation...)
     * @return TransactionPortefeuille La ligne de transaction créée dans le ledger
     */
    public function crediterDisponible(
        float $montant,
        TypeTransaction $categorie,
        string $description,
        ?Model $reference = null
    ): TransactionPortefeuille {
        if ($montant <= 0) {
            throw new \InvalidArgumentException("Le montant du crédit doit être supérieur à zéro.");
        }

        if ($this->est_gele) {
            throw new \RuntimeException("Le portefeuille est gelé. Crédit impossible.");
        }

        $soldeAvant = $this->solde_disponible;
        $soldeApres = $soldeAvant + $montant;

        $this->update([
            'solde_disponible' => $soldeApres,
            'total_gagne' => $categorie === TypeTransaction::LIBERATION_ESCROW ? $this->total_gagne + $montant : $this->total_gagne
        ]);

        return $this->enregistrerTransaction('credit', $categorie, $montant, $soldeAvant, $soldeApres, $description, $reference);
    }

    /**
     * Débite le solde disponible (ex: paiement réservation, retrait).
     *
     * @param float $montant Montant à débiter
     * @param TypeTransaction $categorie Raison comptable
     * @param string $description
     * @param Model|null $reference
     * @return TransactionPortefeuille
     */
    public function debiterDisponible(
        float $montant,
        TypeTransaction $categorie,
        string $description,
        ?Model $reference = null
    ): TransactionPortefeuille {
        if ($montant <= 0) {
            throw new \InvalidArgumentException("Le montant du débit doit être supérieur à zéro.");
        }

        if ($this->est_gele) {
            throw new \RuntimeException("Le portefeuille est gelé. Débit impossible.");
        }

        if ($this->solde_disponible < $montant) {
            throw PaiementException::soldeInsuffisant($this->solde_disponible, $montant);
        }

        $soldeAvant = $this->solde_disponible;
        $soldeApres = $soldeAvant - $montant;

        $this->update([
            'solde_disponible' => $soldeApres,
            'total_depense' => $categorie === TypeTransaction::PAIEMENT_RESERVATION ? $this->total_depense + $montant : $this->total_depense
        ]);

        return $this->enregistrerTransaction('debit', $categorie, $montant, $soldeAvant, $soldeApres, $description, $reference);
    }

    /**
     * Bloque des fonds en Escrow (déplace le montant de disponible vers en attente).
     *
     * @param float $montant
     * @return void
     */
    /**
     * Bloque des fonds en Escrow (déplace le montant de disponible vers en attente)
     * et enregistre la transaction de débit.
     *
     * @param float $montant
     * @param TypeTransaction $categorie
     * @param string $description
     * @param Model|null $reference
     * @return TransactionPortefeuille
     */
    public function bloquerEnEscrow(
        float $montant,
        TypeTransaction $categorie,
        string $description,
        ?Model $reference = null
    ): TransactionPortefeuille {
        if ($montant <= 0) {
            throw new \InvalidArgumentException("Le montant à bloquer doit être supérieur à zéro.");
        }

        if ($this->est_gele) {
            throw new \RuntimeException("Le portefeuille est gelé. Bloquage en Escrow impossible.");
        }

        if ($this->solde_disponible < $montant) {
            throw PaiementException::soldeInsuffisant($this->solde_disponible, $montant);
        }

        $soldeAvant = $this->solde_disponible;
        $soldeApres = $soldeAvant - $montant;

        $this->update([
            'solde_disponible' => $soldeApres,
            'solde_en_attente' => $this->solde_en_attente + $montant,
            'total_depense' => $categorie === TypeTransaction::PAIEMENT_RESERVATION ? $this->total_depense + $montant : $this->total_depense
        ]);

        return $this->enregistrerTransaction('debit', $categorie, $montant, $soldeAvant, $soldeApres, $description, $reference);
    }

    /**
     * Retire définitivement les fonds de l'escrow (en attente) sans les reverser au client.
     * Utilisé lors de la validation finale de la prestation.
     *
     * @param float $montant
     * @return void
     */
    public function retirerDeEscrow(float $montant): void
    {
        if ($this->est_gele) {
            throw new \RuntimeException("Le portefeuille est gelé. Retrait d'Escrow impossible.");
        }

        if ($this->solde_en_attente < $montant) {
            throw new \RuntimeException("Le solde en attente est insuffisant pour retirer ce montant.");
        }

        $this->update([
            'solde_en_attente' => $this->solde_en_attente - $montant,
        ]);
    }

    /**
     * Rembourse le client depuis l'escrow vers son solde disponible
     * et enregistre la transaction de crédit (remboursement).
     *
     * @param float $montant
     * @param TypeTransaction $categorie
     * @param string $description
     * @param Model|null $reference
     * @return TransactionPortefeuille
     */
    public function rembourserDepuisEscrow(
        float $montant,
        TypeTransaction $categorie,
        string $description,
        ?Model $reference = null
    ): TransactionPortefeuille {
        if ($montant <= 0) {
            throw new \InvalidArgumentException("Le montant du remboursement doit être supérieur à zéro.");
        }

        if ($this->est_gele) {
            throw new \RuntimeException("Le portefeuille est gelé. Remboursement impossible.");
        }

        if ($this->solde_en_attente < $montant) {
            throw new \RuntimeException("Le solde en attente est insuffisant pour rembourser ce montant.");
        }

        $soldeAvant = $this->solde_disponible;
        $soldeApres = $soldeAvant + $montant;

        $this->update([
            'solde_en_attente' => $this->solde_en_attente - $montant,
            'solde_disponible' => $soldeApres,
        ]);

        return $this->enregistrerTransaction('credit', $categorie, $montant, $soldeAvant, $soldeApres, $description, $reference);
    }

    /**
     * Libère les fonds Escrow (déplace de en attente vers disponible pour le prestataire).
     *
     * @param float $montant
     * @return void
     */
    public function libererEscrow(float $montant): void
    {
        if ($this->solde_en_attente < $montant) {
            throw new \RuntimeException("Le solde en attente est insuffisant pour libérer ce montant.");
        }

        $this->update([
            'solde_en_attente' => $this->solde_en_attente - $montant,
            'solde_disponible' => $this->solde_disponible + $montant,
        ]);
    }

    /**
     * Annule l'escrow (déplace de en attente vers disponible pour remboursement client).
     *
     * @param float $montant
     * @return void
     */
    public function retournerEscrow(float $montant): void
    {
        if ($this->solde_en_attente < $montant) {
            throw new \RuntimeException("Le solde en attente est insuffisant pour retourner ce montant.");
        }

        $this->update([
            'solde_en_attente' => $this->solde_en_attente - $montant,
            'solde_disponible' => $this->solde_disponible + $montant,
        ]);
    }

    /**
     * Enregistre une transaction dans le ledger.
     */
    private function enregistrerTransaction(
        string $direction,
        TypeTransaction $categorie,
        float $montant,
        float $soldeAvant,
        float $soldeApres,
        string $description,
        ?Model $reference = null
    ): TransactionPortefeuille {
        return $this->transactions()->create([
            'id' => (string) Str::ulid(),
            'type' => $direction,
            'categorie' => $categorie->value,
            'montant' => $montant,
            'solde_avant' => $soldeAvant,
            'solde_apres' => $soldeApres,
            'referenceable_type' => $reference ? get_class($reference) : null,
            'referenceable_id' => $reference ? $reference->getKey() : null,
            'description' => $description,
            'created_at' => now(),
        ]);
    }
}
