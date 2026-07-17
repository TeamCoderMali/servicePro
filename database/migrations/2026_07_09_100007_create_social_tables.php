<?php

/**
 * ============================================================
 * MIGRATION : Messagerie, Avis, Litiges, Signalements
 * ============================================================
 *
 * CES TABLES GÈRENT LA COUCHE SOCIALE & QUALITÉ :
 *
 * conversations        → Canal de communication entre client et prestataire
 * messages             → Messages individuels dans une conversation
 * avis                 → Évaluations des prestataires par les clients
 * litiges              → Conflits formels nécessitant médiation admin
 * preuves_litiges      → Fichiers de preuve uploadés dans un litige
 * signalements         → Rapports d'abus ou comportements inappropriés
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
        // TABLE 1 : CONVERSATIONS
        // ========================================================
        Schema::create('conversations', function (Blueprint $table) {

            $table->ulid('id')->primary();

            // Liée optionnellement à une réservation
            // (peut exister avant la réservation pour poser des questions)
            $table->ulid('reservation_id')->nullable()
                  ->comment('Réservation liée à cette conversation (null = avant réservation)');
            $table->ulid('client_id')
                  ->comment('Client participant à la conversation');
            $table->ulid('prestataire_id')
                  ->comment('Prestataire participant à la conversation');

            // Timestamp du dernier message pour le tri des conversations
            $table->timestamp('dernier_message_le')->nullable()
                  ->comment('Date du dernier message envoyé (pour tri des boîtes de réception)');

            $table->timestamps();

            $table->foreign('reservation_id')->references('id')->on('reservations')->nullOnDelete();
            $table->foreign('client_id')->references('id')->on('utilisateurs');
            $table->foreign('prestataire_id')->references('id')->on('utilisateurs');

            // Index unique : une seule conversation par paire client-prestataire
            $table->unique(['client_id', 'prestataire_id'], 'idx_conversations_paire_unique');
        });

        // ========================================================
        // TABLE 2 : MESSAGES
        // ========================================================
        Schema::create('messages', function (Blueprint $table) {

            $table->ulid('id')->primary();

            $table->ulid('conversation_id')
                  ->comment('Conversation dans laquelle ce message a été envoyé');
            $table->ulid('expediteur_id')
                  ->comment('Utilisateur qui a envoyé ce message');

            // ---- Contenu ----
            $table->text('contenu')->nullable()
                  ->comment('Texte du message (null si message uniquement avec pièce jointe)');
            $table->string('chemin_piece_jointe', 500)->nullable()
                  ->comment('Chemin vers la pièce jointe dans le storage');
            $table->string('type_piece_jointe', 50)->nullable()
                  ->comment('Type MIME de la pièce jointe (image/jpeg, application/pdf...)');

            // ---- Lecture ----
            $table->boolean('est_lu')->default(false)
                  ->comment('Si true : le destinataire a lu ce message');
            $table->timestamp('lu_le')->nullable()
                  ->comment('Timestamp de la lecture');

            $table->timestamp('created_at');
            $table->softDeletes(); // Permet la suppression "pour moi" sans perdre l'historique

            $table->foreign('conversation_id')->references('id')->on('conversations')->cascadeOnDelete();
            $table->foreign('expediteur_id')->references('id')->on('utilisateurs');

            $table->index('conversation_id', 'idx_messages_conversation');
            $table->index(['conversation_id', 'est_lu'], 'idx_messages_non_lus');
        });

        // ========================================================
        // TABLE 3 : AVIS
        // ========================================================
        Schema::create('avis', function (Blueprint $table) {

            $table->ulid('id')->primary();

            // UNIQUE sur reservation_id : un seul avis par réservation
            $table->ulid('reservation_id')->unique()
                  ->comment('Réservation évaluée (contrainte UNIQUE : 1 avis par réservation)');
            $table->ulid('client_id')
                  ->comment('Client qui a laissé l\'avis');
            $table->ulid('prestataire_id')
                  ->comment('Prestataire évalué');

            // ---- Évaluation ----
            $table->tinyInteger('note')->unsigned()
                  ->comment('Note de 1 à 5 étoiles');
            $table->text('commentaire')->nullable()
                  ->comment('Commentaire textuel laissé par le client');

            // ---- Réponse du Prestataire ----
            $table->text('reponse_prestataire')->nullable()
                  ->comment('Réponse publique du prestataire à cet avis');
            $table->timestamp('repondu_le')->nullable()
                  ->comment('Date de la réponse du prestataire');

            // ---- Modération Admin ----
            $table->boolean('est_visible')->default(true)
                  ->comment('Si false : avis masqué par la modération admin');
            $table->timestamp('signale_le')->nullable()
                  ->comment('Date de signalement de cet avis comme inapproprié');
            $table->text('motif_signalement')->nullable()
                  ->comment('Raison du signalement');
            $table->ulid('modere_par')->nullable()
                  ->comment('Administrateur qui a modéré cet avis');

            $table->timestamps();

            $table->foreign('reservation_id')->references('id')->on('reservations');
            $table->foreign('client_id')->references('id')->on('utilisateurs');
            $table->foreign('prestataire_id')->references('id')->on('utilisateurs');
            $table->foreign('modere_par')->references('id')->on('utilisateurs')->nullOnDelete();

            $table->index('prestataire_id', 'idx_avis_prestataire');
            $table->index('est_visible', 'idx_avis_visibles');
            $table->index('note', 'idx_avis_note');
        });

        // ========================================================
        // TABLE 4 : LITIGES
        // ========================================================
        Schema::create('litiges', function (Blueprint $table) {

            $table->ulid('id')->primary();

            $table->ulid('reservation_id')
                  ->comment('Réservation pour laquelle le litige est ouvert');
            $table->ulid('ouvert_par')
                  ->comment('Utilisateur qui a ouvert le litige (client ou prestataire)');

            $table->enum('statut', ['ouvert', 'en_cours_examen', 'resolu', 'clos'])
                  ->default('ouvert')
                  ->comment('Statut du litige dans le workflow de médiation');

            $table->enum('motif', [
                'service_non_rendu',
                'mauvaise_qualite',
                'service_incorrect',
                'probleme_comportement',
                'autre'
            ])->comment('Catégorie du problème signalé');

            $table->text('description')
                  ->comment('Description détaillée du problème par l\'auteur du litige');

            // ---- Résolution ----
            $table->text('resolution')->nullable()
                  ->comment('Décision de l\'administrateur avec explication');
            $table->enum('type_resolution', [
                'rembourser_client',
                'payer_prestataire',
                'partager',
                'aucune_action'
            ])->nullable()
              ->comment('Action financière décidée lors de la résolution');
            $table->decimal('montant_resolution', 10, 2)->nullable()
                  ->comment('Montant spécifique si résolution "partager"');
            $table->ulid('resolu_par')->nullable()
                  ->comment('ID de l\'administrateur qui a résolu le litige');
            $table->timestamp('resolu_le')->nullable()
                  ->comment('Date et heure de la résolution');

            $table->timestamps();

            $table->foreign('reservation_id')->references('id')->on('reservations');
            $table->foreign('ouvert_par')->references('id')->on('utilisateurs');
            $table->foreign('resolu_par')->references('id')->on('utilisateurs')->nullOnDelete();

            $table->index('statut', 'idx_litiges_statut');
        });

        // ========================================================
        // TABLE 5 : PREUVES DE LITIGES
        // ========================================================
        Schema::create('preuves_litiges', function (Blueprint $table) {

            $table->id();

            $table->ulid('litige_id')
                  ->comment('Litige auquel cette preuve est rattachée');
            $table->ulid('uploade_par')
                  ->comment('Utilisateur qui a uploadé cette preuve');

            $table->string('chemin_fichier', 500)
                  ->comment('Chemin du fichier dans le storage sécurisé');
            $table->enum('type_fichier', ['image', 'document', 'video'])
                  ->comment('Nature de la preuve');
            $table->text('description')->nullable()
                  ->comment('Explication de ce que montre cette preuve');

            $table->timestamp('created_at');

            $table->foreign('litige_id')->references('id')->on('litiges')->cascadeOnDelete();
            $table->foreign('uploade_par')->references('id')->on('utilisateurs');
        });

        // ========================================================
        // TABLE 6 : SIGNALEMENTS (Reports)
        // ========================================================
        Schema::create('signalements', function (Blueprint $table) {

            $table->id();

            $table->ulid('signale_par')
                  ->comment('Utilisateur qui a effectué le signalement');

            // Polymorphisme : peut signaler un User, un Avis, un Service...
            $table->string('signalable_type', 100)
                  ->comment('Type de l\'entité signalée (User, Avis, Service...)');
            $table->string('signalable_id', 36)
                  ->comment('ID de l\'entité signalée');

            $table->enum('motif', ['spam', 'fraude', 'inapproprie', 'faux_profil', 'autre'])
                  ->comment('Catégorie du signalement');
            $table->text('description')->nullable()
                  ->comment('Détails supplémentaires fournis par le signalant');

            $table->enum('statut', ['en_attente', 'examine', 'action_prise', 'rejete'])
                  ->default('en_attente')
                  ->comment('Statut du traitement du signalement par l\'admin');
            $table->ulid('examine_par')->nullable()
                  ->comment('Administrateur qui a examiné ce signalement');
            $table->timestamp('examine_le')->nullable();

            $table->timestamp('created_at');

            $table->foreign('signale_par')->references('id')->on('utilisateurs');
            $table->foreign('examine_par')->references('id')->on('utilisateurs')->nullOnDelete();

            $table->index(['signalable_type', 'signalable_id'], 'idx_signalements_cible');
            $table->index('statut', 'idx_signalements_statut');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('signalements');
        Schema::dropIfExists('preuves_litiges');
        Schema::dropIfExists('litiges');
        Schema::dropIfExists('avis');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversations');
    }
};
