<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Tableau de Bord - ServicePro</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bg-primary: #060813;
            --bg-secondary: #0c0f24;
            --panel-bg: rgba(15, 22, 42, 0.65);
            --panel-border: rgba(255, 255, 255, 0.08);
            --accent-glow: linear-gradient(135deg, #00F2FE 0%, #4FACFE 100%);
            --text-primary: #F3F4F6;
            --text-muted: #9CA3AF;
            --accent-cyan: #00F2FE;
            --accent-green: #10B981;
            --accent-pink: #F43F5E;
            --accent-purple: #8B5CF6;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            padding-top: 100px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* Ambient Lights */
        .ambient-glow {
            position: fixed;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 242, 254, 0.08) 0%, rgba(79, 172, 254, 0) 70%);
            filter: blur(120px);
            pointer-events: none;
            z-index: -1;
        }
        .glow-1 { top: -100px; right: -100px; }
        .glow-2 { bottom: -100px; left: -100px; background: radial-gradient(circle, rgba(139, 92, 246, 0.06) 0%, rgba(139, 92, 246, 0) 70%); }

        /* Header Navigation */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: rgba(6, 8, 19, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--panel-border);
            z-index: 1000;
        }

        .nav-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 80px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }

        .logo-icon {
            width: 34px;
            height: 34px;
            background: var(--accent-glow);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-icon i {
            color: #fff;
            font-size: 1.1rem;
        }

        .logo-text {
            font-size: 1.35rem;
            font-weight: 800;
            background: var(--accent-glow);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .user-nav-box {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .user-profile-badge {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--panel-border);
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .user-avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--accent-glow);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #fff;
            font-size: 0.75rem;
        }

        .btn-auth-action {
            background: none;
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #F87171;
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-auth-action:hover {
            background: #EF4444;
            color: #fff;
        }

        /* Dashboard Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }

        .stat-card {
            background: var(--panel-bg);
            border: 1px solid var(--panel-border);
            border-radius: 20px;
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-val {
            font-size: 1.75rem;
            font-weight: 800;
            margin-top: 0.25rem;
        }

        .stat-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        /* Tab Layout */
        .dashboard-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            margin-bottom: 4rem;
            align-items: start;
        }

        @media (max-width: 900px) {
            .dashboard-layout {
                grid-template-columns: 1fr;
            }
        }

        .card {
            background: var(--panel-bg);
            border: 1px solid var(--panel-border);
            border-radius: 24px;
            padding: 2.25rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            margin-bottom: 2rem;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            padding-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Forms */
        .form-group {
            margin-bottom: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
        }

        .form-input {
            width: 100%;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--panel-border);
            border-radius: 12px;
            padding: 0.75rem 1rem;
            color: #fff;
            font-family: inherit;
            font-size: 0.9rem;
        }

        .form-input:focus {
            outline: none;
            border-color: #00F2FE;
        }

        .btn-submit {
            width: 100%;
            background: var(--accent-glow);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 0.85rem;
            font-family: inherit;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0, 242, 254, 0.2);
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            box-shadow: 0 6px 20px rgba(0, 242, 254, 0.35);
            transform: translateY(-1px);
        }

        /* Banner alerts */
        .banner {
            padding: 1rem;
            border-radius: 14px;
            font-size: 0.9rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .banner-danger { background: rgba(244, 63, 94, 0.08); border: 1px solid rgba(244, 63, 94, 0.15); color: #FB7185; }
        .banner-success { background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.15); color: #34D399; }

        /* Tables & Lists */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        th {
            text-align: left;
            padding: 0.75rem 1rem;
            font-weight: 600;
            color: var(--text-muted);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            text-transform: uppercase;
            font-size: 0.75rem;
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            vertical-align: middle;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .badge-attente { background: rgba(251, 191, 36, 0.08); color: #FBBF24; border: 1px solid rgba(251, 191, 36, 0.15); }
        .badge-confirmee { background: rgba(59, 130, 246, 0.08); color: #60A5FA; border: 1px solid rgba(59, 130, 246, 0.15); }
        .badge-encours { background: rgba(139, 92, 246, 0.08); color: #A78BFA; border: 1px solid rgba(139, 92, 246, 0.15); }
        .badge-terminee { background: rgba(16, 185, 129, 0.08); color: #34D399; border: 1px solid rgba(16, 185, 129, 0.15); }
        .badge-validee { background: rgba(16, 185, 129, 0.15); color: #10B981; border: 1px solid rgba(16, 185, 129, 0.3); }
        .badge-annulee { background: rgba(244, 63, 94, 0.08); color: #FB7185; border: 1px solid rgba(244, 63, 94, 0.15); }

        .btn-action-small {
            background: none;
            border: 1px solid var(--panel-border);
            color: #fff;
            padding: 0.35rem 0.75rem;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .btn-action-small:hover {
            background: #fff;
            color: var(--bg-primary);
        }

        .btn-action-success {
            border-color: rgba(16, 185, 129, 0.2);
            color: #34D399;
        }
        .btn-action-success:hover {
            background: #10B981;
            color: #fff;
        }

        .btn-action-danger {
            border-color: rgba(244, 63, 94, 0.2);
            color: #FB7185;
        }
        .btn-action-danger:hover {
            background: #F43F5E;
            color: #fff;
        }

        .stripe-card-input-simulation {
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid var(--panel-border);
            border-radius: 12px;
            padding: 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-bottom: 1.25rem;
        }
    </style>
</head>
<body>

    <div class="ambient-glow glow-1"></div>
    <div class="ambient-glow glow-2"></div>

    <!-- Header -->
    <header>
        <div class="container nav-wrapper">
            <a href="/" class="logo">
                <div class="logo-icon">
                    <i class="fa-solid fa-gem"></i>
                </div>
                <span class="logo-text">ServicePro</span>
            </a>
            
            <div class="user-nav-box">
                <a href="{{ route('prestataires.index') }}"  class="user-profile-badge" style="text-decoration: none; color: inherit;">Annuaire</a>
                
                <div class="user-profile-badge">
                    <div class="user-avatar">
                        {{ substr($user->prenom, 0, 1) }}
                    </div>
                    <span>{{ $user->prenom }} ({{ ucfirst($user->type->value) }})</span>
                </div>
                
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-auth-action">Déconnexion</button>
                </form>
            </div>
        </div>
    </header>

    <div class="container">

        @if(session('success'))
            <div class="banner banner-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="banner banner-danger">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Welcome title -->
        <h1 style="font-size: 2.25rem; font-weight: 800; letter-spacing: -1px; margin-bottom: 0.5rem;">
            Bonjour, {{ $user->prenom }} !
        </h1>
        <p style="color: var(--text-muted); font-size: 1rem; margin-bottom: 2.5rem;">
            Rôle : <strong style="color: var(--accent-cyan);">{{ strtoupper($user->type->value) }}</strong> • Gérez vos réservations et vos finances en toute simplicité.
        </p>

        <!-- Stats Grid -->
        <div class="stats-grid">
            
            <div class="stat-card">
                <div>
                    <div class="stat-label">Solde Disponible</div>
                    <div class="stat-val" style="color: var(--accent-green);">{{ number_format($portefeuille->solde_disponible, 2, ',', ' ') }} €</div>
                </div>
                <div class="stat-icon" style="background: rgba(16, 185, 129, 0.08); color: #34D399;">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <div class="stat-label">Fonds en Escrow</div>
                    <div class="stat-val" style="color: var(--accent-purple);">{{ number_format($portefeuille->solde_en_attente, 2, ',', ' ') }} €</div>
                </div>
                <div class="stat-icon" style="background: rgba(139, 92, 246, 0.08); color: #A78BFA;">
                    <i class="fa-solid fa-lock"></i>
                </div>
            </div>

            <div class="stat-card">
                <div>
                    <div class="stat-label">Total Transactions</div>
                    <div class="stat-val">{{ $transactions->count() }}</div>
                </div>
                <div class="stat-icon" style="background: rgba(255, 255, 255, 0.03); color: var(--text-muted);">
                    <i class="fa-solid fa-list-check"></i>
                </div>
            </div>

        </div>

        <!-- Dashboard Layout -->
        <div class="dashboard-layout">
            
            <!-- Left Side: Reservations & Actions -->
            <div>
                
                <!-- Reservations Card -->
                <div class="card">
                    <h2 class="card-title">
                        <i class="fa-solid fa-calendar-check" style="color: var(--accent-cyan);"></i>
                        Mes Réservations / Missions
                    </h2>

                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    @if($user->type->value === 'client')
                                        <th>Prestataire</th>
                                    @else
                                        <th>Client</th>
                                    @endif
                                    <th>Service</th>
                                    <th>Planifié Le</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reservations as $res)
                                    <tr>
                                        @if($user->type->value === 'client')
                                            <td>
                                                <strong>{{ $res->service->prestataire->prenom }} {{ $res->service->prestataire->nom }}</strong>
                                            </td>
                                        @else
                                            <td>
                                                <strong>{{ $res->client->prenom }} {{ $res->client->nom }}</strong>
                                            </td>
                                        @endif
                                        <td>{{ $res->service->titre }}</td>
                                        <td>{{ $res->planifie_le->format('d/m/Y H:i') }}</td>
                                        <td style="font-weight: 700; color: var(--accent-green);">{{ number_format($res->montant_total, 2, ',', ' ') }} €</td>
                                        <td>
                                            @switch($res->statut->value)
                                                @case('en_attente')
                                                    <span class="badge badge-attente">En attente</span>
                                                    @break
                                                @case('confirmee')
                                                    <span class="badge badge-confirmee">Confirmée</span>
                                                    @break
                                                @case('en_cours')
                                                    <span class="badge badge-encours">En cours</span>
                                                    @break
                                                @case('terminee')
                                                    <span class="badge badge-terminee">Terminée</span>
                                                    @break
                                                @case('validee')
                                                    <span class="badge badge-validee">Validée</span>
                                                    @break
                                                @case('annulee')
                                                    <span class="badge badge-annulee">Annulée</span>
                                                    @break
                                            @endswitch
                                        </td>
                                        <td>
                                            @if($user->type->value === 'client')
                                                <!-- Actions Client -->
                                                @if($res->statut->value === 'terminee')
                                                    <form action="{{ route('dashboard.reservations.action', [$res->id, 'valider_client']) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        <button type="submit" class="btn-action-small btn-action-success">
                                                            <i class="fa-solid fa-circle-check"></i>
                                                            Valider (Libérer Escrow)
                                                        </button>
                                                    </form>
                                                @else
                                                    <span style="font-size: 0.8rem; color: var(--text-muted);">Aucune action requise</span>
                                                @endif
                                            @else
                                                <!-- Actions Prestataire -->
                                                @if($res->statut->value === 'en_attente')
                                                    <div style="display: flex; gap: 0.5rem;">
                                                        <form action="{{ route('dashboard.reservations.action', [$res->id, 'accepter']) }}" method="POST" style="display: inline;">
                                                            @csrf
                                                            <button type="submit" class="btn-action-small btn-action-success">Accepter</button>
                                                        </form>
                                                        <form action="{{ route('dashboard.reservations.action', [$res->id, 'refuser']) }}" method="POST" style="display: inline;">
                                                            @csrf
                                                            <button type="submit" class="btn-action-small btn-action-danger">Refuser</button>
                                                        </form>
                                                    </div>
                                                @elseif($res->statut->value === 'confirmee')
                                                    <form action="{{ route('dashboard.reservations.action', [$res->id, 'debuter']) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        <button type="submit" class="btn-action-small btn-action-success">Débuter le service</button>
                                                    </form>
                                                @elseif($res->statut->value === 'en_cours')
                                                    <form action="{{ route('dashboard.reservations.action', [$res->id, 'terminer']) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        <button type="submit" class="btn-action-small btn-action-success">Déclarer terminé</button>
                                                    </form>
                                                @else
                                                    <span style="font-size: 0.8rem; color: var(--text-muted);">Aucune action requise</span>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 3rem 1rem;">
                                            Aucune réservation enregistrée.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Transaction History Card -->
                <div class="card">
                    <h2 class="card-title">
                        <i class="fa-solid fa-list-check" style="color: var(--accent-cyan);"></i>
                        Historique des mouvements financiers
                    </h2>

                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th>Type</th>
                                    <th>Catégorie</th>
                                    <th>Montant</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $t)
                                    <tr>
                                        <td>{{ $t->description }}</td>
                                        <td>
                                            @if($t->type === 'credit')
                                                <span style="color: var(--accent-green); font-weight: bold;">+ Crédit</span>
                                            @else
                                                <span style="color: var(--accent-pink); font-weight: bold;">- Débit</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span style="font-size: 0.8rem; background: rgba(255,255,255,0.03); border: 1px solid var(--panel-border); padding: 0.2rem 0.5rem; border-radius: 6px;">
                                                {{ $t->categorie }}
                                            </span>
                                        </td>
                                        <td style="font-weight: 700; @if($t->type === 'credit') color: var(--accent-green) @else color: var(--accent-pink) @endif">
                                            @if($t->type === 'credit') + @else - @endif {{ number_format($t->montant, 2, ',', ' ') }} €
                                        </td>
                                        <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 2rem 1rem;">
                                            Aucun mouvement financier sur votre portefeuille.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- Right Side: Wallet Action Panels -->
            <div>
                
                @if($user->type->value === 'client')
                    <!-- Recharge Wallet Form (Clients only) -->
                    <div class="card" style="z-index: 1;">
                        <h2 class="card-title">
                            <i class="fa-solid fa-plus" style="color: var(--accent-green);"></i>
                            Recharger mon compte
                        </h2>

                        <form action="{{ route('dashboard.recharger') }}" method="POST">
                            @csrf
                            
                            <div class="form-group">
                                <label class="form-label" for="montant">Montant à recharger (€)</label>
                                <input type="number" name="montant" id="montant" class="form-input" min="5" max="5000" placeholder="50.00" required>
                            </div>

                            <!-- Stripe Simulated Inputs -->
                            <div class="form-group">
                                <label class="form-label">Coordonnées Carte (Simulation Stripe Elements)</label>
                                <div class="stripe-card-input-simulation">
                                    <div style="position: relative;">
                                        <input type="text" name="numero_carte" class="form-input" placeholder="4242 4242 4242 4242" style="padding-left: 2.5rem;" required>
                                        <i class="fa-solid fa-credit-card" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                                    </div>
                                    <div style="display: flex; gap: 0.5rem;">
                                        <input type="text" placeholder="MM/YY" class="form-input" style="flex: 2;" required>
                                        <input type="text" placeholder="CVC" class="form-input" style="flex: 1;" required>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn-submit" style="background: linear-gradient(135deg, #10B981 0%, #059669 100%); box-shadow: 0 4px 15px rgba(16, 185, 129, 0.25);">
                                Confirmer la recharge (Simulation)
                            </button>
                        </form>
                    </div>
                @else
                    <!-- Withdrawal Wallet Form (Prestataires only) -->
                    <div class="card" style="z-index: 1;">
                        <h2 class="card-title">
                            <i class="fa-solid fa-reply" style="color: var(--accent-pink);"></i>
                            Retirer mes gains
                        </h2>

                        <form action="{{ route('dashboard.retirer') }}" method="POST">
                            @csrf
                            
                            <div class="form-group">
                                <label class="form-label" for="montant">Montant à retirer (€)</label>
                                <input type="number" name="montant" id="montant" class="form-input" min="20" placeholder="100.00" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="methode">Mode de retrait</label>
                                <select name="methode" id="methode" class="form-input" required>
                                    <option value="virement_bancaire">Virement bancaire (IBAN)</option>
                                    <option value="paypal">Compte PayPal</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="coordonnees">Coordonnées de paiement (IBAN / Email PayPal)</label>
                                <textarea name="coordonnees" id="coordonnees" class="form-input" rows="3" placeholder="FR76 3000 6000 0000 1234 5678 901..." required></textarea>
                            </div>

                            <button type="submit" class="btn-submit" style="background: linear-gradient(135deg, #F43F5E 0%, #BE123C 100%); box-shadow: 0 4px 15px rgba(244, 63, 94, 0.25);">
                                Demander le virement
                            </button>
                        </form>
                    </div>
                @endif

            </div>

        </div>
    </div>

</body>
</html>
