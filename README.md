# ServicePro — Plateforme Premium de Services à Domicile & en Ligne

**ServicePro** (Projet Fatou) est une plateforme de mise en relation de services locaux et en ligne (plomberie, ménage, soutien scolaire, etc.) structurée selon les paradigmes du **Domain-Driven Design (DDD)** et de la **Clean Architecture** sous **Laravel 11**.

---

## 🗺️ Architecture Logicielle (DDD & Clean Architecture)

Le projet sépare strictement la logique métier pure des frameworks et outils techniques de persistance :

```
app/
├── Domain/                         # LE CŒUR MÉTIER (Indépendant du framework)
│   ├── Categorie/                  # Catégories et sous-catégories arborescentes
│   ├── Paiement/                   # Portefeuille virtuel, transactions, retraits, escrow
│   ├── Prestataire/                # Profils pro, coordonnées GPS, KYC, disponibilités
│   ├── Reservation/                # Réservations, machine à états et calculs de pénalité
│   └── Utilisateur/                # Inscriptions, Utilisateurs, Parrainages
│
├── Infrastructure/                 # COUCHE TECHNIQUE (Détails technologiques)
│   └── Repositories/               # Requêtes concrètes Eloquent / SQL
│
└── Presentation/                   # COUCHE D'ENTRÉE (HTTP / Console)
    └── Http/
        ├── Controllers/
        │   ├── Api/V1/             # Endpoints API REST (JWT)
        │   └── Web/Admin/          # Contrôleurs web de l'administration (Blade)
        ├── Middleware/             # EnsureUserIsAdmin, guards, etc.
        └── Resources/              # Transformateurs de réponses JSON (API Resources)
```

---

## 🏦 Logique Financière : Escrow (Séquestre) & Flux de Gains

ServicePro intègre un système de portefeuille virtuel robuste pour sécuriser les transactions :

```mermaid
sequenceDiagram
    autonumber
    actor Client
    participant Portefeuille Client
    participant Escrow (Séquestre)
    participant Portefeuille Prestataire
    participant Portefeuille Admin

    Client->>Portefeuille Client: Dépose de l'argent (Stripe)
    Client->>Escrow (Séquestre): Crée une réservation (Montant Total Bloqué)
    Note over Portefeuille Client, Escrow (Séquestre): Le solde disponible diminue, le solde en attente augmente.
    
    alt Le prestataire refuse la prestation
        Escrow (Séquestre)->>Portefeuille Client: Remboursement intégral (Escrow -> Disponible)
    else Le client annule à moins de 24h (Tardif)
        Escrow (Séquestre)->>Portefeuille Client: 50% remboursés
        Escrow (Séquestre)->>Portefeuille Prestataire: 40% de dédommagement
        Escrow (Séquestre)->>Portefeuille Admin: 10% de commission administrative
    else Prestation effectuée et validée (Flux normal)
        Escrow (Séquestre)->>Portefeuille Prestataire: 90% des gains nets crédités
        Escrow (Séquestre)->>Portefeuille Admin: 10% de commission plateforme
    end
```

---

## 🌐 Documentation des API REST (V1)

Tous les points d'entrée API retournent du JSON et sont préfixés par `/api/v1/`.

### 🔓 Endpoints Publics
*   `POST /api/v1/auth/inscription` : Enregistrement d'un nouveau compte client ou prestataire.
*   `POST /api/v1/auth/connexion` : Authentification et obtention d'un jeton d'accès JWT.
*   `POST /api/v1/webhooks/stripe` : Point de contact asynchrone pour la passerelle de paiement Stripe.

### 🔒 Endpoints Privés (Requiert le header `Authorization: Bearer <token_jwt>`)
#### Espace Session
*   `POST /api/v1/auth/deconnexion` : Destruction du jeton JWT.
*   `GET /api/v1/auth/me` : Détails du compte de l'utilisateur connecté.

#### Espace Client (Demandes de services)
*   `GET /api/v1/client/reservations` : Historique des réservations du client.
*   `POST /api/v1/client/reservations` : Création d'une demande de réservation (bloque les fonds en Escrow).
*   `GET /api/v1/client/reservations/{id}` : Détail d'une réservation spécifique.
*   `POST /api/v1/client/reservations/{id}/valider` : Confirme la fin de la prestation et libère les fonds.
*   `POST /api/v1/client/reservations/{id}/annuler` : Annule la réservation (soumis aux règles d'annulation tardive).

#### Espace Prestataire (Fourniture de services)
*   `GET /api/v1/prestataire/reservations` : Liste des demandes reçues par le prestataire.
*   `POST /api/v1/prestataire/reservations/{id}/accepter` : Accepte la demande.
*   `POST /api/v1/prestataire/reservations/{id}/refuser` : Refuse la demande (rembourse le client depuis l'Escrow).
*   `POST /api/v1/prestataire/reservations/{id}/demarrer` : Indique le début de l'intervention.
*   `POST /api/v1/prestataire/reservations/{id}/terminer` : Déclare la fin de la prestation (lance le délai d'auto-validation de 48h).

#### Portefeuille Interne
*   `GET /api/v1/portefeuille` : Consulter le solde (disponible, en attente) et l'historique des transactions.
*   `POST /api/v1/portefeuille/recharger` : Recharger son compte via Stripe (Client uniquement).
*   `POST /api/v1/portefeuille/retirer` : Demander le transfert de ses gains vers son compte bancaire (Prestataire uniquement).

---

## 💻 Console d'Administration (Web Blade)

Accessible sur `/admin/login`, cette interface utilise un design sombre futuriste (Glassmorphism) avec des alertes visuelles interactives.

### Fonctionnalités d'administration :
1.  **Dashboard de Performance** : Visualisation du volume financier total, des commissions cumulées, du nombre de membres et des files d'attentes.
2.  **Instruction KYC** : Examen des dossiers prestataires avec validation ou rejet motivé (les erreurs d'instanciation de classes abstraites d'exception ont été corrigées).
3.  **Virements de Retraits** : Traitement des demandes de virement bancaire ou PayPal. Les coordonnées de transaction sont chiffrées de bout en bout en base de données.
4.  **Modération des Membres** : Liste globale avec recherche en temps réel et option de suspension ou bannissement de compte.
5.  **Gestion des Catégories** : Organisation arborescente des métiers avec formulaires de création et de modification asynchrones.

---

## 🛠️ Installation & Démarrage rapide

### Prérequis
*   PHP >= 8.2 (avec extensions pdo, openssl, mbstring, curl)
*   Composer
*   MySQL/MariaDB (Production) ou SQLite (Local)

### Instructions
1.  **Récupérer le projet** et installer les dépendances :
    ```bash
    composer install
    ```
2.  **Configurer le fichier d'environnement** :
    ```bash
    cp .env.example .env
    php artisan key:generate
    php artisan jwt:secret
    ```
    *(Éditez le fichier `.env` pour y insérer les identifiants de votre base de données).*

3.  **Migrer la base de données et charger les données de démo** (les seeders ont été rendus idempotents pour éviter les violations de clés uniques lors des lancements répétés) :
    ```bash
    php artisan migrate:fresh --seed
    ```

4.  **Démarrer le serveur intégré** :
    ```bash
    php artisan serve
    ```
    L'application répondra sur `http://localhost:8000`.

---

## 👥 Comptes de démonstration pré-configurés

Utilisez ces comptes pour tester immédiatement la plateforme :

| Rôle | Adresse Email | Mot de passe | État initial |
| :--- | :--- | :--- | :--- |
| **Administrateur** | `admin@servicepro.fr` | `password123` | Accès total à la console `/admin/login` |
| **Client** | `client@servicepro.fr` | `password123` | Dispose de **500,00 €** de solde fictif |
| **Prestataire** | `prestataire@servicepro.fr` | `password123` | KYC approuvé, 1 service actif de Plomberie |

---

## 🧪 Tests Automatisés

Vérifiez l'intégralité des flux financiers et des règles métier en exécutant :
```bash
php artisan test
```
*(6 tests, 37 assertions, couverture complète du cycle de vie de réservation).*
