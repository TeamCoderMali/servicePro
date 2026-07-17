<?php

/**
 * ============================================================
 * MIGRATION : Crée la table principale des utilisateurs
 * ============================================================
 *
 * POURQUOI CETTE TABLE EXISTE :
 * Table centrale du système. Elle stocke TOUS les utilisateurs
 * (clients, prestataires, admins) avec leurs informations
 * de base. La distinction de type est faite via la colonne
 * `type` (discriminant de type - pattern Table par Hiérarchie).
 *
 * POURQUOI UN SEUL TABLE POUR TOUS LES TYPES :
 * Simplifie les jointures et l'authentification. Les données
 * spécifiques aux prestataires sont dans `profils_prestataires`.
 *
 * POURQUOI DES ULID :
 * Les ULID (Universally Unique Lexicographically Sortable Identifiers)
 * sont :
 * - Plus sécurisés que les auto-increments (non devinables)
 * - Triables par date (contrairement aux UUID v4)
 * - Compatibles avec les systèmes distribués
 *
 * NOMMAGE : Les champs sont en français sauf les conventions
 * Laravel (created_at, updated_at, deleted_at, id, remember_token)
 * ============================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Lance la création de la table.
     * Nomme la méthode `up` par convention Laravel.
     */
    public function up(): void
    {
        // --------------------------------------------------------
        // On supprime d'abord la table users créée par défaut
        // par Laravel pour la recréer avec notre schéma métier.
        // --------------------------------------------------------
        Schema::dropIfExists('users');

        Schema::create('utilisateurs', function (Blueprint $table) {

            // ---- Identifiant ----
            // ULID comme clé primaire (26 caractères, triable par date)
            $table->ulid('id')->primary();

            // ---- Type d'utilisateur ----
            // Discriminant de type : détermine le rôle dans la plateforme
            $table->enum('type', ['client', 'prestataire', 'admin', 'super_admin'])
                  ->default('client')
                  ->comment('Type de compte : client, prestataire, admin ou super_admin');

            // ---- Identité ----
            $table->string('prenom', 100)->comment('Prénom de l\'utilisateur');
            $table->string('nom', 100)->comment('Nom de famille');

            // ---- Contact (Authentification) ----
            // Email UNIQUE : identifiant principal de connexion
            $table->string('email', 255)->unique()->comment('Adresse email, sert d\'identifiant');

            // Téléphone nullable (peut être ajouté après l'inscription)
            $table->string('telephone', 20)->unique()->nullable()
                  ->comment('Numéro de téléphone au format international +33...');

            // Mot de passe hashé avec bcrypt (Laravel par défaut)
            $table->string('mot_de_passe', 255)->comment('Hash bcrypt du mot de passe');

            // ---- Statut du Compte ----
            // Cycle de vie : en_attente → actif → suspendu/banni/supprime
            $table->enum('statut', ['en_attente', 'actif', 'suspendu', 'banni', 'supprime'])
                  ->default('en_attente')
                  ->comment('Statut du compte : en_attente avant vérification email');

            // ---- Vérification Email & Téléphone ----
            // NULL = non vérifié / Date = vérification effectuée
            $table->timestamp('email_verifie_le')->nullable()
                  ->comment('Date de vérification de l\'email (null = non vérifié)');
            $table->timestamp('telephone_verifie_le')->nullable()
                  ->comment('Date de vérification du téléphone via OTP SMS');

            // ---- Double Authentification (2FA) ----
            $table->boolean('deux_facteurs_actif')->default(false)
                  ->comment('Indique si la 2FA est activée pour ce compte');
            // Le secret TOTP est chiffré en BDD (AES-256-CBC via Laravel Encryption)
            $table->text('deux_facteurs_secret')->nullable()
                  ->comment('Secret TOTP chiffré pour Google Authenticator');
            $table->text('deux_facteurs_codes_recuperation')->nullable()
                  ->comment('Codes de récupération 2FA chiffrés (JSON)');

            // ---- Localisation ----
            $table->string('locale', 10)->default('fr')
                  ->comment('Langue préférée de l\'interface (fr, en...)');
            $table->string('fuseau_horaire', 50)->default('Europe/Paris')
                  ->comment('Fuseau horaire de l\'utilisateur');

            // ---- Parrainage ----
            // Code unique généré à la création du compte
            $table->string('code_parrainage', 20)->unique()
                  ->comment('Code de parrainage unique à partager');
            // Référence vers le parrain (si l'utilisateur a été parrainé)
            $table->ulid('parraine_par')->nullable()
                  ->comment('ID du parrain (utilisateur qui a parrainé ce compte)');

            // ---- Sécurité & Audit ----
            $table->timestamp('derniere_connexion_le')->nullable()
                  ->comment('Date et heure de la dernière connexion réussie');
            $table->string('derniere_connexion_ip', 45)->nullable()
                  ->comment('Adresse IP de la dernière connexion (IPv4 ou IPv6)');

            // ---- Token de mémorisation (Remember Me) ----
            // Colonne standard Laravel pour "Se souvenir de moi"
            $table->rememberToken();

            // ---- Horodatage standard Laravel ----
            $table->timestamps(); // created_at, updated_at

            // ---- Suppression douce (RGPD) ----
            // Au lieu de supprimer physiquement, on marque la date
            // Les données sont purgées après le délai RGPD (ex: 30 jours)
            $table->softDeletes(); // deleted_at

            // ---- Index pour les performances ----
            // Index sur le type pour filtrer rapidement par rôle
            $table->index('type', 'idx_utilisateurs_type');
            // Index sur le statut pour les requêtes admin (comptes actifs)
            $table->index('statut', 'idx_utilisateurs_statut');
            // Index sur le parrain pour les requêtes de parrainage
            $table->index('parraine_par', 'idx_utilisateurs_parrain');
        });

        // --------------------------------------------------------
        // Contrainte de clé étrangère pour le parrainage
        // (Ajoutée après car elle référence la même table)
        // --------------------------------------------------------
        Schema::table('utilisateurs', function (Blueprint $table) {
            $table->foreign('parraine_par')
                  ->references('id')
                  ->on('utilisateurs')
                  ->nullOnDelete(); // Si le parrain est supprimé, on met NULL
        });
    }

    /**
     * Annule la migration (rollback).
     */
    public function down(): void
    {
        // Supprime la contrainte avant la table pour éviter les erreurs FK
        Schema::table('utilisateurs', function (Blueprint $table) {
            $table->dropForeign(['parraine_par']);
        });
        Schema::dropIfExists('utilisateurs');
    }
};
