<?php

/**
 * ============================================================
 * MIGRATION : Crée la table des catégories de services
 * ============================================================
 *
 * POURQUOI CETTE TABLE EXISTE :
 * Organise les services en une arborescence (catégories / sous-catégories).
 * Utilise une structure auto-référencée (parent_id) pour permettre
 * une hiérarchie à 2 niveaux sans créer deux tables séparées.
 *
 * EXEMPLE :
 * Catégorie : "Ménage & Nettoyage"
 *   └── Sous-catégorie : "Nettoyage de bureau"
 *   └── Sous-catégorie : "Nettoyage de vitres"
 * ============================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {

            $table->id(); // Auto-increment classique (pas ULID : identifiant interne)

            // ---- Hiérarchie ----
            // Si NULL : c'est une catégorie racine
            // Si renseigné : c'est une sous-catégorie
            $table->unsignedBigInteger('parent_id')->nullable()
                  ->comment('ID de la catégorie parente (null = catégorie racine)');

            // ---- Informations de la Catégorie ----
            $table->string('nom', 100)->comment('Nom de la catégorie en français');
            $table->string('slug', 120)->unique()
                  ->comment('Version URL-friendly du nom (ex: menage-nettoyage)');
            $table->text('description')->nullable()
                  ->comment('Description détaillée de la catégorie');

            // ---- Visuels ----
            $table->string('icone', 100)->nullable()
                  ->comment('Classe CSS de l\'icône (ex: fa-broom) ou URL d\'image');
            $table->string('image', 500)->nullable()
                  ->comment('URL de l\'image de couverture de la catégorie');

            // ---- Affichage ----
            $table->boolean('est_active')->default(true)
                  ->comment('Si false : la catégorie est cachée des résultats');
            $table->smallInteger('ordre_affichage')->default(0)
                  ->comment('Ordre de tri pour l\'affichage (0 = premier)');

            $table->timestamps();

            // ---- Clé Étrangère Auto-Référencée ----
            $table->foreign('parent_id')
                  ->references('id')
                  ->on('categories')
                  ->nullOnDelete(); // Si parent supprimé, les enfants deviennent racines

            $table->index('parent_id', 'idx_categories_parent');
            $table->index('est_active', 'idx_categories_actives');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
