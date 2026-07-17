<?php

/**
 * ============================================================
 * SEEDER : Initialise les comptes d'utilisateurs et services
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Fournit des comptes prêts à l'emploi pour les tests de bout en bout :
 * - Un client avec 500€ de solde pour réserver librement
 * - Un prestataire avec KYC validé et un service actif prêt à être réservé
 * - Un administrateur pour tester la modération
 *
 * ============================================================
 */

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Domain\Utilisateur\Models\Utilisateur;
use App\Domain\Utilisateur\Enums\TypeUtilisateur;
use App\Domain\Utilisateur\Enums\StatutCompte;
use App\Domain\Prestataire\Enums\StatutKyc;
use App\Domain\Prestataire\Enums\StatutDisponibilite;
use App\Domain\Categorie\Models\Categorie;
use App\Domain\Service\Models\Service;
use Illuminate\Support\Str;

class UtilisateurSeeder extends Seeder
{
    public function run(): void
    {
        // Nettoie les anciens utilisateurs de démo si existants
        Utilisateur::whereIn('email', [
            'client@servicepro.fr',
            'prestataire@servicepro.fr',
            'admin@servicepro.fr'
        ])->get()->each(fn($u) => $u->forceDelete());

        // ========================================================
        // 1. CRÉATION DU CLIENT DE DÉMO (Solde : 500.00 €)
        // ========================================================
        $client = Utilisateur::create([
            'id' => (string) Str::ulid(),
            'prenom' => 'Jean',
            'nom' => 'Client',
            'email' => 'client@servicepro.fr',
            'telephone' => '+33600000001',
            'mot_de_passe' => bcrypt('password123'),
            'type' => TypeUtilisateur::CLIENT->value,
            'statut' => StatutCompte::ACTIF->value,
            'email_verifie_le' => now(),
            'code_parrainage' => 'JEANPARR',
        ]);

        // Initialise et crédite son portefeuille pour les tests de réservation
        $portefeuilleClient = $client->portefeuille()->create([
            'id' => (string) Str::ulid(),
            'solde_disponible' => 500.00,
            'solde_en_attente' => 0.00,
            'devise' => 'EUR',
        ]);

        // ========================================================
        // 2. CRÉATION DU PRESTATAIRE DE DÉMO (KYC : Approuvé)
        // ========================================================
        $prestataire = Utilisateur::create([
            'id' => (string) Str::ulid(),
            'prenom' => 'Marc',
            'nom' => 'Prestataire',
            'email' => 'prestataire@servicepro.fr',
            'telephone' => '+33600000002',
            'mot_de_passe' => bcrypt('password123'),
            'type' => TypeUtilisateur::PRESTATAIRE->value,
            'statut' => StatutCompte::ACTIF->value,
            'email_verifie_le' => now(),
            'code_parrainage' => 'MARCPARR',
        ]);

        // Initialise son portefeuille vide
        $prestataire->portefeuille()->create([
            'id' => (string) Str::ulid(),
            'solde_disponible' => 0.00,
            'solde_en_attente' => 0.00,
            'devise' => 'EUR',
        ]);

        // Initialise son profil avec KYC déjà validé pour test immédiat
        $profil = $prestataire->profilPrestataire()->create([
            'id' => (string) Str::ulid(),
            'biographie' => 'Plombier électricien depuis 8 ans, disponible pour tout dépannage rapide à domicile.',
            'annees_experience' => 8,
            'langues_parlees' => ['fr'],
            'adresse' => '10 Rue de la Paix',
            'ville' => 'Paris',
            'code_postal' => '75002',
            'pays' => 'FR',
            'latitude' => 48.86900000,
            'longitude' => 2.33200000,
            'rayon_intervention_km' => 25,
            'statut_kyc' => StatutKyc::APPROUVE->value,
            'kyc_verifie_le' => now(),
            'statut_disponibilite' => StatutDisponibilite::DISPONIBLE->value,
        ]);

        // ========================================================
        // 3. CRÉATION D'UN SERVICE DE DÉMO ASSOCIÉ
        // ========================================================
        $sousCategoriePlomberie = Categorie::where('slug', 'depannage-plomberie')->first();

        if ($sousCategoriePlomberie) {
            Service::create([
                'id' => (string) Str::ulid(),
                'prestataire_id' => $prestataire->id,
                'categorie_id' => $sousCategoriePlomberie->id,
                'titre' => 'Recherche et réparation de fuites d\'eau',
                'description' => 'Recherche de fuite, réparation de tuyauterie cuivre/PER/multicouche, changement de joints et flexibles.',
                'type_tarification' => 'fixe',
                'prix' => 85.00, // 85 € fixe
                'duree_estimee_minutes' => 60, // 1h
                'type_intervention' => 'domicile',
                'est_actif' => true,
            ]);
        }

        // ========================================================
        // 4. CRÉATION DU SUPER ADMIN
        // ========================================================
        $admin = Utilisateur::create([
            'id' => (string) Str::ulid(),
            'prenom' => 'Fatou',
            'nom' => 'Administrateur',
            'email' => 'admin@servicepro.fr',
            'telephone' => '+33600000003',
            'mot_de_passe' => bcrypt('password123'),
            'type' => TypeUtilisateur::SUPER_ADMIN->value,
            'statut' => StatutCompte::ACTIF->value,
            'email_verifie_le' => now(),
            'code_parrainage' => 'ADMINPARR',
        ]);

        $admin->portefeuille()->create([
            'id' => (string) Str::ulid(),
            'solde_disponible' => 0.00,
            'solde_en_attente' => 0.00,
            'devise' => 'EUR',
        ]);
    }
}
