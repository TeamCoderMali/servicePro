<?php

/**
 * ============================================================
 * MIGRATION : Crée la table des profils prestataires
 * ============================================================
 *
 * POURQUOI CETTE TABLE SÉPARÉE :
 * Les informations professionnelles sont nombreuses et ne
 * concernent QUE les prestataires. Les mettre dans `utilisateurs`
 * alourdirait inutilement la table pour les clients et admins.
 * → Pattern "Table de spécialisation" (DDD)
 *
 * RELATION : 1 utilisateur prestataire = 1 profil prestataire
 * (OneToOne)
 * ============================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profils_prestataires', function (Blueprint $table) {

            $table->ulid('id')->primary();

            // ---- Lien vers l'utilisateur prestataire ----
            // UNIQUE car chaque prestataire n'a qu'un seul profil
            $table->ulid('utilisateur_id')->unique()
                  ->comment('Référence vers l\'utilisateur prestataire');

            // ---- Présentation Professionnelle ----
            $table->text('biographie')->nullable()
                  ->comment('Présentation professionnelle rédigée par le prestataire');
            $table->tinyInteger('annees_experience')->unsigned()->nullable()
                  ->comment('Nombre d\'années d\'expérience dans le domaine');
            $table->json('langues_parlees')->nullable()
                  ->comment('Tableau JSON des codes de langues parlées [fr, en, es...]');

            // ---- Localisation & Zone d\'intervention ----
            $table->string('adresse', 500)->nullable()
                  ->comment('Adresse complète du prestataire');
            $table->string('ville', 100)->nullable()
                  ->comment('Ville principale d\'intervention');
            $table->string('code_postal', 10)->nullable()
                  ->comment('Code postal');
            $table->string('pays', 2)->default('FR')
                  ->comment('Code pays ISO 3166-1 alpha-2 (FR, BE, CH...)');
            // Coordonnées GPS pour la recherche géographique
            $table->decimal('latitude', 10, 8)->nullable()
                  ->comment('Latitude GPS pour la recherche par distance');
            $table->decimal('longitude', 11, 8)->nullable()
                  ->comment('Longitude GPS pour la recherche par distance');
            $table->smallInteger('rayon_intervention_km')->unsigned()->default(20)
                  ->comment('Rayon maximal d\'intervention en km autour de l\'adresse');

            // ---- Abonnement (Modèle Freemium) ----
            $table->enum('abonnement', ['gratuit', 'premium'])->default('gratuit')
                  ->comment('Plan d\'abonnement : gratuit (commission élevée) ou premium');
            $table->timestamp('abonnement_expire_le')->nullable()
                  ->comment('Date d\'expiration de l\'abonnement premium');

            // ---- KYC (Know Your Customer) ----
            // Statut de la vérification d\'identité
            $table->enum('statut_kyc', ['non_soumis', 'en_attente', 'approuve', 'rejete', 'expire'])
                  ->default('non_soumis')
                  ->comment('Statut de la vérification d\'identité (KYC)');
            $table->timestamp('kyc_verifie_le')->nullable()
                  ->comment('Date de validation KYC par l\'administrateur');
            $table->ulid('kyc_verifie_par')->nullable()
                  ->comment('ID de l\'administrateur qui a validé le KYC');

            // ---- Réputation Calculée ----
            // Ces champs sont dénormalisés pour éviter des calculs coûteux
            // Ils sont mis à jour par un Observer sur la table `avis`
            $table->decimal('note_moyenne', 3, 2)->default(0.00)
                  ->comment('Note moyenne calculée sur tous les avis (dénormalisée)');
            $table->integer('nombre_avis')->unsigned()->default(0)
                  ->comment('Nombre total d\'avis reçus (dénormalisé)');
            $table->integer('nombre_reservations_terminees')->unsigned()->default(0)
                  ->comment('Total des services réalisés (dénormalisé)');
            $table->smallInteger('temps_reponse_minutes')->unsigned()->nullable()
                  ->comment('Temps de réponse moyen en minutes (dénormalisé)');
            $table->decimal('taux_acceptation', 5, 2)->default(0.00)
                  ->comment('Pourcentage de demandes acceptées vs refusées');

            // ---- Mise en Avant ----
            $table->boolean('est_mis_en_avant')->default(false)
                  ->comment('Si true : apparaît en haut des résultats de recherche');
            $table->timestamp('mis_en_avant_jusqu_au')->nullable()
                  ->comment('Date d\'expiration de la mise en avant (si temporaire)');

            // ---- Disponibilité Générale ----
            $table->enum('statut_disponibilite', ['disponible', 'occupe', 'en_vacances', 'inactif'])
                  ->default('disponible')
                  ->comment('Disponibilité générale affichée sur le profil');

            // ---- Commission Personnalisée ----
            // Si NULL : on utilise le taux de commission global de la plateforme
            $table->decimal('taux_commission_personnalise', 5, 2)->nullable()
                  ->comment('Taux de commission spécifique (si différent du taux global)');

            $table->timestamps();

            // ---- Clé Étrangère ----
            $table->foreign('utilisateur_id')
                  ->references('id')
                  ->on('utilisateurs')
                  ->cascadeOnDelete(); // Si l'utilisateur est supprimé, le profil aussi

            $table->foreign('kyc_verifie_par')
                  ->references('id')
                  ->on('utilisateurs')
                  ->nullOnDelete();

            // ---- Index Géographique ----
            // Index composite pour les recherches géographiques efficaces
            $table->index(['latitude', 'longitude'], 'idx_profils_gps');
            $table->index('statut_kyc', 'idx_profils_kyc');
            $table->index('statut_disponibilite', 'idx_profils_dispo');
            $table->index('note_moyenne', 'idx_profils_note');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profils_prestataires');
    }
};
