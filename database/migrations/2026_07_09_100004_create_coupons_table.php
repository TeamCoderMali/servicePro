<?php

/**
 * ============================================================
 * MIGRATION : Crée la table des coupons de réduction
 * ============================================================
 *
 * POURQUOI AVANT LES RÉSERVATIONS :
 * La table réservations référence la table coupons.
 * On la crée donc d'abord pour respecter l'ordre des FK.
 * ============================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {

            $table->id();

            // ---- Code du Coupon ----
            $table->string('code', 50)->unique()
                  ->comment('Code à saisir par le client (ex: BIENVENUE10)');

            // ---- Type et Valeur de la Réduction ----
            $table->enum('type', ['pourcentage', 'montant_fixe'])
                  ->comment('Réduction en % ou en montant fixe (€)');
            $table->decimal('valeur', 10, 2)
                  ->comment('Valeur : 10 si 10% de réduction, ou 5 si -5€');

            // ---- Conditions d'Application ----
            $table->decimal('montant_minimum_commande', 10, 2)->nullable()
                  ->comment('Montant minimum de réservation pour utiliser ce coupon');
            $table->decimal('reduction_maximale', 10, 2)->nullable()
                  ->comment('Plafond de réduction en € (pour les coupons en %)');

            // ---- Limites d'Utilisation ----
            $table->unsignedInteger('limite_utilisation')->nullable()
                  ->comment('Nombre maximum d\'utilisations du coupon (null = illimité)');
            $table->tinyInteger('limite_par_utilisateur')->unsigned()->default(1)
                  ->comment('Nombre de fois qu\'un même utilisateur peut l\'utiliser');
            $table->unsignedInteger('fois_utilise')->default(0)
                  ->comment('Compteur d\'utilisations actuelles (incrémenté à chaque usage)');

            // ---- Validité Temporelle ----
            $table->datetime('valide_du')
                  ->comment('Date et heure de début de validité du coupon');
            $table->datetime('valide_jusqu_au')->nullable()
                  ->comment('Date et heure d\'expiration (null = pas d\'expiration)');

            // ---- Restrictions ----
            $table->boolean('est_actif')->default(true)
                  ->comment('Si false : le coupon est désactivé manuellement');
            // Limite à une catégorie spécifique (null = toutes les catégories)
            $table->unsignedBigInteger('categorie_id')->nullable()
                  ->comment('Catégorie de service concernée (null = toutes)');
            // Limite à un prestataire spécifique (null = tous)
            $table->ulid('prestataire_id')->nullable()
                  ->comment('Prestataire concerné (null = tous les prestataires)');

            // ---- Traçabilité ----
            $table->ulid('cree_par')->nullable()
                  ->comment('ID de l\'administrateur qui a créé ce coupon');

            $table->timestamps();

            $table->foreign('categorie_id')->references('id')->on('categories')->nullOnDelete();
            $table->foreign('prestataire_id')->references('id')->on('utilisateurs')->nullOnDelete();
            $table->foreign('cree_par')->references('id')->on('utilisateurs')->nullOnDelete();

            $table->index('est_actif', 'idx_coupons_actifs');
            $table->index(['valide_du', 'valide_jusqu_au'], 'idx_coupons_validite');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
