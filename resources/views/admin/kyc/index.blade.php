@extends('admin.layouts.app')

@section('title', 'Vérifications d\'identité (KYC)')
@section('subtitle', 'Validez les compétences et identités des prestataires pour maintenir la confiance sur la plateforme.')

@section('content')

    <!-- Dossiers en attente de traitement -->
    <div class="card">
        <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fa-solid fa-hourglass-half" style="color: #F59E0B;"></i>
            Dossiers en attente d'approbation
            <span class="badge badge-warning" style="margin-left: 0.5rem;">{{ $dossiersEnAttente->count() }}</span>
        </h2>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nom du Prestataire</th>
                        <th>Ville / Pays</th>
                        <th>Expérience</th>
                        <th>Soumis le</th>
                        <th class="text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dossiersEnAttente as $dossier)
                        <tr>
                            <td>
                                <div style="font-weight: 600;">{{ $dossier->utilisateur->prenom }} {{ $dossier->utilisateur->nom }}</div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $dossier->utilisateur->email }}</div>
                            </td>
                            <td>{{ $dossier->ville ?? 'N/A' }} ({{ $dossier->pays ?? 'N/A' }})</td>
                            <td>{{ $dossier->annees_experience }} ans</td>
                            <td>{{ $dossier->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-right">
                                <a href="{{ route('admin.kyc.show', $dossier->id) }}" class="btn btn-primary btn-sm">
                                    <i class="fa-solid fa-file-signature"></i>
                                    Examiner
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 2rem 0;">
                                Aucun dossier KYC en attente de vérification. Félicitations !
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Historique des dossiers traités -->
    <div class="card" style="margin-top: 2rem;">
        <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem;">
            <i class="fa-solid fa-clock-rotate-left" style="color: #00F2FE;"></i>
            Historique des vérifications
        </h2>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Prestataire</th>
                        <th>Statut</th>
                        <th>Vérifié par</th>
                        <th>Date de traitement</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dossiersTraites as $dossier)
                        <tr>
                            <td>
                                <div style="font-weight: 600;">{{ $dossier->utilisateur->prenom }} {{ $dossier->utilisateur->nom }}</div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $dossier->utilisateur->email }}</div>
                            </td>
                            <td>
                                <span class="badge @if($dossier->statut_kyc->value === 'approuve') badge-success @else badge-danger @endif">
                                    {{ $dossier->statut_kyc->value }}
                                </span>
                            </td>
                            <td>
                                @if($dossier->kycVerificateur)
                                    {{ $dossier->kycVerificateur->prenom }} {{ $dossier->kycVerificateur->nom }}
                                @else
                                    Automatique / Système
                                @endif
                            </td>
                            <td>{{ $dossier->kyc_verifie_le ? $dossier->kyc_verifie_le->format('d/m/Y H:i') : 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 2rem 0;">
                                Aucun historique de traitement disponible.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 1.5rem;">
            {{ $dossiersTraites->links() }}
        </div>
    </div>

@endsection
