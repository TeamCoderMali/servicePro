@extends('admin.layouts.app')

@section('title', 'Tableau de bord')
@section('subtitle', 'Aperçu global des activités et de la santé de la plateforme.')

@section('styles')
<style>
    /* Premium Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.5rem;
    }

    .stat-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }

    .stat-card::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: var(--accent-glow);
        opacity: 0.7;
    }

    .stat-info {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .stat-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        letter-spacing: -1px;
    }

    .stat-icon {
        width: 54px;
        height: 54px;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--panel-border);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: #00F2FE;
        transition: all 0.3s ease;
    }

    .stat-card:hover .stat-icon {
        background: var(--accent-glow);
        color: #fff;
        box-shadow: 0 0 15px rgba(0, 242, 254, 0.3);
    }

    /* Warning/Alert queues */
    .queues-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 1.5rem;
        margin-top: 1rem;
    }

    .queue-card {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        border-left: 4px solid var(--accent-pink);
    }

    .queue-card.queue-warning {
        border-left-color: #F59E0B;
    }

    .queue-icon {
        font-size: 2rem;
        color: var(--accent-pink);
    }

    .queue-warning .queue-icon {
        color: #F59E0B;
    }

    .queue-details {
        flex-grow: 1;
    }

    .queue-details h3 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .queue-details p {
        font-size: 0.85rem;
        color: var(--text-muted);
    }

    /* Activity section layout */
    .activity-section {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
    }

    @media (max-width: 1024px) {
        .activity-section {
            grid-template-columns: 1fr;
        }
    }

    .activity-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.25rem;
    }

    .activity-header h2 {
        font-size: 1.25rem;
        font-weight: 700;
    }

    /* List styling */
    .user-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .user-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 0.75rem 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.03);
    }

    .user-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .user-initials {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--panel-border);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .user-details {
        display: flex;
        flex-direction: column;
        gap: 0.15rem;
    }

    .user-fullname {
        font-size: 0.95rem;
        font-weight: 600;
    }

    .user-email {
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    .user-role-badge {
        margin-left: auto;
    }
</style>
@section('content')

    <!-- Grid de Statistiques Globale -->
    <div class="stats-grid">
        
        <!-- Volume Total -->
        <div class="card stat-card">
            <div class="stat-info">
                <span class="stat-label">Volume total (validé)</span>
                <span class="stat-value">{{ number_format($volumeTotal, 2, ',', ' ') }} €</span>
            </div>
            <div class="stat-icon">
                <i class="fa-solid fa-wallet"></i>
            </div>
        </div>

        <!-- Commissions plateforme -->
        <div class="card stat-card">
            <div class="stat-info">
                <span class="stat-label">Commissions perçues</span>
                <span class="stat-value">{{ number_format($commissionTotale, 2, ',', ' ') }} €</span>
            </div>
            <div class="stat-icon">
                <i class="fa-solid fa-chart-line"></i>
            </div>
        </div>

        <!-- Clients -->
        <div class="card stat-card">
            <div class="stat-info">
                <span class="stat-label">Clients Inscrits</span>
                <span class="stat-value">{{ $clientsCount }}</span>
            </div>
            <div class="stat-icon">
                <i class="fa-solid fa-user-tie"></i>
            </div>
        </div>

        <!-- Prestataires actifs -->
        <div class="card stat-card">
            <div class="stat-info">
                <span class="stat-label">Prestataires agréés</span>
                <span class="stat-value">{{ $prestatairesActifs }}</span>
            </div>
            <div class="stat-icon">
                <i class="fa-solid fa-user-shield"></i>
            </div>
        </div>

    </div>

    <!-- Alertes Tâches en attente -->
    @if($kycPendant > 0 || $retraitPendant > 0)
        <div class="queues-grid">
            
            @if($kycPendant > 0)
                <div class="card queue-card">
                    <div class="queue-icon">
                        <i class="fa-solid fa-passport"></i>
                    </div>
                    <div class="queue-details">
                        <h3>Vérification d'identité (KYC)</h3>
                        <p>{{ $kycPendant }} dossier(s) prestataire en attente d'approbation administrative.</p>
                    </div>
                    <a href="{{ route('admin.kyc.index') }}" class="btn btn-primary btn-sm">Examiner</a>
                </div>
            @endif

            @if($retraitPendant > 0)
                <div class="card queue-card queue-warning">
                    <div class="queue-icon">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                    </div>
                    <div class="queue-details">
                        <h3>Demandes de virement bancaire</h3>
                        <p>{{ $retraitPendant }} virement(s) de gains prestataire en attente de traitement.</p>
                    </div>
                    <a href="{{ route('admin.retraits.index') }}" class="btn btn-primary btn-sm">Traiter</a>
                </div>
            @endif

        </div>
    @endif

    <!-- Sections d'activités récentes -->
    <div class="activity-section">
        
        <!-- Tableau des Réservations Récentes -->
        <div class="card">
            <div class="activity-header">
                <h2>Réservations Récentes</h2>
                <a href="#" class="btn btn-secondary btn-sm" style="display:none;">Tout voir</a>
            </div>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Prestataire</th>
                            <th>Service</th>
                            <th>Montant</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservationsRecentes as $res)
                            <tr>
                                <td style="font-family: monospace; font-size: 0.85rem;">{{ substr($res->id, 0, 8) }}...</td>
                                <td>{{ $res->client->prenom }} {{ $res->client->nom }}</td>
                                <td>{{ $res->prestataire->prenom }} {{ $res->prestataire->nom }}</td>
                                <td>{{ $res->service->titre ?? 'Service supprimé' }}</td>
                                <td style="font-weight: 600;">{{ number_format($res->montant_total, 2, ',', ' ') }} €</td>
                                <td>
                                    <span class="badge 
                                        @if($res->statut->value === 'valide' || $res->statut->value === 'termine') badge-success
                                        @elseif($res->statut->value === 'confirme' || $res->statut->value === 'en_cours') badge-info
                                        @elseif($res->statut->value === 'en_attente') badge-warning
                                        @else badge-danger @endif">
                                        {{ $res->statut->value }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; color: var(--text-muted);">Aucune réservation enregistrée pour le moment.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Inscriptions Récentes -->
        <div class="card">
            <div class="activity-header">
                <h2>Derniers Membres</h2>
            </div>
            
            <div class="user-list">
                @forelse($inscriptionsRecentes as $user)
                    <div class="user-item">
                        <div class="user-initials">
                            {{ substr($user->prenom, 0, 1) }}{{ substr($user->nom, 0, 1) }}
                        </div>
                        <div class="user-details">
                            <span class="user-fullname">{{ $user->prenom }} {{ $user->nom }}</span>
                            <span class="user-email">{{ $user->email }}</span>
                        </div>
                        <div class="user-role-badge">
                            <span class="badge @if($user->type->value === 'client') badge-info @elseif($user->type->value === 'prestataire') badge-success @else badge-warning @endif">
                                {{ $user->type->value }}
                            </span>
                        </div>
                    </div>
                @empty
                    <p style="text-align: center; color: var(--text-muted); padding: 1rem 0;">Aucune inscription récente.</p>
                @endforelse
            </div>
        </div>

    </div>

@endsection
