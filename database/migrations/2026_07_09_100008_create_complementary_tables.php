<?php

/**
 * ============================================================
 * MIGRATION : Tables Complémentaires
 * ============================================================
 *
 * CES TABLES COMPLÈTENT LE SYSTÈME :
 *
 * documents_kyc             → Documents d'identité des prestataires
 * disponibilites_prestataire → Planning hebdomadaire de disponibilité
 * creneaux_bloques          → Blocages exceptionnels du calendrier
 * parrainages               → Système de parrainage
 * reglages_plateforme       → Configuration dynamique en BDD
 * favoris                   → Liste de prestataires favoris des clients
 * coupon_utilisations       → Traçabilité des utilisations de coupons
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
        // TABLE 1 : DOCUMENTS KYC
        // ========================================================
        Schema::create('documents_kyc', function (Blueprint $table) {

            $table->ulid('id')->primary();

            $table->ulid('utilisateur_id')
                  ->comment('Prestataire propriétaire de ce document');
            $table->enum('type_document', [
                'carte_identite',
                'passeport',
                'kbis_siret',
                'assurance_professionnelle',
                'diplome',
                'autre'
            ])->comment('Nature du document KYC');

            $table->string('chemin_fichier', 500)
                  ->comment('Chemin de stockage sécurisé (non accessible publiquement)');
            $table->string('nom_fichier_original', 255)
                  ->comment('Nom original du fichier uploadé');

            $table->enum('statut', ['en_attente', 'approuve', 'rejete'])
                  ->default('en_attente')
                  ->comment('Statut de validation de ce document spécifique');
            $table->text('motif_rejet')->nullable()
                  ->comment('Raison du rejet (document flou, expiré, incorrect...)');
            $table->ulid('examine_par')->nullable()
                  ->comment('Administrateur qui a examiné ce document');
            $table->timestamp('examine_le')->nullable();

            $table->date('expire_le')->nullable()
                  ->comment('Date d\'expiration du document (pour alerte de renouvellement)');

            $table->timestamps();

            $table->foreign('utilisateur_id')->references('id')->on('utilisateurs')->cascadeOnDelete();
            $table->foreign('examine_par')->references('id')->on('utilisateurs')->nullOnDelete();

            $table->index(['utilisateur_id', 'statut'], 'idx_docs_kyc_user_statut');
        });

        // ========================================================
        // TABLE 2 : DISPONIBILITÉS HEBDOMADAIRES
        // ========================================================
        Schema::create('disponibilites_prestataire', function (Blueprint $table) {

            $table->id();

            $table->ulid('prestataire_id')
                  ->comment('Prestataire concerné');
            // 0=Lundi, 1=Mardi, ..., 6=Dimanche
            $table->tinyInteger('jour_semaine')->unsigned()
                  ->comment('Jour de la semaine : 0=Lundi, 1=Mardi, ..., 6=Dimanche');
            $table->time('heure_debut')
                  ->comment('Heure de début de disponibilité (ex: 08:00)');
            $table->time('heure_fin')
                  ->comment('Heure de fin de disponibilité (ex: 18:00)');
            $table->boolean('est_disponible')->default(true)
                  ->comment('Si false : pas disponible ce jour (jour de repos)');

            $table->foreign('prestataire_id')->references('id')->on('utilisateurs')->cascadeOnDelete();

            // Contrainte UNIQUE : une seule ligne par prestataire par jour
            $table->unique(['prestataire_id', 'jour_semaine'], 'idx_dispo_prestataire_jour');
        });

        // ========================================================
        // TABLE 3 : CRÉNEAUX BLOQUÉS (Congés, Absences)
        // ========================================================
        Schema::create('creneaux_bloques', function (Blueprint $table) {

            $table->id();

            $table->ulid('prestataire_id')
                  ->comment('Prestataire qui a bloqué ces créneaux');
            $table->datetime('bloque_du')
                  ->comment('Début de la période bloquée');
            $table->datetime('bloque_jusqu_au')
                  ->comment('Fin de la période bloquée');
            $table->string('motif', 200)->nullable()
                  ->comment('Raison du blocage (congés, formation, événement personnel...)');

            $table->timestamps();

            $table->foreign('prestataire_id')->references('id')->on('utilisateurs')->cascadeOnDelete();

            $table->index(['prestataire_id', 'bloque_du', 'bloque_jusqu_au'], 'idx_creneaux_bloques');
        });

        // ========================================================
        // TABLE 4 : PARRAINAGES
        // ========================================================
        Schema::create('parrainages', function (Blueprint $table) {

            $table->id();

            $table->ulid('parrain_id')
                  ->comment('Utilisateur qui a parrainé');
            $table->ulid('filleul_id')->unique()
                  ->comment('Utilisateur parrainé (unique : un filleul = un seul parrain)');

            $table->enum('statut', ['en_attente', 'recompense', 'expire'])
                  ->default('en_attente')
                  ->comment('En attente = filleul inscrit mais première rés. non faite');
            $table->decimal('montant_recompense', 10, 2)->nullable()
                  ->comment('Montant du bonus crédité au parrain');
            $table->timestamp('recompense_le')->nullable()
                  ->comment('Date à laquelle le bonus a été crédité');

            $table->timestamp('created_at');

            $table->foreign('parrain_id')->references('id')->on('utilisateurs');
            $table->foreign('filleul_id')->references('id')->on('utilisateurs');

            $table->index('parrain_id', 'idx_parrainages_parrain');
        });

        // ========================================================
        // TABLE 5 : RÉGLAGES DE LA PLATEFORME (Configuration BDD)
        // ========================================================
        Schema::create('reglages_plateforme', function (Blueprint $table) {

            $table->id();

            $table->string('cle', 200)->unique()
                  ->comment('Clé unique du réglage (ex: commission_taux_defaut)');
            $table->text('valeur')
                  ->comment('Valeur du réglage (toujours string, castée selon le type)');
            $table->enum('type_valeur', ['string', 'integer', 'decimal', 'boolean', 'json'])
                  ->default('string')
                  ->comment('Type pour le cast correct lors de la lecture');
            $table->text('description')->nullable()
                  ->comment('Explication de ce réglage pour les administrateurs');
            $table->boolean('est_modifiable_admin')->default(true)
                  ->comment('Si false : seul le super admin peut le modifier');

            $table->ulid('modifie_par')->nullable()
                  ->comment('Dernier administrateur à avoir modifié ce réglage');
            $table->timestamp('updated_at');

            $table->foreign('modifie_par')->references('id')->on('utilisateurs')->nullOnDelete();
        });

        // ========================================================
        // TABLE 6 : FAVORIS
        // ========================================================
        Schema::create('favoris', function (Blueprint $table) {

            $table->id();

            $table->ulid('client_id')
                  ->comment('Client qui a ajouté le prestataire en favori');
            $table->ulid('prestataire_id')
                  ->comment('Prestataire mis en favori');
            $table->timestamp('created_at');

            $table->foreign('client_id')->references('id')->on('utilisateurs')->cascadeOnDelete();
            $table->foreign('prestataire_id')->references('id')->on('utilisateurs')->cascadeOnDelete();

            // Un client ne peut favoriter qu'une fois le même prestataire
            $table->unique(['client_id', 'prestataire_id'], 'idx_favoris_unique');
        });

        // ========================================================
        // TABLE 7 : UTILISATIONS DE COUPONS (Traçabilité)
        // ========================================================
        Schema::create('coupon_utilisations', function (Blueprint $table) {

            $table->id();

            $table->unsignedBigInteger('coupon_id')
                  ->comment('Coupon utilisé');
            $table->ulid('utilisateur_id')
                  ->comment('Utilisateur qui a appliqué ce coupon');
            $table->ulid('reservation_id')
                  ->comment('Réservation sur laquelle le coupon a été appliqué');
            $table->decimal('montant_reduit', 10, 2)
                  ->comment('Montant effectivement déduit grâce à ce coupon');
            $table->timestamp('created_at');

            $table->foreign('coupon_id')->references('id')->on('coupons');
            $table->foreign('utilisateur_id')->references('id')->on('utilisateurs');
            $table->foreign('reservation_id')->references('id')->on('reservations');

            // Limite le coupon à `limite_par_utilisateur` usages
            $table->index(['coupon_id', 'utilisateur_id'], 'idx_coupon_user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupon_utilisations');
        Schema::dropIfExists('favoris');
        Schema::dropIfExists('reglages_plateforme');
        Schema::dropIfExists('parrainages');
        Schema::dropIfExists('creneaux_bloques');
        Schema::dropIfExists('disponibilites_prestataire');
        Schema::dropIfExists('documents_kyc');
    }
};
