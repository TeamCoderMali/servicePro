<?php

namespace App\Presentation\Http\Controllers\Web\Admin;

use App\Presentation\Http\Controllers\Controller;
use App\Domain\Utilisateur\Services\UtilisateurService;
use App\Domain\Paiement\Services\PaiementService;
use App\Domain\Utilisateur\Models\Utilisateur;
use App\Domain\Paiement\Models\Portefeuille;
use App\Domain\Paiement\Models\Retrait;
use App\Domain\Prestataire\Models\ProfilPrestataire;
use App\Domain\Reservation\Models\Reservation;
use App\Domain\Categorie\Models\Categorie;
use App\Domain\Reservation\Enums\StatutReservation;
use App\Domain\Utilisateur\Enums\TypeUtilisateur;
use App\Domain\Utilisateur\Enums\StatutCompte;
use App\Domain\Prestataire\Enums\StatutKyc;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Str;

class AdminDashboardController extends Controller
{
    public function __construct(
        protected UtilisateurService $utilisateurService,
        protected PaiementService $paiementService
    ) {}

    /**
     * Affiche la page du tableau de bord d'administration.
     */
    public function index(): View
    {
        // 1. Statistiques Globales
        $volumeTotal = Reservation::where('statut', StatutReservation::VALIDE)->sum('montant_total');
        $commissionTotale = Reservation::where('statut', StatutReservation::VALIDE)->sum('montant_commission');
        
        $clientsCount = Utilisateur::where('type', TypeUtilisateur::CLIENT)->count();
        $prestatairesActifs = ProfilPrestataire::where('statut_kyc', StatutKyc::APPROUVE)->count();
        
        $kycPendant = ProfilPrestataire::where('statut_kyc', StatutKyc::EN_ATTENTE)->count();
        $retraitPendant = Retrait::where('statut', 'en_attente')->count();

        // 2. Listes d'activités récentes
        $inscriptionsRecentes = Utilisateur::orderBy('created_at', 'desc')->take(5)->get();
        $reservationsRecentes = Reservation::with(['client', 'prestataire', 'service'])->orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact(
            'volumeTotal',
            'commissionTotale',
            'clientsCount',
            'prestatairesActifs',
            'kycPendant',
            'retraitPendant',
            'inscriptionsRecentes',
            'reservationsRecentes'
        ));
    }

    /**
     * Affiche la liste des dossiers KYC (en attente et historique).
     */
    public function kycIndex(): View
    {
        $dossiersEnAttente = ProfilPrestataire::where('statut_kyc', StatutKyc::EN_ATTENTE)
            ->with('utilisateur')
            ->orderBy('created_at', 'asc')
            ->get();

        $dossiersTraites = ProfilPrestataire::whereIn('statut_kyc', [StatutKyc::APPROUVE, StatutKyc::REJETE])
            ->with(['utilisateur', 'kycVerificateur'])
            ->orderBy('updated_at', 'desc')
            ->paginate(15);

        return view('admin.kyc.index', compact('dossiersEnAttente', 'dossiersTraites'));
    }

    /**
     * Affiche un dossier KYC particulier.
     */
    public function kycShow(string $id): View
    {
        $dossier = ProfilPrestataire::with('utilisateur')->findOrFail($id);

        return view('admin.kyc.show', compact('dossier'));
    }

    /**
     * Traite (approuve ou rejette) un dossier KYC.
     */
    public function kycValider(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'action' => ['required', 'string', 'in:approuver,rejeter'],
            'motif_rejet' => ['required_if:action,rejeter', 'nullable', 'string', 'max:500'],
        ]);

        $profil = ProfilPrestataire::findOrFail($id);
        $valide = $request->input('action') === 'approuver';
        $motif = $request->input('motif_rejet');
        $adminId = auth('web')->id();

        try {
            $this->utilisateurService->validerKyc(
                $profil->utilisateur_id,
                $valide,
                $motif,
                $adminId
            );

            $message = $valide 
                ? 'Le profil prestataire a été approuvé avec succès.' 
                : 'Le dossier KYC a été rejeté et le prestataire a été notifié.';

            return redirect()->route('admin.kyc.index')->with('success', $message);
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors du traitement KYC : ' . $e->getMessage());
        }
    }

    /**
     * Affiche les demandes de retrait de fonds.
     */
    public function retraitsIndex(): View
    {
        $retraitsEnAttente = Retrait::where('statut', 'en_attente')
            ->with('prestataire')
            ->orderBy('created_at', 'asc')
            ->get();

        $retraitsHistorique = Retrait::whereIn('statut', ['effectue', 'echoue'])
            ->with(['prestataire', 'administrateur'])
            ->orderBy('updated_at', 'desc')
            ->paginate(15);

        return view('admin.retraits.index', compact('retraitsEnAttente', 'retraitsHistorique'));
    }

    /**
     * Traite (valide ou refuse) une demande de retrait.
     */
    public function retraitsTraiter(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'action' => ['required', 'string', 'in:valider,rejeter'],
            'notes_admin' => ['nullable', 'string', 'max:500'],
        ]);

        $valider = $request->input('action') === 'valider';
        $notes = $request->input('notes_admin');
        $adminId = auth('web')->id();

        try {
            $this->paiementService->traiterDemandeRetrait(
                $id,
                $adminId,
                $valider,
                $notes
            );

            $message = $valider 
                ? 'La demande de retrait a été validée (virement marqué comme effectué).' 
                : 'La demande de retrait a été rejetée et le montant a été remboursé sur le portefeuille du prestataire.';

            return redirect()->route('admin.retraits.index')->with('success', $message);
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors du traitement du retrait : ' . $e->getMessage());
        }
    }

    /**
     * Affiche la liste des utilisateurs.
     */
    public function utilisateursIndex(Request $request): View
    {
        $requete = Utilisateur::query();

        // Filtre Type
        if ($request->filled('type')) {
            $requete->where('type', $request->input('type'));
        }

        // Filtre Statut
        if ($request->filled('statut')) {
            $requete->where('statut', $request->input('statut'));
        }

        // Recherche par nom/email
        if ($request->filled('q')) {
            $q = $request->input('q');
            $requete->where(function($sub) use ($q) {
                $sub->where('prenom', 'like', "%{$q}%")
                    ->orWhere('nom', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $utilisateurs = $requete->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.utilisateurs.index', compact('utilisateurs'));
    }

    /**
     * Modifie le statut d'un utilisateur (suspendre, bannir, activer).
     */
    public function utilisateursStatut(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'statut' => ['required', 'string', 'in:actif,suspendu,banni'],
        ]);

        $utilisateur = Utilisateur::findOrFail($id);

        if ($utilisateur->id === auth('web')->id()) {
            return back()->with('error', 'Vous ne pouvez pas modifier votre propre statut.');
        }

        $utilisateur->update([
            'statut' => $request->input('statut'),
        ]);

        return back()->with('success', "Le statut de l'utilisateur a été mis à jour avec succès.");
    }

    /**
     * Affiche les catégories et permet de les modifier/créer.
     */
    public function categoriesIndex(): View
    {
        $categoriesRacines = Categorie::whereNull('parent_id')
            ->with('sousCategories')
            ->orderBy('nom')
            ->get();

        return view('admin.categories.index', compact('categoriesRacines'));
    }

    /**
     * Crée une nouvelle catégorie ou sous-catégorie.
     */
    public function categoriesStore(Request $request): RedirectResponse
    {
        $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'parent_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:500'],
            'icone' => ['nullable', 'string', 'max:50'],
        ]);

        Categorie::create([
            'parent_id' => $request->input('parent_id'),
            'nom' => $request->input('nom'),
            'slug' => Str::slug($request->input('nom')),
            'description' => $request->input('description'),
            'icone' => $request->input('icone') ?? 'fa-tag',
            'est_active' => true,
            'ordre_affichage' => 0
        ]);

        return back()->with('success', 'La catégorie a été créée avec succès.');
    }

    /**
     * Modifie une catégorie existante.
     */
    public function categoriesModifier(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'icone' => ['nullable', 'string', 'max:50'],
        ]);

        $categorie = Categorie::findOrFail($id);
        $categorie->update([
            'nom' => $request->input('nom'),
            'slug' => Str::slug($request->input('nom')),
            'description' => $request->input('description'),
            'icone' => $request->input('icone') ?? $categorie->icone,
        ]);

        return back()->with('success', 'La catégorie a été modifiée avec succès.');
    }
}
