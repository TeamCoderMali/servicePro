<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $profil->utilisateur->prenom }} {{ $profil->utilisateur->nom }} - Profil Prestataire - ServicePro</title>
    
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

        /* Profile Layout */
        .profile-layout {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 2rem;
            margin-top: 2rem;
            margin-bottom: 4rem;
            align-items: start;
        }

        @media (max-width: 900px) {
            .profile-layout {
                grid-template-columns: 1fr;
            }
        }

        /* Cards */
        .card {
            background: var(--panel-bg);
            border: 1px solid var(--panel-border);
            border-radius: 24px;
            padding: 2.25rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .profile-header-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 1rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            padding-bottom: 1.5rem;
        }

        .big-avatar {
            width: 80px;
            height: 80px;
            border-radius: 24px;
            background: var(--accent-glow);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            color: #fff;
            font-size: 2rem;
            box-shadow: 0 0 30px rgba(0, 242, 254, 0.3);
        }

        .profile-name {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .profile-rating {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            color: #FBBF24;
            font-size: 1rem;
            font-weight: 600;
        }

        .info-list {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .info-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-value {
            font-size: 1rem;
            font-weight: 500;
        }

        /* Services section */
        .services-box {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .service-card {
            background: rgba(255, 255, 255, 0.01);
            border: 1px solid var(--panel-border);
            border-radius: 16px;
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 2rem;
            transition: all 0.3s ease;
        }

        .service-card:hover {
            border-color: rgba(0, 242, 254, 0.15);
            background: rgba(255, 255, 255, 0.02);
            transform: translateX(5px);
        }

        @media (max-width: 600px) {
            .service-card {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            .service-right {
                width: 100%;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
        }

        .service-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .service-desc {
            font-size: 0.9rem;
            color: var(--text-muted);
            line-height: 1.5;
            margin-bottom: 0.75rem;
        }

        .service-tags {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .service-tag {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--panel-border);
            border-radius: 30px;
            padding: 0.2rem 0.6rem;
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .service-price {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--accent-green);
            text-align: right;
            line-height: 1.1;
        }

        .service-price-type {
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: 500;
            text-transform: uppercase;
        }

        .btn-reserve {
            background: var(--accent-glow);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-family: inherit;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0, 242, 254, 0.2);
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.75rem;
        }

        .btn-reserve:hover {
            box-shadow: 0 6px 20px rgba(0, 242, 254, 0.35);
            transform: translateY(-2px);
        }

        .alert-success {
            padding: 1rem 1.25rem;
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

        <a href="{{ route('prestataires.index') }}" style="display: inline-flex; align-items: center; gap: 0.5rem; color: var(--text-muted); text-decoration: none; font-size: 0.95rem; margin-bottom: 2rem; font-weight: 500; transition: color 0.3s ease;">
            <i class="fa-solid fa-arrow-left"></i>
            Retour à l'annuaire
        </a>

        @if(session('success'))
            <div class="alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="profile-layout">
            
            <!-- Profil Prestataire (Gauche) -->
            <div class="card">
                
                <div class="profile-header-box">
                    <div class="big-avatar">
                        {{ substr($profil->utilisateur->prenom, 0, 1) }}{{ substr($profil->utilisateur->nom, 0, 1) }}
                    </div>
                    <h1 class="profile-name">{{ $profil->utilisateur->prenom }} {{ $profil->utilisateur->nom }}</h1>
                    
                    <div class="profile-rating">
                        <i class="fa-solid fa-star"></i>
                        <span>{{ number_format($profil->note_moyenne ?? 5.0, 1) }}</span>
                        <span style="color: var(--text-muted); font-size: 0.8rem; font-weight: 400;">({{ $profil->nombre_avis ?? 0 }} avis)</span>
                    </div>
                </div>

                <div class="info-list">
                    
                    <div class="info-item">
                        <span class="info-label">Ville de résidence</span>
                        <span class="info-value"><i class="fa-solid fa-location-dot" style="color: var(--accent-cyan); margin-right: 0.25rem;"></i> {{ $profil->ville }}, {{ $profil->pays }}</span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Expérience</span>
                        <span class="info-value">{{ $profil->annees_experience }} ans d'exercice</span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Langues parlées</span>
                        <span class="info-value">
                            @if(is_array($profil->langues_parlees))
                                {{ implode(', ', array_map('strtoupper', $profil->langues_parlees)) }}
                            @else
                                FR
                            @endif
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Présentation</span>
                        <span class="info-value" style="font-style: italic; line-height: 1.5; color: var(--text-muted);">
                            "{{ $profil->biographie }}"
                        </span>
                    </div>

                </div>

            </div>

            <!-- Liste des Services Proposés (Droite) -->
            <div class="card" style="z-index: 1;">
                <h2 style="font-size: 1.35rem; font-weight: 800; margin-bottom: 2rem; border-bottom: 1px solid rgba(255, 255, 255, 0.03); padding-bottom: 0.75rem;">
                    Services proposés par {{ $profil->utilisateur->prenom }}
                </h2>

                <div class="services-box">
                    @forelse($profil->utilisateur->services as $service)
                        <div class="service-card">
                            
                            <div class="service-left">
                                <h3 class="service-title">{{ $service->titre }}</h3>
                                <p class="service-desc">{{ $service->description }}</p>
                                <div class="service-tags">
                                    <span class="service-tag">{{ $service->categorie->nom }}</span>
                                    <span class="service-tag"><i class="fa-solid fa-clock"></i> Est. {{ $service->duree_estimee_minutes }} min</span>
                                    <span class="service-tag"><i class="fa-solid fa-house-laptop"></i> Intervention {{ $service->type_intervention }}</span>
                                </div>
                            </div>

                            <div class="service-right" style="text-align: right; display: flex; flex-direction: column; align-items: flex-end; gap: 0.5rem;">
                                <div>
                                    <div class="service-price">{{ number_format($service->prix, 2, ',', ' ') }} €</div>
                                    <div class="service-price-type">Tarif {{ $service->type_tarification }}</div>
                                </div>
                                
                                @auth('web')
                                    @if(auth('web')->user()->type->value === 'client')
                                        <a href="{{ route('reservations.creer', $service->id) }}" class="btn-reserve">
                                            Réserver
                                            <i class="fa-solid fa-calendar-days"></i>
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn-reserve" style="background: rgba(255,255,255,0.05); border-color: var(--panel-border);">
                                        Se connecter pour réserver
                                    </a>
                                @endauth
                            </div>

                        </div>
                    @empty
                        <p style="color: var(--text-muted); text-align: center; padding: 2rem 0;">Ce prestataire n'a pas encore configuré de services actifs.</p>
                    @endforelse
                </div>

            </div>

        </div>
    </div>

</body>
</html>
