<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ServicePro — Vos services du quotidien en un clic</title>
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Styling (Premium Atypical Dark/Glassmorphism) -->
    <style>
        :root {
            --bg-primary: #060813;
            --bg-secondary: #0c0f24;
            --panel-bg: rgba(15, 22, 42, 0.65);
            --panel-border: rgba(255, 255, 255, 0.06);
            --accent-glow: linear-gradient(135deg, #00F2FE 0%, #4FACFE 100%);
            --accent-glow-hover: linear-gradient(135deg, #00c9ff 0%, #92fe9d 100%);
            --accent-cyan: #00F2FE;
            --accent-purple: #8B5CF6;
            --accent-pink: #EC4899;
            --text-primary: #F3F4F6;
            --text-muted: #9CA3AF;
            --container-width: 1200px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* Ambient Glowing Spheres */
        .ambient-glow {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(120px);
            z-index: 1;
        }
        .glow-1 {
            top: -10%;
            left: 20%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(0, 242, 254, 0.15) 0%, rgba(79, 172, 254, 0) 70%);
        }
        .glow-2 {
            top: 40%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.12) 0%, rgba(139, 92, 246, 0) 70%);
        }
        .glow-3 {
            bottom: -5%;
            left: -5%;
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(236, 72, 153, 0.08) 0%, rgba(236, 72, 153, 0) 70%);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg-primary);
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            border: 2px solid var(--bg-primary);
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.18);
        }

        /* Container helper */
        .container {
            max-width: var(--container-width);
            margin: 0 auto;
            padding: 0 2rem;
            position: relative;
            z-index: 10;
        }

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
            transition: all 0.3s ease;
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
            width: 38px;
            height: 38px;
            background: var(--accent-glow);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 20px rgba(0, 242, 254, 0.4);
        }

        .logo-icon i {
            color: #fff;
            font-size: 1.25rem;
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: 0.5px;
            background: var(--accent-glow);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-menu {
            display: flex;
            gap: 2rem;
            list-style: none;
            align-items: center;
        }

        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
        }

        .nav-link {
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: #fff;
        }

        .btn-console {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--panel-border);
            color: #fff;
            text-decoration: none;
            padding: 0.65rem 1.25rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .btn-console:hover {
            background: #fff;
            color: var(--bg-primary);
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero {
            padding: 12rem 0 6rem 0;
            position: relative;
            text-align: center;
        }

        .hero-badge {
            background: rgba(0, 242, 254, 0.08);
            border: 1px solid rgba(0, 242, 254, 0.2);
            color: var(--accent-cyan);
            padding: 0.5rem 1.25rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            animation: pulse 2s infinite;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -2px;
            margin-bottom: 1.5rem;
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
        }

        .hero-title span {
            background: var(--accent-glow);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: var(--text-muted);
            max-width: 650px;
            margin: 0 auto 3rem auto;
            font-weight: 400;
        }

        /* Store Download Badges (Atypical Elegant Design) */
        .store-buttons {
            display: flex;
            gap: 1.25rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 4rem;
        }

        .store-btn {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: rgba(15, 22, 42, 0.8);
            border: 1px solid var(--panel-border);
            border-radius: 18px;
            padding: 0.85rem 1.75rem;
            color: #fff;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: left;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .store-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.05), transparent);
            transition: 0.5s;
        }

        .store-btn:hover::before {
            left: 100%;
        }

        .store-btn:hover {
            transform: translateY(-4px);
            border-color: var(--accent-cyan);
            box-shadow: 0 15px 35px rgba(0, 242, 254, 0.15);
        }

        .store-btn i {
            font-size: 2.2rem;
            color: #fff;
            transition: color 0.3s ease;
        }

        .store-btn:hover i {
            color: var(--accent-cyan);
        }

        .store-text {
            display: flex;
            flex-direction: column;
        }

        .store-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            color: var(--text-muted);
            letter-spacing: 0.5px;
        }

        .store-name {
            font-size: 1.15rem;
            font-weight: 700;
        }

        /* Stats Strip */
        .stats-bar {
            display: flex;
            justify-content: space-around;
            background: var(--panel-bg);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid var(--panel-border);
            border-radius: 24px;
            padding: 2.5rem;
            margin-top: 2rem;
            flex-wrap: wrap;
            gap: 2rem;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            background: var(--accent-glow);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.25rem;
        }

        .stat-label-text {
            font-size: 0.9rem;
            color: var(--text-muted);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Key Steps / How It Works */
        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-tag {
            color: var(--accent-purple);
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 0.75rem;
            display: block;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 8rem;
        }

        .step-card {
            background: var(--panel-bg);
            border: 1px solid var(--panel-border);
            border-radius: 24px;
            padding: 3rem 2rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .step-card:hover {
            transform: translateY(-5px);
            border-color: rgba(139, 92, 246, 0.3);
            box-shadow: 0 15px 35px rgba(139, 92, 246, 0.08);
        }

        .step-num {
            position: absolute;
            top: 2rem;
            right: 2rem;
            font-size: 3rem;
            font-weight: 800;
            color: rgba(255, 255, 255, 0.02);
            line-height: 1;
            transition: color 0.3s ease;
        }

        .step-card:hover .step-num {
            color: rgba(139, 92, 246, 0.06);
        }

        .step-icon {
            width: 60px;
            height: 60px;
            background: rgba(139, 92, 246, 0.08);
            border: 1px solid rgba(139, 92, 246, 0.15);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            color: #A78BFA;
            margin-bottom: 1.75rem;
            transition: all 0.3s ease;
        }

        .step-card:hover .step-icon {
            background: var(--accent-glow);
            color: #fff;
            box-shadow: 0 0 20px rgba(0, 242, 254, 0.3);
            border-color: transparent;
        }

        .step-title {
            font-size: 1.35rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .step-desc {
            color: var(--text-muted);
            font-size: 0.95rem;
            font-weight: 400;
        }

        /* Escrow Showcase (Unique Dark Banner) */
        .escrow-banner {
            background: radial-gradient(circle at top left, rgba(16, 185, 129, 0.06) 0%, transparent 60%), var(--panel-bg);
            border: 1px solid rgba(16, 185, 129, 0.15);
            border-radius: 32px;
            padding: 4rem;
            margin-bottom: 8rem;
            display: flex;
            align-items: center;
            gap: 4rem;
        }

        @media (max-width: 900px) {
            .escrow-banner {
                flex-direction: column;
                padding: 2.5rem;
                gap: 2rem;
                text-align: center;
            }
        }

        .escrow-shield {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(16, 185, 129, 0.08);
            border: 1px solid rgba(16, 185, 129, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            color: #34D399;
            flex-shrink: 0;
            box-shadow: 0 0 30px rgba(16, 185, 129, 0.15);
        }

        .escrow-content h2 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 1rem;
            letter-spacing: -0.5px;
        }

        .escrow-content p {
            color: var(--text-muted);
            font-size: 1.05rem;
            margin-bottom: 1.5rem;
            max-width: 750px;
        }

        .escrow-features {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .escrow-feat {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .escrow-feat i {
            color: #34D399;
        }

        /* App Mockup Banner CTA */
        .cta {
            background: linear-gradient(135deg, rgba(6, 8, 19, 0.9) 0%, rgba(12, 15, 36, 0.9) 100%), var(--panel-bg);
            border: 1px solid var(--panel-border);
            border-radius: 32px;
            padding: 5rem 3rem;
            text-align: center;
            margin-bottom: 8rem;
            position: relative;
            overflow: hidden;
        }

        .cta-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 300px;
            height: 300px;
            background: rgba(0, 242, 254, 0.08);
            filter: blur(80px);
            border-radius: 50%;
            pointer-events: none;
        }

        .cta h2 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            letter-spacing: -1.5px;
        }

        .cta p {
            color: var(--text-muted);
            max-width: 600px;
            margin: 0 auto 3rem auto;
            font-size: 1.1rem;
        }

        /* Footer */
        footer {
            background: rgba(4, 5, 12, 0.85);
            border-top: 1px solid var(--panel-border);
            padding: 4rem 0 2rem 0;
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .footer-grid {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 2rem;
            padding-bottom: 2.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            font-weight: 700;
            color: #fff;
        }

        .footer-links {
            display: flex;
            gap: 2.5rem;
            list-style: none;
        }

        .footer-link {
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-link:hover {
            color: #fff;
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        /* Keyframes */
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(0, 242, 254, 0.4);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(0, 242, 254, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(0, 242, 254, 0);
            }
        }
    </style>
</head>
<body>

    <!-- Ambient Lights -->
    <div class="ambient-glow glow-1"></div>
    <div class="ambient-glow glow-2"></div>
    <div class="ambient-glow glow-3"></div>

    <!-- Header -->
    <header>
        <div class="container nav-wrapper">
            <a href="/" class="logo">
                <div class="logo-icon">
                    <i class="fa-solid fa-gem"></i>
                </div>
                <span class="logo-text">ServicePro</span>
            </a>
            <ul class="nav-menu">
                <li><a href="#steps" class="nav-link">Comment ça marche</a></li>
                <li><a href="{{ route('prestataires.index') }}" class="nav-link">Trouver un prestataire</a></li>
                @auth('web')
                    <li>
                        <a href="{{ route('dashboard') }}" class="nav-link" style="color: var(--accent-cyan); font-weight: 600;">
                            <i class="fa-solid fa-user" style="margin-right: 0.25rem;"></i>
                            {{ auth('web')->user()->prenom }} ({{ number_format(auth('web')->user()->portefeuille->solde_disponible, 2, ',', ' ') }} €)
                        </a>
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;" id="logout-form-welcome">
                            @csrf
                            <button type="submit" class="btn-auth-action" style="background: none; border: 1px solid rgba(239, 68, 68, 0.2); color: #F87171; padding: 0.4rem 1rem; border-radius: 50px; font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                                Déconnexion
                            </button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('inscription.prestataire') }}" class="nav-link">Devenir Prestataire</a></li>
                    <li><a href="{{ route('login') }}" class="nav-link" style="color: var(--accent-cyan); font-weight: 600;">Connexion</a></li>
                    <li>
                        <a href="{{ route('inscription.client') }}" class="btn-console">
                            <i class="fa-solid fa-user-plus" style="margin-right: 0.5rem;"></i>
                            Inscription Client
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-badge">
                <i class="fa-solid fa-mobile-screen-button"></i>
                Bientôt sur mobiles iOS & Android
            </div>
            <h1 class="hero-title">
                Vos services du quotidien,<br><span>en un clic. Sécurisé.</span>
            </h1>
            <p class="hero-subtitle">
                Réservez des plombiers, électriciens et agents d'entretien qualifiés. Votre paiement est bloqué en séquestre et n'est libéré que lorsque vous validez le travail.
            </p>

            <!-- Play & App Store Download Badges -->
            <div class="store-buttons" id="download">
                
                <a href="#" class="store-btn" onclick="alert('L\'application mobile est en cours de finalisation sur l\'App Store. Elle sera disponible prochainement !'); return false;">
                    <i class="fa-brands fa-apple"></i>
                    <div class="store-text">
                        <span class="store-label">Télécharger dans l'</span>
                        <span class="store-name">App Store</span>
                    </div>
                </a>

                <a href="#" class="store-btn" onclick="alert('L\'application mobile est en cours d\'intégration sur le Google Play Store. Elle sera disponible prochainement !'); return false;">
                    <i class="fa-brands fa-google-play"></i>
                    <div class="store-text">
                        <span class="store-label">Disponible sur</span>
                        <span class="store-name">Google Play</span>
                    </div>
                </a>

            </div>

            <!-- Stats Bar -->
            <div class="stats-bar">
                <div class="stat-item">
                    <div class="stat-number">10k+</div>
                    <div class="stat-label-text">Interventions réalisées</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">99.8%</div>
                    <div class="stat-label-text">Satisfaction client</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">100%</div>
                    <div class="stat-label-text">Prestataires certifiés</div>
                </div>
            </div>

        </div>
    </section>

    <!-- How It Works Section -->
    <section class="container" id="steps" style="padding: 4rem 0;">
        <div class="section-header">
            <span class="section-tag">Cycle de service</span>
            <h2 class="section-title">Comment fonctionne ServicePro ?</h2>
        </div>

        <div class="steps-grid">
            
            <div class="step-card">
                <span class="step-num">01</span>
                <div class="step-icon">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <h3 class="step-title">1. Commandez en un clic</h3>
                <p class="step-desc">
                    Sélectionnez la catégorie (plomberie, électricité, ménage), renseignez le créneau horaire souhaité et réservez instantanément votre prestataire.
                </p>
            </div>

            <div class="step-card">
                <span class="step-num">02</span>
                <div class="step-icon">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <h3 class="step-title">2. Paiement Sécurisé</h3>
                <p class="step-desc">
                    Le montant estimé est débité de votre solde disponible et placé sous séquestre (Escrow) sur la plateforme. Le prestataire sait que le paiement est garanti.
                </p>
            </div>

            <div class="step-card">
                <span class="step-num">03</span>
                <div class="step-icon">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <h3 class="step-title">3. Validez et Libérez</h3>
                <p class="step-desc">
                    Une fois le service terminé avec succès chez vous, validez la prestation depuis l'application mobile pour transférer les fonds au prestataire.
                </p>
            </div>

        </div>
    </section>

    <!-- Section Prestataires à la une -->
    <section class="container" style="padding: 4rem 0;">
        <div class="section-header">
            <span class="section-tag" style="color: var(--accent-cyan);">Professionnels vérifiés</span>
            <h2 class="section-title">Prestataires à la une</h2>
            <p style="color: var(--text-muted); margin-top: 1rem; max-width: 600px; margin-left: auto; margin-right: auto;">
                Découvrez quelques-uns de nos meilleurs professionnels disponibles pour intervenir chez vous en toute sécurité.
            </p>
        </div>

        <div class="steps-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
            @forelse($prestataires as $p)
                <div class="step-card" style="display: flex; flex-direction: column; justify-content: space-between; border-radius: 24px; padding: 2.5rem 2rem; border-color: rgba(0, 242, 254, 0.1);">
                    <div>
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.25rem;">
                            <div style="width: 50px; height: 50px; border-radius: 14px; background: var(--accent-glow); display: flex; align-items: center; justify-content: center; font-weight: 700; color: #fff; font-size: 1.2rem; box-shadow: 0 0 15px rgba(0, 242, 254, 0.2);">
                                {{ substr($p->utilisateur->prenom, 0, 1) }}{{ substr($p->utilisateur->nom, 0, 1) }}
                            </div>
                            <div style="text-align: left;">
                                <h4 style="font-weight: 700; font-size: 1.1rem; color: #fff;">{{ $p->utilisateur->prenom }} {{ $p->utilisateur->nom }}</h4>
                                <span style="font-size: 0.85rem; color: var(--text-muted);"><i class="fa-solid fa-location-dot" style="margin-right: 0.25rem;"></i> {{ $p->ville }}</span>
                            </div>
                        </div>

                        <div style="display: flex; align-items: center; gap: 0.35rem; color: #FBBF24; font-size: 0.9rem; font-weight: 600; margin-bottom: 1rem; text-align: left;">
                            <i class="fa-solid fa-star"></i>
                            <span>{{ number_format($p->note_moyenne ?? 5.0, 1) }}</span>
                            <span style="color: var(--text-muted); font-weight: 400; font-size: 0.8rem;">({{ $p->nombre_avis ?? 0 }} avis)</span>
                        </div>

                        <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.5; text-align: left; margin-bottom: 1.5rem; font-style: italic;">
                            "{{ Str::limit($p->biographie, 140) }}"
                        </p>
                    </div>

                    <div style="border-top: 1px solid rgba(255, 255, 255, 0.03); padding-top: 1rem; display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 0.85rem; color: var(--text-muted);"><i class="fa-solid fa-business-time"></i> {{ $p->annees_experience }} ans exp.</span>
                        <a href="{{ route('prestataires.show', $p->utilisateur_id) }}" style="color: var(--accent-cyan); text-decoration: none; font-weight: 600; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 0.25rem;">
                            Voir le profil <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div style="grid-column: span 3; text-align: center; color: var(--text-muted); padding: 2rem 0;">
                    <p>Aucun prestataire disponible pour le moment. Accédez à l'inscription pour en ajouter !</p>
                </div>
            @endforelse
        </div>

        <div style="text-align: center; margin-top: 2rem;">
            <a href="{{ route('prestataires.index') }}" class="btn-console" style="display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none; padding: 0.8rem 2rem; border-radius: 50px;">
                <span>Découvrir tous les prestataires</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </section>

    <!-- Escrow Details Banner -->
    <section class="container" id="security">
        <div class="escrow-banner">
            <div class="escrow-shield">
                <i class="fa-solid fa-shield-halved"></i>
            </div>
            <div class="escrow-content">
                <h2>Garantie Intégrale Escrow ServicePro</h2>
                <p>
                    Pour chaque commande, notre système de séquestre (Escrow) protège à la fois le client et le professionnel. Vos fonds ne quittent jamais la plateforme avant votre accord final. En cas de litige, notre équipe administrative arbitre pour rembourser équitablement les parties.
                </p>
                <div class="escrow-features">
                    <div class="escrow-feat">
                        <i class="fa-solid fa-circle-check"></i>
                        Zéro paiement d'avance direct
                    </div>
                    <div class="escrow-feat">
                        <i class="fa-solid fa-circle-check"></i>
                        Arbitrage en cas de problème
                    </div>
                    <div class="escrow-feat">
                        <i class="fa-solid fa-circle-check"></i>
                        Vérification KYC des professionnels
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Final Call to Action -->
    <section class="container">
        <div class="cta">
            <div class="cta-glow"></div>
            <h2>Faites l'expérience du confort dès aujourd'hui</h2>
            <p>
                Rejoignez des milliers de clients satisfaits et de professionnels agréés. Téléchargez l'application mobile pour commander votre première prestation.
            </p>
            
            <div class="store-buttons" style="margin-bottom: 0;">
                <a href="#" class="store-btn" onclick="alert('L\'application mobile est en cours de finalisation. Restez à l\'écoute !'); return false;">
                    <i class="fa-brands fa-apple"></i>
                    <div class="store-text">
                        <span class="store-label">Télécharger dans l'</span>
                        <span class="store-name">App Store</span>
                    </div>
                </a>

                <a href="#" class="store-btn" onclick="alert('L\'application mobile est en cours de finalisation. Restez à l\'écoute !'); return false;">
                    <i class="fa-brands fa-google-play"></i>
                    <div class="store-text">
                        <span class="store-label">Disponible sur</span>
                        <span class="store-name">Google Play</span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <a href="#" class="footer-logo">
                    <span class="logo-text">ServicePro</span>
                </a>
                <ul class="footer-links">
                    <li><a href="#steps" class="footer-link">Fonctionnement</a></li>
                    <li><a href="{{ route('inscription.prestataire') }}" class="footer-link">Devenir Prestataire</a></li>
                    <li><a href="{{ route('inscription.client') }}" class="footer-link">Inscription Client</a></li>
                    <li><a href="{{ route('admin.login') }}" class="footer-link" style="color: rgba(255, 255, 255, 0.15); font-weight: 500;">Administration</a></li>
                </ul>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} ServicePro Inc. Tous droits réservés.</p>
                <p style="font-size: 0.8rem; color: rgba(255, 255, 255, 0.15);">Plateforme de confiance pour services de proximité.</p>
            </div>
        </div>
    </footer>

</body>
</html>
