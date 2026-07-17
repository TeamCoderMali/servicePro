<?php

/**
 * ============================================================
 * MIGRATION : Paiements, Portefeuilles et Transactions
 * ============================================================
 *
 * CES TROIS TABLES FORMENT LE MOTEUR FINANCIER :
 *
 * paiements            → Enregistre chaque paiement Stripe
 * portefeuilles        → Solde de chaque utilisateur
 * transactions_wallet  → Historique de chaque mouvement de fonds
 *                        (Ledger immutable = jamais modifié, jamais supprimé)
 *
 * POURQUOI UN LEDGER IMMUTABLE :
 * Chaque mouvement financier crée une nouvelle ligne.
 * On NE modifie JAMAIS une transaction existante.
 * Cela garantit une traçabilité complète et permet l'audit.
 * ============================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ========================================================
        // TABLE 1 : PAIEMENTS (Transactions Stripe)
        // ========================================================
        Schema::create('paiements', function (Blueprint $table) {

            $table->ulid('id')->primary();

            $table->ulid('reservation_id')
                  ->comment('Réservation concernée par ce paiement');
            $table->ulid('payeur_id')
                  ->comment('Utilisateur qui a effectué le paiement (client)');

            // ---- Passerelle de Paiement ----
            $table->enum('passerelle', ['stripe', 'portefeuille'])
                  ->default('stripe')
                  ->comment('Passerelle utilisée pour ce paiement');
            $table->string('passerelle_paiement_id', 255)->nullable()
                  ->comment('ID de la transaction côté Stripe (ex: pi_3OXx...)');;
            $table->string('passerelle_statut_brut', 50)->nullable()
                  ->comment('Statut brut renvoyé par Stripe (requires_payment_method, succeeded...)');
            $table->string('passerelle_intent_id', 255)->nullable()
                  ->comment('ID du PaymentIntent Stripe pour les confirmations 3DS');

            // ---- Montant ----
            $table->decimal('montant', 10, 2)
                  ->comment('Montant payé en euros');
            $table->string('devise', 3)->default('EUR')
                  ->comment('Code devise ISO 4217 (EUR)');

            // ---- Statut ----
            $table->enum('statut', [
                'en_attente',
                'en_traitement',
                'reussi',
                'echoue',
                'rembourse',
                'partiellement_rembourse',
                'conteste',
            ])->default('en_attente')
              ->comment('Statut du paiement synchronisé depuis les webhooks Stripe');

            // ---- Dates ----
            $table->timestamp('paye_le')->nullable()
                  ->comment('Timestamp exact du paiement confirmé');
            $table->timestamp('rembourse_le')->nullable()
                  ->comment('Timestamp du remboursement');
            $table->decimal('montant_rembourse', 10, 2)->default(0.00)
                  ->comment('Montant remboursé (peut être partiel)');

            // ---- Données Brutes (Audit) ----
            $table->json('metadonnees')->nullable()
                  ->comment('Réponse brute de Stripe stockée pour l\'audit et le débogage');

            $table->timestamps();

            $table->foreign('reservation_id')->references('id')->on('reservations');
            $table->foreign('payeur_id')->references('id')->on('utilisateurs');

            $table->index('statut', 'idx_paiements_statut');
            $table->index('reservation_id', 'idx_paiements_reservation');
        });

        // ========================================================
        // TABLE 2 : PORTEFEUILLES (Soldes Utilisateurs)
        // ========================================================
        Schema::create('portefeuilles', function (Blueprint $table) {

            $table->ulid('id')->primary();

            // Un portefeuille par utilisateur
            $table->ulid('utilisateur_id')->unique()
                  ->comment('Propriétaire du portefeuille (un portefeuille par utilisateur)');

            // ---- Soldes ----
            $table->decimal('solde_disponible', 12, 2)->default(0.00)
                  ->comment('Fonds immédiatement disponibles pour paiement ou retrait');
            $table->decimal('solde_en_attente', 12, 2)->default(0.00)
                  ->comment('Fonds bloqués en escrow (en cours de réservation)');

            // ---- Statistiques Cumulées (Dénormalisées) ----
            $table->decimal('total_gagne', 12, 2)->default(0.00)
                  ->comment('Total cumulé gagné par le prestataire depuis le début');
            $table->decimal('total_depense', 12, 2)->default(0.00)
                  ->comment('Total cumulé dépensé par le client depuis le début');
            $table->decimal('total_commission_paye', 12, 2)->default(0.00)
                  ->comment('Total des commissions payées à la plateforme');

            $table->string('devise', 3)->default('EUR');

            // ---- Sécurité ----
            $table->boolean('est_gele')->default(false)
                  ->comment('Si true : aucune transaction possible (compte bloqué par admin)');

            $table->timestamps();

            $table->foreign('utilisateur_id')->references('id')->on('utilisateurs')->cascadeOnDelete();
        });

        // ========================================================
        // TABLE 3 : TRANSACTIONS DU PORTEFEUILLE (Ledger Immutable)
        // ========================================================
        Schema::create('transactions_portefeuille', function (Blueprint $table) {

            $table->ulid('id')->primary();

            $table->ulid('portefeuille_id')
                  ->comment('Portefeuille concerné par cette transaction');

            // ---- Type de Transaction ----
            $table->enum('type', ['credit', 'debit'])
                  ->comment('Direction du mouvement : credit (argent reçu) ou debit (argent sorti)');
            $table->enum('categorie', [
                'paiement_reservation',
                'liberation_escrow',
                'remboursement',
                'commission',
                'retrait',
                'recharge_portefeuille',
                'bonus_parrainage',
                'reduction_coupon',
                'ajustement_admin',
            ])->comment('Nature comptable de la transaction');

            // ---- Montants ----
            $table->decimal('montant', 12, 2)
                  ->comment('Montant de cette transaction (toujours positif)');
            $table->decimal('solde_avant', 12, 2)
                  ->comment('Solde du portefeuille AVANT cette transaction (audit)');
            $table->decimal('solde_apres', 12, 2)
                  ->comment('Solde du portefeuille APRÈS cette transaction (audit)');

            // ---- Référence Polymorphique ----
            // Permet de lier à n'importe quelle entité (Reservation, Retrait...)
            $table->string('referenceable_type', 100)->nullable()
                  ->comment('Classe de l\'entité liée (ex: App\\Domain\\Reservation\\Models\\Reservation)');
            $table->ulid('referenceable_id')->nullable()
                  ->comment('ID de l\'entité liée');

            // ---- Description ----
            $table->string('description', 500)
                  ->comment('Description lisible par l\'utilisateur');
            $table->json('metadonnees')->nullable()
                  ->comment('Données supplémentaires (détails de la transaction)');

            // IMPORTANT : Pas de updated_at (ledger immutable)
            $table->timestamp('created_at');

            $table->foreign('portefeuille_id')->references('id')->on('portefeuilles');

            $table->index('portefeuille_id', 'idx_transactions_portefeuille');
            $table->index(['referenceable_type', 'referenceable_id'], 'idx_transactions_ref');
            $table->index('categorie', 'idx_transactions_categorie');
        });

        // ========================================================
        // TABLE 4 : RETRAITS (Demandes de virement prestataire)
        // ========================================================
        Schema::create('retraits', function (Blueprint $table) {

            $table->ulid('id')->primary();

            $table->ulid('prestataire_id')
                  ->comment('Prestataire qui demande le retrait');
            $table->decimal('montant', 10, 2)
                  ->comment('Montant demandé en retrait');
            $table->decimal('frais', 10, 2)->default(0.00)
                  ->comment('Frais de retrait prélevés par la plateforme');
            $table->decimal('montant_net', 10, 2)
                  ->comment('Montant réellement reçu par le prestataire (montant - frais)');

            $table->enum('methode', ['virement_bancaire', 'paypal'])
                  ->comment('Méthode de retrait choisie');
            $table->json('coordonnees_bancaires')
                  ->comment('IBAN ou email PayPal chiffré (ne jamais stocker en clair)');

            $table->enum('statut', ['en_attente', 'en_traitement', 'effectue', 'echoue', 'annule'])
                  ->default('en_attente')
                  ->comment('Statut du retrait');
            $table->ulid('traite_par')->nullable()
                  ->comment('Administrateur qui a traité ce retrait');
            $table->timestamp('traite_le')->nullable()
                  ->comment('Date de traitement');
            $table->text('notes_admin')->nullable()
                  ->comment('Notes internes de l\'administrateur');

            $table->timestamps();

            $table->foreign('prestataire_id')->references('id')->on('utilisateurs');
            $table->foreign('traite_par')->references('id')->on('utilisateurs')->nullOnDelete();

            $table->index('statut', 'idx_retraits_statut');
            $table->index('prestataire_id', 'idx_retraits_prestataire');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('retraits');
        Schema::dropIfExists('transactions_portefeuille');
        Schema::dropIfExists('portefeuilles');
        Schema::dropIfExists('paiements');
    }
};
