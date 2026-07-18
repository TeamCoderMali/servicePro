<?php

namespace App\Presentation\Http\Controllers\Web;

use App\Presentation\Http\Controllers\Controller;
use App\Domain\Paiement\Services\PaiementService;
use App\Domain\Paiement\Enums\TypeTransaction;
use App\Domain\Reservation\Models\Reservation;
use App\Domain\Reservation\Enums\StatutReservation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected PaiementService $paiementService
    ) {}

    /**
     * Affiche le tableau de bord personnalisé.
     */
    public function index(): View
    {
        $user = auth('web')->user();
        $portefeuille = $user->portefeuille;

        if (!$portefeuille) {
            // Initialisation si nécessaire
            $user->portefeuille()->create([
                'solde_disponible' => 0.00,
                'solde_en_attente' => 0.00,
                'total_gagne' => 0.00,
                'total_depense' => 0.00,
                'devise' => 'EUR',
            ]);
            $portefeuille = $user->fresh()->portefeuille;
        }

        // Transactions du portefeuille
        $transactions = $portefeuille->transactions()->orderBy('created_at', 'desc')->get();

        // Réservations selon le rôle
        if ($user->type->value === 'client') {
            $reservations = $user->reservationsClient()
                ->with(['service', 'service.prestataire'])
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            $reservations = $user->reservationsPrestataire()
                ->with(['service', 'client'])
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('auth.dashboard', compact('user', 'portefeuille', 'transactions', 'reservations'));
    }

    /**
     * Simulation de recharge Stripe.
     */
    public function recharger(Request $request): RedirectResponse
    {
        $request->validate([
            'montant' => ['required', 'numeric', 'min:5', 'max:5000'],
            'numero_carte' => ['required', 'string', 'min:16'],
        ]);

        $user = auth('web')->user();

        if ($user->type->value !== 'client') {
            return back()->with('error', 'Seuls les clients peuvent recharger leur compte.');
        }

        try {
            $montant = (float) $request->input('montant');
            $portefeuille = $user->portefeuille;

            // Crédite directement en base (Simule le webhook Stripe réussi)
            $portefeuille->crediterDisponible(
                $montant,
                TypeTransaction::RECHARGE_PORTEFEUILLE,
                "Recharge de portefeuille par carte bancaire (Simulation Stripe)"
            );

            return back()->with('success', "Votre portefeuille a été rechargé de " . number_format($montant, 2, ',', ' ') . " € avec succès ! (Simulation Stripe réussie)");
        } catch (\Exception $e) {
            return back()->with('error', "Échec de la simulation de paiement : " . $e->getMessage());
        }
    }

    /**
     * Demande de virement/retrait pour les prestataires.
     */
    public function retirer(Request $request): RedirectResponse
    {
        $request->validate([
            'montant' => ['required', 'numeric', 'min:20'],
            'methode' => ['required', 'string', 'in:virement_bancaire,paypal'],
            'coordonnees' => ['required', 'string', 'min:10'],
        ]);

        $user = auth('web')->user();

        if ($user->type->value !== 'prestataire') {
            return back()->with('error', 'Seuls les prestataires peuvent demander des retraits.');
        }

        try {
            $montant = (float) $request->input('montant');
            $this->paiementService->demanderRetrait(
                $user->id,
                $montant,
                $request->input('methode'),
                ['coordonnees' => $request->input('coordonnees')]
            );

            return back()->with('success', "Votre demande de retrait de " . number_format($montant, 2, ',', ' ') . " € a bien été enregistrée et est en attente de traitement.");
        } catch (\Exception $e) {
            return back()->with('error', "Échec de la demande de retrait : " . $e->getMessage());
        }
    }

    /**
     * Actions sur le statut d'une réservation (Accepter, Débuter, Terminer, Valider).
     */
    public function modifierReservation(Request $request, string $id, string $action): RedirectResponse
    {
        $user = auth('web')->user();
        $reservation = Reservation::findOrFail($id);

        try {
            // Sécurité de base
            if ($user->type->value === 'client' && $reservation->client_id !== $user->id) {
                return back()->with('error', 'Action non autorisée sur cette réservation.');
            }
            if ($user->type->value === 'prestataire' && $reservation->prestataire_id !== $user->id) {
                return back()->with('error', 'Action non autorisée sur cette réservation.');
            }

            switch ($action) {
                case 'accepter':
                    if ($reservation->statut !== StatutReservation::EN_ATTENTE) {
                        return back()->with('error', 'Cette réservation ne peut plus être acceptée.');
                    }
                    $reservation->update(['statut' => StatutReservation::CONFIRME->value]);
                    $msg = 'Prestation acceptée avec succès.';
                    break;

                case 'refuser':
                    if ($reservation->statut !== StatutReservation::EN_ATTENTE) {
                        return back()->with('error', 'Cette réservation ne peut plus être refusée.');
                    }
                    // Refus prestataire rembourse intégralement le client depuis l'escrow
                    $portefeuilleClient = $reservation->client->portefeuille;
                    $portefeuilleClient->rembourserDepuisEscrow(
                        $reservation->montant_total,
                        "Remboursement suite au refus de la réservation par le prestataire"
                    );
                    $reservation->update(['statut' => StatutReservation::ANNULEE->value]);
                    $msg = 'Prestation refusée et client remboursé.';
                    break;

                case 'debuter':
                    if ($reservation->statut !== StatutReservation::CONFIRMEE) {
                        return back()->with('error', 'Cette réservation ne peut pas être démarrée.');
                    }
                    $reservation->update(['statut' => StatutReservation::EN_COURS->value]);
                    $msg = 'Prestation démarrée.';
                    break;

                case 'terminer':
                    if ($reservation->statut !== StatutReservation::EN_COURS) {
                        return back()->with('error', 'Cette réservation ne peut pas être terminée.');
                    }
                    $reservation->update(['statut' => StatutReservation::TERMINEE->value]);
                    $msg = 'Prestation déclarée terminée. En attente de validation client.';
                    break;

                case 'valider_client':
                    if ($reservation->statut !== StatutReservation::TERMINEE) {
                        return back()->with('error', 'Cette réservation ne peut pas être validée.');
                    }
                    // Validation par le client libère l'escrow vers le portefeuille du prestataire !
                    $portefeuillePrestataire = $reservation->prestataire->portefeuille;
                    
                    // Calcul commission
                    $profil = $reservation->prestataire->profilPrestataire;
                    $commissionTaux = $profil ? $profil->getTauxCommissionApplicable() : 15.00;
                    $commission = round($reservation->montant_total * ($commissionTaux / 100), 2);
                    $netPrestataire = $reservation->montant_total - $commission;

                    // Libérer vers prestataire
                    $portefeuillePrestataire->retirerDeEscrow(
                        $reservation->montant_total,
                        $netPrestataire,
                        $commission,
                        "Rémunération pour prestation validée (Réf: #{$reservation->id})"
                    );

                    $reservation->update(['statut' => StatutReservation::VALIDEE->value]);
                    $msg = 'Prestation validée avec succès ! Les fonds ont été transférés au prestataire.';
                    break;

                default:
                    return back()->with('error', 'Action inconnue.');
            }

            return back()->with('success', $msg);
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }
}
