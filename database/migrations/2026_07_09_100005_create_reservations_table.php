<?php

/**
 * ============================================================
 * MIGRATION : Crée la table centrale des réservations
 * ============================================================
 *
 * POURQUOI C'EST LA TABLE LA PLUS IMPORTANTE :
 * Une réservation est l'entité centrale de la plateforme.
 * Elle lie un client, un prestataire, un service et un paiement.
 * Toute la logique métier (escrow, commissions, litiges...) tourne
 * autour de cette table.
 *
 * STRUCTURE FINANCIÈRE D'UNE RÉSERVATION :
 * montant_base - montant_reduction = montant_total
 * montant_total × taux_commission = montant_commission
 * montant_total - montant_commission = gains_prestataire
 * ============================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {

            $table->ulid('id')->primary();

            // ---- Référence Lisible ----
            // Générée sous la forme "RES-2024-XXXXX" pour affichage client
            $table->string('reference', 20)->unique()
                  ->comment('Référence lisible de la réservation (ex: RES-2024-12345)');

            // ---- Acteurs ----
            $table->ulid('client_id')
                  ->comment('Client qui a effectué la réservation');
            $table->ulid('prestataire_id')
                  ->comment('Prestataire qui exécutera le service');
            $table->ulid('service_id')
                  ->comment('Service réservé');

            // ---- Statut et Cycle de Vie ----
            $table->enum('statut', [
                'en_attente',   // Créée, en attente d'acceptation prestataire
                'confirme',     // Acceptée par le prestataire
                'en_cours',     // Service en cours d'exécution
                'termine',      // Prestataire a marqué terminé
                'valide',       // Client a validé → fonds libérés
                'annule',       // Annulée (par client ou prestataire)
                'en_litige',    // Litige ouvert
                'refuse',       // Refusée par le prestataire
            ])->default('en_attente')
              ->comment('Statut actuel de la réservation');

            // ---- Planification ----
            $table->datetime('planifie_le')
                  ->comment('Date et heure planifiée pour le début du service');
            $table->datetime('debut_effectif_le')->nullable()
                  ->comment('Date/heure réelle de début (quand prestataire démarre)');
            $table->datetime('fin_effective_le')->nullable()
                  ->comment('Date/heure réelle de fin (quand prestataire marque terminé)');
            $table->smallInteger('duree_estimee_minutes')->unsigned()->nullable()
                  ->comment('Durée estimée en minutes (copiée depuis le service)');

            // ---- Type d'Intervention ----
            $table->enum('type_intervention', ['domicile', 'distance'])
                  ->comment('Mode d\'intervention choisi : à domicile ou à distance');

            // ---- Localisation (si à domicile) ----
            $table->string('adresse_intervention', 500)->nullable()
                  ->comment('Adresse complète où se rendra le prestataire');
            $table->decimal('latitude_intervention', 10, 8)->nullable()
                  ->comment('Latitude GPS du lieu d\'intervention');
            $table->decimal('longitude_intervention', 11, 8)->nullable()
                  ->comment('Longitude GPS du lieu d\'intervention');

            // ---- Notes ----
            $table->text('notes_client')->nullable()
                  ->comment('Instructions ou précisions du client au prestataire');
            $table->text('notes_prestataire')->nullable()
                  ->comment('Notes internes du prestataire (non visibles par le client)');

            // ---- Structure Financière ----
            // Ces valeurs sont "figées" au moment de la réservation
            // pour conserver l'historique même si les tarifs changent
            $table->decimal('montant_base', 10, 2)
                  ->comment('Prix du service avant réduction');
            $table->decimal('montant_reduction', 10, 2)->default(0.00)
                  ->comment('Montant de la réduction appliquée (coupon ou promotion)');
            $table->decimal('montant_total', 10, 2)
                  ->comment('Montant total payé par le client (base - réduction)');

            // Taux de commission figé au moment de la réservation
            $table->decimal('taux_commission', 5, 2)
                  ->comment('Taux de commission prélevé (figé pour cet historique)');
            $table->decimal('montant_commission', 10, 2)
                  ->comment('Montant de la commission prélevée par la plateforme');
            $table->decimal('gains_prestataire', 10, 2)
                  ->comment('Ce que le prestataire recevra (total - commission)');

            // ---- Coupon Appliqué ----
            $table->unsignedBigInteger('coupon_id')->nullable()
                  ->comment('Coupon appliqué lors de la réservation (null si aucun)');

            // ---- Annulation ----
            $table->timestamp('annule_le')->nullable()
                  ->comment('Date et heure de l\'annulation');
            $table->text('motif_annulation')->nullable()
                  ->comment('Raison de l\'annulation fournie par l\'auteur');
            $table->ulid('annule_par')->nullable()
                  ->comment('ID de l\'utilisateur qui a annulé (client ou prestataire)');

            // ---- Validation ----
            $table->timestamp('valide_le')->nullable()
                  ->comment('Date de validation par le client (libère les fonds)');
            $table->boolean('validation_automatique')->default(false)
                  ->comment('Si true : la validation a été faite automatiquement (timer)');

            $table->timestamps();
            $table->softDeletes();

            // ---- Clés Étrangères ----
            $table->foreign('client_id')->references('id')->on('utilisateurs');
            $table->foreign('prestataire_id')->references('id')->on('utilisateurs');
            $table->foreign('service_id')->references('id')->on('services');
            $table->foreign('coupon_id')->references('id')->on('coupons')->nullOnDelete();
            $table->foreign('annule_par')->references('id')->on('utilisateurs')->nullOnDelete();

            // ---- Index pour les Requêtes Fréquentes ----
            $table->index('client_id', 'idx_reservations_client');
            $table->index('prestataire_id', 'idx_reservations_prestataire');
            $table->index('statut', 'idx_reservations_statut');
            $table->index('planifie_le', 'idx_reservations_date');
            // Index composite pour le dashboard prestataire (statut actif + date)
            $table->index(['prestataire_id', 'statut', 'planifie_le'], 'idx_reservations_dashboard_presta');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
