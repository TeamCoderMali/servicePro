@extends('admin.layouts.app')

@section('title', 'Gestion des Utilisateurs')
@section('subtitle', 'Gérez les comptes des clients, prestataires et administrateurs de la plateforme.')

@section('styles')
<style>
    /* Filter Bar style */
    .filter-bar {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
        align-items: flex-end;
    }

    .filter-bar form {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        width: 100%;
    }

    .filter-item {
        flex: 1;
        min-width: 200px;
    }

    .filter-item.button-item {
        flex: 0;
        min-width: auto;
    }
</style>
@endsection

@section('content')

    <!-- Filtres de recherche -->
    <div class="card">
        <div class="filter-bar">
            <form action="{{ route('admin.utilisateurs.index') }}" method="GET">
                
                <!-- Recherche libre -->
                <div class="filter-item">
                    <label for="q" class="form-label" style="margin-bottom: 0.25rem;">Rechercher un membre</label>
                    <input type="text" name="q" id="q" class="form-control" placeholder="Nom, prénom ou email..." value="{{ request('q') }}">
                </div>

                <!-- Rôle / Type -->
                <div class="filter-item">
                    <label for="type" class="form-label" style="margin-bottom: 0.25rem;">Type de compte</label>
                    <select name="type" id="type" class="form-control">
                        <option value="">Tous les types</option>
                        <option value="client" {{ request('type') === 'client' ? 'selected' : '' }}>Client</option>
                        <option value="prestataire" {{ request('type') === 'prestataire' ? 'selected' : '' }}>Prestataire</option>
                        <option value="admin" {{ request('type') === 'admin' ? 'selected' : '' }}>Administrateur</option>
                        <option value="super_admin" {{ request('type') === 'super_admin' ? 'selected' : '' }}>Super Administrateur</option>
                    </select>
                </div>

                <!-- Statut -->
                <div class="filter-item">
                    <label for="statut" class="form-label" style="margin-bottom: 0.25rem;">Statut</label>
                    <select name="statut" id="statut" class="form-control">
                        <option value="">Tous les statuts</option>
                        <option value="actif" {{ request('statut') === 'actif' ? 'selected' : '' }}>Actif</option>
                        <option value="suspendu" {{ request('statut') === 'suspendu' ? 'selected' : '' }}>Suspendu</option>
                        <option value="banni" {{ request('statut') === 'banni' ? 'selected' : '' }}>Banni</option>
                    </select>
                </div>

                <!-- Boutons d'action -->
                <div class="filter-item button-item" style="display: flex; gap: 0.5rem;">
                    <a href="{{ route('admin.utilisateurs.index') }}" class="btn btn-secondary" style="height: 43px; padding: 0 1rem; display: inline-flex; align-items: center;">Réinitialiser</a>
                    <button type="submit" class="btn btn-primary" style="height: 43px;">Filtrer</button>
                </div>

            </form>
        </div>
    </div>

    <!-- Table des utilisateurs -->
    <div class="card" style="margin-top: 1.5rem;">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Identité</th>
                        <th>Type</th>
                        <th>Statut</th>
                        <th>Date d'inscription</th>
                        <th class="text-right">Actions de modération</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($utilisateurs as $user)
                        <tr>
                            <td>
                                <div style="font-weight: 600;">{{ $user->prenom }} {{ $user->nom }}</div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $user->email }}</div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $user->telephone ?? 'Pas de téléphone' }}</div>
                            </td>
                            <td>
                                <span class="badge 
                                    @if($user->type->value === 'client') badge-info 
                                    @elseif($user->type->value === 'prestataire') badge-success 
                                    @else badge-warning @endif">
                                    {{ $user->type->value }}
                                </span>
                            </td>
                            <td>
                                <span class="badge 
                                    @if($user->statut->value === 'actif') badge-success 
                                    @elseif($user->statut->value === 'suspendu') badge-warning 
                                    @else badge-danger @endif">
                                    {{ $user->statut->value }}
                                </span>
                            </td>
                            <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-right">
                                
                                @if($user->id !== auth('web')->id())
                                    <form action="{{ route('admin.utilisateurs.statut', $user->id) }}" method="POST" style="display: inline-flex; gap: 0.5rem; justify-content: flex-end; align-items: center;">
                                        @csrf
                                        
                                        <select name="statut" class="form-control" style="padding: 0.4rem 0.8rem; border-radius: 8px; font-size: 0.85rem;" onchange="this.form.submit()">
                                            <option value="actif" {{ $user->statut->value === 'actif' ? 'selected' : '' }}>Actif</option>
                                            <option value="suspendu" {{ $user->statut->value === 'suspendu' ? 'selected' : '' }}>Suspendre</option>
                                            <option value="banni" {{ $user->statut->value === 'banni' ? 'selected' : '' }}>Bannir</option>
                                        </select>
                                    </form>
                                @else
                                    <span style="font-size: 0.85rem; color: var(--text-muted); font-style: italic;">Votre compte</span>
                                @endif

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 2rem 0;">Aucun utilisateur trouvé correspondant à ces filtres.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 1.5rem;">
            {{ $utilisateurs->appends(request()->query())->links() }}
        </div>
    </div>

@endsection
