<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Domain\Utilisateur\Models\Utilisateur;
use App\Domain\Paiement\Models\Portefeuille;
use App\Domain\Prestataire\Models\ProfilPrestataire;
use App\Domain\Categorie\Models\Categorie;
use App\Domain\Service\Models\Service;
use App\Domain\Reservation\Models\Reservation;
use App\Domain\Reservation\DTOs\ReservationDTO;
use App\Domain\Reservation\Services\ReservationService;
use App\Domain\Reservation\Enums\StatutReservation;
use App\Domain\Paiement\Enums\TypeTransaction;
use App\Domain\Utilisateur\Enums\TypeUtilisateur;
use App\Domain\Utilisateur\Enums\StatutCompte;
use App\Domain\Prestataire\Enums\StatutKyc;
use App\Domain\Prestataire\Enums\StatutDisponibilite;
use Carbon\Carbon;
use Illuminate\Support\Str;

class ReservationServiceTest extends TestCase
{
    use RefreshDatabase;

    protected ReservationService $reservationService;
    protected Categorie $categorie;
    protected Utilisateur $client;
    protected Portefeuille $portefeuilleClient;
    protected Utilisateur $prestataire;
    protected ProfilPrestataire $profilPrestataire;
    protected Portefeuille $portefeuillePrestataire;
    protected Service $service;
    protected Utilisateur $superAdmin;
    protected Portefeuille $portefeuilleAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->reservationService = app(ReservationService::class);

        // 1. Créer le Super Admin
        $this->superAdmin = Utilisateur::create([
            'id' => (string) Str::ulid(),
            'type' => TypeUtilisateur::SUPER_ADMIN,
            'prenom' => 'Super',
            'nom' => 'Admin',
            'email' => 'admin@servicepro.fr',
            'mot_de_passe' => bcrypt('password'),
            'statut' => StatutCompte::ACTIF,
            'code_parrainage' => 'SA_ADMIN_TEST',
        ]);
        $this->portefeuilleAdmin = Portefeuille::create([
            'id' => (string) Str::ulid(),
            'utilisateur_id' => $this->superAdmin->id,
            'solde_disponible' => 0.00,
            'solde_en_attente' => 0.00,
            'devise' => 'EUR',
            'est_gele' => false,
        ]);

        // 2. Créer le Client
        $this->client = Utilisateur::create([
            'id' => (string) Str::ulid(),
            'type' => TypeUtilisateur::CLIENT,
            'prenom' => 'John',
            'nom' => 'Doe',
            'email' => 'client@servicepro.fr',
            'mot_de_passe' => bcrypt('password'),
            'statut' => StatutCompte::ACTIF,
            'code_parrainage' => 'CL_CLIENT_TEST',
        ]);
        $this->portefeuilleClient = Portefeuille::create([
            'id' => (string) Str::ulid(),
            'utilisateur_id' => $this->client->id,
            'solde_disponible' => 500.00, // Démarre avec un solde
            'solde_en_attente' => 0.00,
            'devise' => 'EUR',
            'est_gele' => false,
        ]);

        // 3. Créer le Prestataire
        $this->prestataire = Utilisateur::create([
            'id' => (string) Str::ulid(),
            'type' => TypeUtilisateur::PRESTATAIRE,
            'prenom' => 'Jane',
            'nom' => 'Smith',
            'email' => 'presta@servicepro.fr',
            'mot_de_passe' => bcrypt('password'),
            'statut' => StatutCompte::ACTIF,
            'code_parrainage' => 'PR_PRESTA_TEST',
        ]);
        $this->portefeuillePrestataire = Portefeuille::create([
            'id' => (string) Str::ulid(),
            'utilisateur_id' => $this->prestataire->id,
            'solde_disponible' => 0.00,
            'solde_en_attente' => 0.00,
            'devise' => 'EUR',
            'est_gele' => false,
        ]);
        $this->profilPrestataire = ProfilPrestataire::create([
            'id' => (string) Str::ulid(),
            'utilisateur_id' => $this->prestataire->id,
            'statut_kyc' => StatutKyc::APPROUVE,
            'statut_disponibilite' => StatutDisponibilite::DISPONIBLE,
            'abonnement' => 'gratuit',
        ]);

        // 4. Créer la Catégorie et le Service
        $this->categorie = Categorie::create([
            'nom' => 'Ménage',
            'slug' => 'menage',
            'est_active' => true,
        ]);

        $this->service = Service::create([
            'id' => (string) Str::ulid(),
            'prestataire_id' => $this->prestataire->id,
            'categorie_id' => $this->categorie->id,
            'titre' => 'Nettoyage professionnel',
            'description' => 'Un nettoyage complet de votre domicile.',
            'type_tarification' => 'fixe',
            'prix' => 100.00,
            'duree_estimee_minutes' => 120,
            'type_intervention' => 'domicile',
            'est_actif' => true,
        ]);
    }

    public function test_reservation_flow_success(): void
    {
        // 1. Créer une réservation
        $dto = new ReservationDTO(
            clientId: $this->client->id,
            serviceId: $this->service->id,
            planifieLe: Carbon::now()->addDays(2),
            typeIntervention: 'domicile',
            adresseIntervention: '123 Main St, Paris',
            latitudeIntervention: 48.8566,
            longitudeIntervention: 2.3522,
            notesClient: 'Please arrive on time.',
            codeCoupon: null
        );

        $reservation = $this->reservationService->reserver($dto);

        $this->assertNotNull($reservation);
        $this->assertEquals(StatutReservation::EN_ATTENTE, $reservation->statut);
        $this->assertEquals(100.00, $reservation->montant_total);

        // Rafraîchir les portefeuilles
        $this->portefeuilleClient->refresh();
        // Le solde disponible doit avoir diminué de 100€ (de 500€ à 400€)
        $this->assertEquals(400.00, $this->portefeuilleClient->solde_disponible);
        // Le solde en attente doit avoir augmenté de 100€
        $this->assertEquals(100.00, $this->portefeuilleClient->solde_en_attente);

        // Vérifier qu'une ligne de transaction a été enregistrée
        $this->assertDatabaseHas('transactions_portefeuille', [
            'portefeuille_id' => $this->portefeuilleClient->id,
            'type' => 'debit',
            'categorie' => TypeTransaction::PAIEMENT_RESERVATION->value,
            'montant' => 100.00,
            'solde_avant' => 500.00,
            'solde_apres' => 400.00,
            'referenceable_id' => $reservation->id,
        ]);

        // 2. Accepter la réservation
        $reservation->accepter();
        $this->assertEquals(StatutReservation::CONFIRME, $reservation->statut);

        // 3. Démarrer la prestation
        $reservation->demarrer();
        $this->assertEquals(StatutReservation::EN_COURS, $reservation->statut);

        // 4. Terminer la prestation
        $reservation->terminer();
        $this->assertEquals(StatutReservation::TERMINE, $reservation->statut);

        // 5. Valider la prestation (libération définitive)
        $this->reservationService->validerPrestation($reservation->id);

        $reservation->refresh();
        $this->assertEquals(StatutReservation::VALIDE, $reservation->statut);

        // Vérifier les portefeuilles après validation
        $this->portefeuilleClient->refresh();
        $this->portefeuillePrestataire->refresh();
        $this->portefeuilleAdmin->refresh();

        // Le client n'a plus rien en attente, et son disponible reste à 400€
        $this->assertEquals(400.00, $this->portefeuilleClient->solde_disponible);
        $this->assertEquals(0.00, $this->portefeuilleClient->solde_en_attente);

        // Le prestataire gagne 100€ - commission de 20% = 80€ (abonnement gratuit = 20%)
        $this->assertEquals(80.00, $this->portefeuillePrestataire->solde_disponible);
        $this->assertEquals(80.00, $this->portefeuillePrestataire->total_gagne);

        // L'admin gagne la commission de 20€
        $this->assertEquals(20.00, $this->portefeuilleAdmin->solde_disponible);

        // Vérifier les transactions enregistrées pour le prestataire et l'admin
        $this->assertDatabaseHas('transactions_portefeuille', [
            'portefeuille_id' => $this->portefeuillePrestataire->id,
            'type' => 'credit',
            'categorie' => TypeTransaction::LIBERATION_ESCROW->value,
            'montant' => 80.00,
            'referenceable_id' => $reservation->id,
        ]);

        $this->assertDatabaseHas('transactions_portefeuille', [
            'portefeuille_id' => $this->portefeuilleAdmin->id,
            'type' => 'credit',
            'categorie' => TypeTransaction::COMMISSION->value,
            'montant' => 20.00,
            'referenceable_id' => $reservation->id,
        ]);
    }

    public function test_reservation_refusal_refunds_client(): void
    {
        $dto = new ReservationDTO(
            clientId: $this->client->id,
            serviceId: $this->service->id,
            planifieLe: Carbon::now()->addDays(2),
            typeIntervention: 'domicile',
            adresseIntervention: '123 Main St, Paris',
            latitudeIntervention: 48.8566,
            longitudeIntervention: 2.3522,
            notesClient: '',
            codeCoupon: null
        );

        $reservation = $this->reservationService->reserver($dto);

        // Refuser (simulation via contrôleur / route refus)
        $this->actingAs($this->prestataire, 'api');
        
        $response = $this->postJson("/api/v1/prestataire/reservations/{$reservation->id}/refuser");

        $response->assertStatus(200);
        $response->assertJsonFragment(['message' => 'Demande de service refusée. Le client a été remboursé.']);

        $reservation->refresh();
        $this->assertEquals(StatutReservation::REFUSE, $reservation->statut);

        // Vérifier les portefeuilles
        $this->portefeuilleClient->refresh();
        // Le client doit être remboursé à 100% (retour à 500€ disponible)
        $this->assertEquals(500.00, $this->portefeuilleClient->solde_disponible);
        $this->assertEquals(0.00, $this->portefeuilleClient->solde_en_attente);

        // Vérifier qu'une ligne de remboursement a été enregistrée dans le ledger client
        $this->assertDatabaseHas('transactions_portefeuille', [
            'portefeuille_id' => $this->portefeuilleClient->id,
            'type' => 'credit',
            'categorie' => TypeTransaction::REMBOURSEMENT->value,
            'montant' => 100.00,
            'referenceable_id' => $reservation->id,
        ]);
    }

    public function test_reservation_cancellation_normal_refunds_client_fully(): void
    {
        $dto = new ReservationDTO(
            clientId: $this->client->id,
            serviceId: $this->service->id,
            planifieLe: Carbon::now()->addDays(2), // > 24h
            typeIntervention: 'domicile',
            adresseIntervention: '123 Main St, Paris',
            latitudeIntervention: 48.8566,
            longitudeIntervention: 2.3522,
            notesClient: '',
            codeCoupon: null
        );

        $reservation = $this->reservationService->reserver($dto);

        // Annulation par le client
        $this->reservationService->annulerReservation($reservation->id, $this->client->id, 'Changement de programme');

        $reservation->refresh();
        $this->assertEquals(StatutReservation::ANNULE, $reservation->statut);

        $this->portefeuilleClient->refresh();
        // Client remboursé intégralement (500€ disponible)
        $this->assertEquals(500.00, $this->portefeuilleClient->solde_disponible);
        $this->assertEquals(0.00, $this->portefeuilleClient->solde_en_attente);

        $this->assertDatabaseHas('transactions_portefeuille', [
            'portefeuille_id' => $this->portefeuilleClient->id,
            'type' => 'credit',
            'categorie' => TypeTransaction::REMBOURSEMENT->value,
            'montant' => 100.00,
            'referenceable_id' => $reservation->id,
        ]);
    }

    public function test_reservation_cancellation_tardive_charges_penalty(): void
    {
        $dto = new ReservationDTO(
            clientId: $this->client->id,
            serviceId: $this->service->id,
            planifieLe: Carbon::now()->addHours(12), // < 24h
            typeIntervention: 'domicile',
            adresseIntervention: '123 Main St, Paris',
            latitudeIntervention: 48.8566,
            longitudeIntervention: 2.3522,
            notesClient: '',
            codeCoupon: null
        );

        $reservation = $this->reservationService->reserver($dto);

        // Annulation tardive par le client
        $this->reservationService->annulerReservation($reservation->id, $this->client->id, 'Annulation de dernière minute');

        $reservation->refresh();
        $this->assertEquals(StatutReservation::ANNULE, $reservation->statut);

        // Vérifier les soldes
        $this->portefeuilleClient->refresh();
        $this->portefeuillePrestataire->refresh();
        $this->portefeuilleAdmin->refresh();

        // Le client est remboursé de 50% seulement (solde final = 450€ car 500€ - 100€ + 50€)
        $this->assertEquals(450.00, $this->portefeuilleClient->solde_disponible);
        $this->assertEquals(0.00, $this->portefeuilleClient->solde_en_attente);

        // Prestataire dédommagé à 50% de la réservation (50€) moins commission de 20% (10€) = 40€
        $this->assertEquals(40.00, $this->portefeuillePrestataire->solde_disponible);

        // Admin gagne la commission sur le dédommagement (10€)
        $this->assertEquals(10.00, $this->portefeuilleAdmin->solde_disponible);

        // Vérifier le ledger client
        $this->assertDatabaseHas('transactions_portefeuille', [
            'portefeuille_id' => $this->portefeuilleClient->id,
            'type' => 'credit',
            'categorie' => TypeTransaction::REMBOURSEMENT->value,
            'montant' => 50.00,
            'referenceable_id' => $reservation->id,
        ]);

        // Vérifier le ledger prestataire
        $this->assertDatabaseHas('transactions_portefeuille', [
            'portefeuille_id' => $this->portefeuillePrestataire->id,
            'type' => 'credit',
            'categorie' => TypeTransaction::LIBERATION_ESCROW->value,
            'montant' => 40.00,
            'referenceable_id' => $reservation->id,
        ]);

        // Vérifier le ledger admin
        $this->assertDatabaseHas('transactions_portefeuille', [
            'portefeuille_id' => $this->portefeuilleAdmin->id,
            'type' => 'credit',
            'categorie' => TypeTransaction::COMMISSION->value,
            'montant' => 10.00,
            'referenceable_id' => $reservation->id,
        ]);
    }
}
