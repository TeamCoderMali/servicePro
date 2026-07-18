<?php

namespace App\Presentation\Http\Controllers\Web;

use App\Presentation\Http\Controllers\Controller;
use App\Domain\Prestataire\Models\ProfilPrestataire;
use App\Domain\Utilisateur\Models\Utilisateur;
use App\Domain\Service\Models\Service;
use App\Domain\Categorie\Models\Categorie;
use App\Domain\Reservation\Services\ReservationService;
use App\Domain\Reservation\DTOs\ReservationDTO;
use App\Domain\Prestataire\Enums\StatutKyc;
use App\Domain\Utilisateur\Enums\TypeUtilisateur;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Carbon;

class PrestatairePublicController extends Controller
{
    public function __construct(
        protected ReservationService $reservationService
    ) {}

    /**
     * Affiche l'annuaire des prestataires agréés.
     */
    public function index(Request $request): View
    {
        $requete = ProfilPrestataire::where('statut_kyc', StatutKyc::APPROUVE)
            ->with(['utilisateur', 'utilisateur.services']);

        // Filtrer par Ville
        if ($request->filled('ville')) {
            $requete->where('ville', $request->input('ville'));
        }

        // Filtrer par Catégorie
        if ($request->filled('categorie')) {
            $slug = $request->input('categorie');
            $requete->whereHas('utilisateur.services', function($sub) use ($slug) {
                $sub->whereHas('categorie', function($cat) use ($slug) {
                    $cat->where('slug', $slug);
                });
            });
        }

        // Recherche textuelle
        if ($request->filled('q')) {
            $q = $request->input('q');
            $requete->where(function($sub) use ($q) {
                $sub->where('biographie', 'like', "%{$q}%")
                    ->orWhere('ville', 'like', "%{$q}%")
                    ->orWhereHas('utilisateur', function($usr) use ($q) {
                        $usr->where('prenom', 'like', "%{$q}%")
                            ->orWhere('nom', 'like', "%{$q}%");
                    });
            });
        }

        $prestataires = $requete->paginate(12);
        
        $categories = Categorie::whereNull('parent_id')->with('sousCategories')->get();
        $villes = ProfilPrestataire::where('statut_kyc', StatutKyc::APPROUVE)
            ->select('ville')
            ->distinct()
            ->pluck('ville');

        return view('prestataires.index', compact('prestataires', 'categories', 'villes'));
    }

    /**
     * Affiche le profil détaillé d'un prestataire et ses services.
     */
    public function show(string $id): View
    {
        $profil = ProfilPrestataire::where('utilisateur_id', $id)
            ->with(['utilisateur', 'utilisateur.services', 'utilisateur.services.categorie'])
            ->firstOrFail();

        return view('prestataires.show', compact('profil'));
    }

    /**
     * Affiche le formulaire de réservation d'un service spécifique.
     */
    public function showBookingForm(string $serviceId): View|RedirectResponse
    {
        $service = Service::with(['prestataire', 'prestataire.profilPrestataire'])->findOrFail($serviceId);
        $client = auth('web')->user();

        if ($client->type->value !== 'client') {
            return back()->with('error', 'Seuls les comptes clients peuvent effectuer une réservation.');
        }

        $portefeuille = $client->portefeuille;

        return view('reservations.creer', compact('service', 'portefeuille'));
    }

    /**
     * Traite et crée la réservation (Paiement Escrow sécurisé).
     */
    public function reserver(Request $request, string $serviceId): RedirectResponse
    {
        $request->validate([
            'planifie_le' => ['required', 'date', 'after:now'],
            'adresse' => ['required', 'string', 'max:150'],
            'code_postal' => ['required', 'string', 'max:10'],
            'ville' => ['required', 'string', 'max:50'],
            'pays' => ['required', 'string', 'max:50'],
            'notes_client' => ['nullable', 'string', 'max:500'],
            'type_intervention' => ['required', 'string', 'in:domicile,a_distance'],
        ]);

        $service = Service::findOrFail($serviceId);
        $client = auth('web')->user();
        $planifieLe = Carbon::parse($request->input('planifie_le'));

        try {
            $adresseComplete = sprintf(
                "%s, %s %s, %s",
                $request->input('adresse'),
                $request->input('code_postal'),
                $request->input('ville'),
                $request->input('pays')
            );

            // Création du DTO de réservation
            $dto = new ReservationDTO(
                clientId: $client->id,
                serviceId: $service->id,
                planifieLe: $planifieLe,
                typeIntervention: $request->input('type_intervention'),
                adresseIntervention: $adresseComplete,
                notesClient: $request->input('notes_client')
            );

            // Appel du service de réservation (débite le client et met en escrow automatiquement !)
            $reservation = $this->reservationService->reserver($dto);

            return redirect()->route('prestataires.show', $service->prestataire_id)
                ->with('success', 'Votre réservation a été créée et payée de manière sécurisée en Escrow ! Le prestataire doit maintenant la valider.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Échec de la réservation : ' . $e->getMessage());
        }
    }
}
