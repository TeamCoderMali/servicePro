<?php

use App\Presentation\Http\Controllers\Web\Admin\AdminAuthController;
use App\Presentation\Http\Controllers\Web\Admin\AdminDashboardController;

Route::get('/', function () {
    return view('welcome');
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
