<?php

use App\Presentation\Http\Controllers\Web\Admin\AdminAuthController;
use App\Presentation\Http\Controllers\Web\Admin\AdminDashboardController;

use App\Presentation\Http\Controllers\Web\InscriptionController;
use App\Presentation\Http\Controllers\Web\WebAuthController;
use App\Presentation\Http\Controllers\Web\PrestatairePublicController;
use App\Presentation\Http\Controllers\Web\DashboardController;
use App\Domain\Prestataire\Models\ProfilPrestataire;
use App\Domain\Prestataire\Enums\StatutKyc;

Route::get('/', function () {
    $prestataires = ProfilPrestataire::where('statut_kyc', StatutKyc::APPROUVE->value)
        ->with(['utilisateur', 'utilisateur.services'])
        ->limit(3)
        ->get();

    return view('welcome', compact('prestataires'));
});

// Inscription Web
Route::get('inscription/client', [InscriptionController::class, 'showClientForm'])->name('inscription.client');
Route::post('inscription/client', [InscriptionController::class, 'inscrireClient']);
Route::get('inscription/prestataire', [InscriptionController::class, 'showPrestataireForm'])->name('inscription.prestataire');
Route::post('inscription/prestataire', [InscriptionController::class, 'inscrirePrestataire']);
Route::get('inscription/succes', [InscriptionController::class, 'succes'])->name('inscription.succes');

// Authentification Clients/Prestataires Web
Route::get('connexion', [WebAuthController::class, 'showLogin'])->name('login');
Route::post('connexion', [WebAuthController::class, 'login']);
Route::post('deconnexion', [WebAuthController::class, 'logout'])->name('logout');

// Annuaire & Fiche Prestataire (Publics)
Route::get('prestataires', [PrestatairePublicController::class, 'index'])->name('prestataires.index');
Route::get('prestataires/{id}', [PrestatairePublicController::class, 'show'])->name('prestataires.show');

// Espace Membre Privé (clients / prestataires connectés)
Route::middleware('auth:web')->group(function () {
    Route::get('reservations/creer/{service_id}', [PrestatairePublicController::class, 'showBookingForm'])->name('reservations.creer');
    Route::post('reservations/creer/{service_id}', [PrestatairePublicController::class, 'reserver']);

    // Tableau de bord
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('portefeuille/recharger', [DashboardController::class, 'recharger'])->name('dashboard.recharger');
    Route::post('portefeuille/retirer', [DashboardController::class, 'retirer'])->name('dashboard.retirer');
    Route::post('reservations/{id}/{action}', [DashboardController::class, 'modifierReservation'])->name('dashboard.reservations.action');
});

// Espace Admin
Route::prefix('admin')->group(function () {

    // Routes publiques d'authentification admin
    Route::get('login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('login', [AdminAuthController::class, 'login']);
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    // Routes privées d'administration (sous middleware 'admin')
    Route::middleware('admin')->group(function () {
        
        // Tableau de bord
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

        // Dossiers KYC
        Route::get('kyc', [AdminDashboardController::class, 'kycIndex'])->name('admin.kyc.index');
        Route::get('kyc/{id}', [AdminDashboardController::class, 'kycShow'])->name('admin.kyc.show');
        Route::post('kyc/{id}/valider', [AdminDashboardController::class, 'kycValider'])->name('admin.kyc.valider');

        // Retraits financiers
        Route::get('retraits', [AdminDashboardController::class, 'retraitsIndex'])->name('admin.retraits.index');
        Route::post('retraits/{id}/traiter', [AdminDashboardController::class, 'retraitsTraiter'])->name('admin.retraits.traiter');

        // Utilisateurs
        Route::get('utilisateurs', [AdminDashboardController::class, 'utilisateursIndex'])->name('admin.utilisateurs.index');
        Route::post('utilisateurs/{id}/statut', [AdminDashboardController::class, 'utilisateursStatut'])->name('admin.utilisateurs.statut');

        // Catégories
        Route::get('categories', [AdminDashboardController::class, 'categoriesIndex'])->name('admin.categories.index');
        Route::post('categories', [AdminDashboardController::class, 'categoriesStore'])->name('admin.categories.store');
        Route::post('categories/{id}/modifier', [AdminDashboardController::class, 'categoriesModifier'])->name('admin.categories.modifier');
        
    });

});
