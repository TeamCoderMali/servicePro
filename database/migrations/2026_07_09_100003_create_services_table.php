<?php

/**
 * ============================================================
 * MIGRATION : Crée la table des services proposés
 * ============================================================
 *
 * POURQUOI CETTE TABLE EXISTE :
 * Un prestataire peut proposer plusieurs services différents.
 * Chaque service a son propre type de tarification, sa durée,
 * sa catégorie et ses caractéristiques.
 *
 * TYPES DE TARIFICATION :
 * - fixe   : Prix unique (ex: "Nettoyage 3 pièces = 80€")
 * - horaire : Tarif à l'heure (ex: "Jardinage = 25€/h")
 * - devis  : Sur demande (ex: "Travaux de rénovation")
 * ============================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {

            $table->ulid('id')->primary();

            // ---- Appartenance ----
            $table->ulid('prestataire_id')
                  ->comment('Prestataire propriétaire de ce service');
            $table->unsignedBigInteger('categorie_id')
                  ->comment('Catégorie du service (ex: Ménage, Jardinage...)');

            // ---- Contenu du Service ----
            $table->string('titre', 200)->comment('Titre accrocheur du service');
            $table->text('description')->comment('Description détaillée de ce qui est inclus');

            // ---- Tarification ----
            $table->enum('type_tarification', ['fixe', 'horaire', 'devis'])
                  ->default('fixe')
                  ->comment('Mode de calcul du prix : fixe, horaire ou sur devis');
            $table->decimal('prix', 10, 2)->nullable()
                  ->comment('Prix de base en euros (null si type=devis)');
            $table->decimal('prix_minimum', 10, 2)->nullable()
                  ->comment('Prix minimum si type=devis (fourchette basse)');
            $table->decimal('prix_maximum', 10, 2)->nullable()
                  ->comment('Prix maximum si type=devis (fourchette haute)');

            // ---- Prestation ----
            $table->smallInteger('duree_estimee_minutes')->unsigned()->nullable()
                  ->comment('Durée estimée du service en minutes');
            $table->enum('type_intervention', ['domicile', 'distance', 'les_deux'])
                  ->default('les_deux')
                  ->comment('Le service se fait à domicile, à distance, ou les deux');

            // ---- Visibilité ----
            $table->boolean('est_actif')->default(true)
                  ->comment('Si false : le service est en pause et non visible');

            // ---- Statistiques (Dénormalisées pour performance) ----
            $table->integer('nombre_reservations')->unsigned()->default(0)
                  ->comment('Nombre total de réservations pour ce service');

            $table->timestamps();
            $table->softDeletes();

            // ---- Clés Étrangères ----
            $table->foreign('prestataire_id')
                  ->references('id')
                  ->on('utilisateurs')
                  ->cascadeOnDelete();

            $table->foreign('categorie_id')
                  ->references('id')
                  ->on('categories')
                  ->restrictOnDelete(); // Empêche de supprimer une catégorie avec des services actifs

            $table->index('prestataire_id', 'idx_services_prestataire');
            $table->index('categorie_id', 'idx_services_categorie');
            $table->index(['est_actif', 'type_intervention'], 'idx_services_filtre');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
