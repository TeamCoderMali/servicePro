<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prestataires de Services - ServicePro</title>
    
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
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 242, 254, 0.08) 0%, rgba(79, 172, 254, 0) 70%);
            filter: blur(100px);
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

        .btn-login {
            background: var(--accent-glow);
            border: none;
            color: #fff;
            padding: 0.5rem 1.25rem;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-login:hover {
            box-shadow: 0 0 15px rgba(0, 242, 254, 0.3);
        }

        /* Layout directory */
        .directory-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 2rem;
            margin-top: 2rem;
            margin-bottom: 4rem;
        }

        @media (max-width: 900px) {
            .directory-layout {
                grid-template-columns: 1fr;
            }
        }

        /* Filters Card */
        .filter-card {
            background: var(--panel-bg);
            border: 1px solid var(--panel-border);
            border-radius: 20px;
            padding: 1.5rem;
            position: sticky;
            top: 100px;
        }

        .filter-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
            padding-bottom: 0.5rem;
        }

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

        /* Prestataires Grid */
        .prestataires-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .prestataire-card {
            background: var(--panel-bg);
            border: 1px solid var(--panel-border);
            border-radius: 20px;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .prestataire-card:hover {
            transform: translateY(-4px);
            border-color: rgba(0, 242, 254, 0.2);
            box-shadow: 0 10px 25px rgba(0, 242, 254, 0.05);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .card-avatar {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: var(--accent-glow);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #fff;
            font-size: 1.2rem;
            box-shadow: 0 0 15px rgba(0, 242, 254, 0.2);
        }

        .card-name-box {
            display: flex;
            flex-direction: column;
            gap: 0.15rem;
        }

        .card-name {
            font-weight: 700;
            font-size: 1.05rem;
        }

        .card-city {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .card-rating {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            color: #FBBF24;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .card-bio {
            font-size: 0.9rem;
            color: var(--text-muted);
            line-height: 1.5;
            margin-bottom: 1.5rem;
            flex-grow: 1;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .card-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
            border-top: 1px solid rgba(255, 255, 255, 0.03);
            padding-top: 0.75rem;
            margin-bottom: 1.25rem;
            color: var(--text-muted);
        }

        .btn-view-profile {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            width: 100%;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--panel-border);
            color: #fff;
            text-decoration: none;
            padding: 0.65rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .btn-view-profile:hover {
            background: var(--accent-glow);
            border-color: transparent;
            box-shadow: 0 5px 15px rgba(0, 242, 254, 0.2);
            transform: translateY(-1px);
        }

        /* Success alerts */
        .alert {
            padding: 1rem;
            border-radius: 14px;
            background: rgba(16, 185, 129, 0.08);
            border: 1px solid rgba(16, 185, 129, 0.15);
            color: #34D399;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <div class="ambient-glow glow-1"></div>
    <div class="ambient-glow glow-2"></div>

    <!-- Header -->
    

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
                <a href="{{ route('dashboard') }}" class="user-profile-badge" style="text-decoration: none; color: inherit;">Tableau de bord</a>
                
                <div class="user-profile-badge">
                    <div class="user-avatar">
                        {{ substr(auth('web')->user()->prenom, 0, 1) }}
                    </div>
                    <span>{{ auth('web')->user()->prenom }} ({{ ucfirst(auth('web')->user()->type->value) }})</span>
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
            <div class="alert">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <h1 style="font-size: 2.25rem; font-weight: 800; letter-spacing: -1px; margin-bottom: 0.5rem;">Annuaire des Professionnels</h1>
        <p style="color: var(--text-muted); font-size: 1rem; margin-bottom: 2rem;">Trouvez et réservez des prestataires qualifiés évalués et vérifiés par l'administration.</p>

        <div class="directory-layout">
            
            <!-- Barre de filtrage (Gauche) -->
            <aside>
                <div class="filter-card">
                    <h2 class="filter-title">Filtres de recherche</h2>
                    
                    <form action="{{ route('prestataires.index') }}" method="GET">
                        
                        <div class="form-group">
                            <label for="q" class="form-label">Mots-clés / Nom</label>
                            <input type="text" name="q" id="q" class="form-input" placeholder="Ex: Plomberie, Paris..." value="{{ request('q') }}">
                        </div>

                        <div class="form-group">
                            <label for="categorie" class="form-label">Métier / Catégorie</label>
                            <select name="categorie" id="categorie" class="form-input">
                                <option value="">Toutes les catégories</option>
                                @foreach($categories as $parent)
                                    <optgroup label="{{ $parent->nom }}">
                                        @foreach($parent->sousCategories as $enfant)
                                            <option value="{{ $enfant->slug }}" {{ request('categorie') === $enfant->slug ? 'selected' : '' }}>
                                                {{ $enfant->nom }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="ville" class="form-label">Ville</label>
                            <select name="ville" id="ville" class="form-input">
                                <option value="">Toutes les villes</option>
                                @foreach($villes as $v)
                                    <option value="{{ $v }}" {{ request('ville') === $v ? 'selected' : '' }}>{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn-login" style="width: 100%; border: none; padding: 0.75rem; border-radius: 12px; font-weight: 700; margin-top: 1rem;">
                            Appliquer les filtres
                        </button>

                        <a href="{{ route('prestataires.index') }}" class="btn-view-profile" style="margin-top: 0.75rem; display: block; text-align: center;">
                            Réinitialiser
                        </a>

                    </form>
                </div>
            </aside>

            <!-- Grille des Prestataires (Droite) -->
            <main style="margin: 0; padding: 0; z-index: 1;">
                <div class="prestataires-grid">
                    @forelse($prestataires as $p)
                        <div class="prestataire-card">
                            
                            <div class="card-header">
                                <div class="card-avatar">
                                    {{ substr($p->utilisateur->prenom, 0, 1) }}{{ substr($p->utilisateur->nom, 0, 1) }}
                                </div>
                                <div class="card-name-box">
                                    <span class="card-name">{{ $p->utilisateur->prenom }} {{ $p->utilisateur->nom }}</span>
                                    <span class="card-city"><i class="fa-solid fa-location-dot" style="margin-right: 0.25rem;"></i> {{ $p->ville }}</span>
                                </div>
                            </div>

                            <div class="card-rating">
                                <i class="fa-solid fa-star"></i>
                                <span>{{ number_format($p->note_moyenne ?? 5.0, 1) }}</span>
                                <span style="color: var(--text-muted); font-weight: 400; font-size: 0.8rem;">({{ $p->nombre_avis ?? 0 }} avis)</span>
                            </div>

                            <p class="card-bio">
                                "{{ $p->biographie }}"
                            </p>

                            <div class="card-meta">
                                <span><i class="fa-solid fa-business-time"></i> {{ $p->annees_experience }} ans exp.</span>
                                <span style="color: var(--accent-cyan); font-weight: 600;">
                                    {{ $p->utilisateur->services->count() }} service(s)
                                </span>
                            </div>

                            <a href="{{ route('prestataires.show', $p->utilisateur_id) }}" class="btn-view-profile">
                                Voir le profil
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>

                        </div>
                    @empty
                        <div class="card" style="grid-column: span 3; text-align: center; color: var(--text-muted); padding: 4rem 1rem; border: 1px solid var(--panel-border);">
                            <i class="fa-solid fa-user-slash" style="font-size: 3rem; margin-bottom: 1.5rem; color: rgba(255,255,255,0.05);"></i>
                            <p>Aucun prestataire agréé ne correspond à vos filtres de recherche.</p>
                        </div>
                    @endforelse
                </div>

                <div style="margin-top: 2rem;">
                    {{ $prestataires->appends(request()->query())->links() }}
                </div>
            </main>

        </div>
    </div>

</body>
</html>
