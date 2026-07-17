<?php

/**
 * ============================================================
 * FICHIER : routes/api.php
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Déclare tous les points d'entrée de notre API REST publique et privée.
 * Versionnée sous le préfixe /v1/.
 *
 * ============================================================
 */

use Illuminate\Support\Facades\Route;
use App\Presentation\Http\Controllers\Api\V1\Auth\AuthController;
use App\Presentation\Http\Controllers\Api\V1\Client\ReservationController;
use App\Presentation\Http\Controllers\Api\V1\Prestataire\ReservationPrestataireController;
use App\Presentation\Http\Controllers\Api\V1\PortefeuilleController;
use App\Presentation\Http\Controllers\Api\V1\Paiement\StripeWebhookController;

/*
|--------------------------------------------------------------------------
| API Routes — Version V1
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // ============================================================
    // ENDPOINTS PUBLICS (Accessibles sans authentification)
    // ============================================================
    Route::prefix('auth')->group(function () {
        Route::post('inscription', [AuthController::class, 'inscrire']);
        Route::post('connexion', [AuthController::class, 'connecter']);
    });

    // Webhook Stripe (appelé directement par les serveurs Stripe de manière asynchrone)
    Route::post('webhooks/stripe', [StripeWebhookController::class, 'traiterWebhook']);


    // ============================================================
    // ENDPOINTS PRIVÉS (Authentification JWT requise)
    // ============================================================
    Route::middleware('auth:api')->group(function () {

        // Session & Profil courant
        Route::prefix('auth')->group(function () {
            Route::post('deconnexion', [AuthController::class, 'deconnecter']);
            Route::get('me', [AuthController::class, 'me']);
        });

        // --------------------------------------------------------
        // ESPACE CLIENT (Commandes de service)
        // --------------------------------------------------------
        Route::prefix('client')->group(function () {
            Route::get('reservations', [ReservationController::class, 'index']);
            Route::post('reservations', [ReservationController::class, 'store']);
            Route::get('reservations/{id}', [ReservationController::class, 'show']);
            Route::post('reservations/{id}/valider', [ReservationController::class, 'valider']);
            Route::post('reservations/{id}/annuler', [ReservationController::class, 'annuler']);
        });

        // --------------------------------------------------------
        // ESPACE PRESTATAIRE (Fourniture de service)
        // --------------------------------------------------------
        Route::prefix('prestataire')->group(function () {
            Route::get('reservations', [ReservationPrestataireController::class, 'index']);
            Route::post('reservations/{id}/accepter', [ReservationPrestataireController::class, 'accepter']);
            Route::post('reservations/{id}/refuser', [ReservationPrestataireController::class, 'refuser']);
            Route::post('reservations/{id}/demarrer', [ReservationPrestataireController::class, 'demarrer']);
            Route::post('reservations/{id}/terminer', [ReservationPrestataireController::class, 'terminer']);
        });

        // --------------------------------------------------------
        // FINANCE & PORTEFEUILLE (Commun aux deux types d'acteurs)
        // --------------------------------------------------------
        Route::prefix('portefeuille')->group(function () {
            Route::get('/', [PortefeuilleController::class, 'index']);
            Route::post('recharger', [PortefeuilleController::class, 'recharger']); // Client uniquement
            Route::post('retirer', [PortefeuilleController::class, 'retirer']);       // Prestataire uniquement
        });

    });

});
