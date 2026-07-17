@extends('admin.layouts.app')

@section('title', 'Demandes de Retraits')
@section('subtitle', 'Validez et traitez les virements de gains demandés par les prestataires.')

@section('styles')
<style>
    /* Details tag for inline action dropdown */
    details.treatment-details {
        margin-top: 0.5rem;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid var(--panel-border);
        border-radius: 12px;
        padding: 0.75rem 1rem;
        text-align: left;
    }

    details.treatment-details summary {
        list-style: none;
        cursor: pointer;
        font-weight: 600;
        color: #00F2FE;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        outline: none;
    }

    details.treatment-details summary::-webkit-details-marker {
        display: none;
    }

    .treatment-form {
        margin-top: 1rem;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        animation: slideDown 0.3s ease forwards;
    }

    .bank-details-box {
        background: rgba(0, 0, 0, 0.2);
        border-radius: 10px;
        padding: 1rem;
        border: 1px solid rgba(255, 255, 255, 0.03);
        margin-bottom: 0.5rem;
        font-family: monospace;
        font-size: 0.9rem;
    }
</style>
@endsection

@section('content')

    <!-- Demandes en attente -->
    <div class="card">
        <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fa-solid fa-hand-holding-dollar" style="color: #F59E0B;"></i>
            Demandes de retraits en attente
            <span class="badge badge-warning" style="margin-left: 0.5rem;">{{ $retraitsEnAttente->count() }}</span>
        </h2>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Prestataire</th>
                        <th>Méthode</th>
                        <th>Montant Brut</th>
                        <th>Frais</th>
                        <th>Montant Net</th>
                        <th>Date demande</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($retraitsEnAttente as $retrait)
                        <tr>
                            <td>
                                <div style="font-weight: 600;">{{ $retrait->prestataire->prenom }} {{ $retrait->prestataire->nom }}</div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $retrait->prestataire->email }}</div>
                            </td>
                            <td>
                                <span class="badge badge-info">
                                    {{ strtoupper($retrait->methode) }}
                                </span>
                            </td>
                            <td style="font-weight: 500;">{{ number_format($retrait->montant, 2, ',', ' ') }} €</td>
                            <td style="color: var(--accent-pink);">{{ number_format($retrait->frais, 2, ',', ' ') }} €</td>
                            <td style="font-weight: 700; color: var(--accent-green);">{{ number_format($retrait->montant_net, 2, ',', ' ') }} €</td>
                            <td>{{ $retrait->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-right">
                                
                                <details class="treatment-details">
                                    <summary>
                                        <i class="fa-solid fa-gears"></i> Traiter la demande
                                    </summary>
                                    
                                    <div class="treatment-form">
                                        <!-- Coordonnées bancaires déchiffrées automatiquement par le cast encrypted:array -->
                                        <div class="bank-details-box">
                                            <strong>Coordonnées de virement :</strong><br>
                                            @if(is_array($retrait->coordonnees_bancaires))
                                                @foreach($retrait->coordonnees_bancaires as $cle => $valeur)
                                                    <span style="color: var(--text-muted);">{{ ucfirst($cle) }}:</span> {{ $valeur }}<br>
                                                @endforeach
                                            @else
                                                {{ $retrait->coordonnees_bancaires }}
                                            @endif
                                        </div>

                                        <form action="{{ route('admin.retraits.traiter', $retrait->id) }}" method="POST">
                                            @csrf
                                            
                                            <div class="form-group">
                                                <label for="notes_admin_{{ $retrait->id }}">Notes administratives / Référence virement</label>
                                                <input type="text" name="notes_admin" id="notes_admin_{{ $retrait->id }}" class="form-control" placeholder="Ex: Virement exécuté le 17/07. Réf #98725" required>
                                            </div>

                                            <div class="flex-gap-2" style="margin-top: 0.5rem; justify-content: flex-end;">
                                                <button type="submit" name="action" value="rejeter" class="btn btn-danger btn-sm">
                                                    <i class="fa-solid fa-ban"></i> Refuser & Rembourser
                                                </button>
                                                <button type="submit" name="action" value="valider" class="btn btn-primary btn-sm">
                                                    <i class="fa-solid fa-circle-check"></i> Confirmer le virement
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </details>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 2rem 0;">
                                Aucune demande de retrait en attente.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Historique des retraits traités -->
    <div class="card" style="margin-top: 2rem;">
        <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fa-solid fa-clock-rotate-left" style="color: #00F2FE;"></i>
            Historique des transferts
        </h2>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Prestataire</th>
                        <th>Méthode</th>
                        <th>Montant Net</th>
                        <th>Statut</th>
                        <th>Traité par</th>
                        <th>Notes / Réf</th>
                        <th>Date de traitement</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($retraitsHistorique as $retrait)
                        <tr>
                            <td>
                                <div style="font-weight: 600;">{{ $retrait->prestataire->prenom }} {{ $retrait->prestataire->nom }}</div>
                            </td>
                            <td>
                                <span class="badge badge-secondary">{{ strtoupper($retrait->methode) }}</span>
                            </td>
                            <td style="font-weight: 600;">{{ number_format($retrait->montant_net, 2, ',', ' ') }} €</td>
                            <td>
                                <span class="badge @if($retrait->statut === 'effectue') badge-success @else badge-danger @endif">
                                    {{ $retrait->statut === 'effectue' ? 'effectué' : 'échoué' }}
                                </span>
                            </td>
                            <td>
                                @if($retrait->administrateur)
                                    {{ $retrait->administrateur->prenom }} {{ $retrait->administrateur->nom }}
                                @else
                                    Système
                                @endif
                            </td>
                            <td style="font-size: 0.9rem; max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ $retrait->notes_admin ?? 'Aucune note' }}
                            </td>
                            <td>{{ $retrait->traite_le ? $retrait->traite_le->format('d/m/Y H:i') : $retrait->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 2rem 0;">
                                Aucun historique de retrait.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 1.5rem;">
            {{ $retraitsHistorique->links() }}
        </div>
    </div>

@endsection
