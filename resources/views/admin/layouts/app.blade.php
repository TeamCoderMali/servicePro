<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Console Admin - {{ config('plateforme.nom', 'ServicePro') }}</title>
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Custom CSS (Atypical Premium Dark/Glassmorphic Style) -->
    <style>
        :root {
            --bg-primary: #090D16;
            --bg-secondary: #111827;
            --panel-bg: rgba(17, 24, 39, 0.7);
            --panel-border: rgba(255, 255, 255, 0.07);
            --accent-glow: linear-gradient(135deg, #00F2FE 0%, #4FACFE 100%);
            --accent-pink: #F43F5E;
            --accent-green: #10B981;
            --text-primary: #F3F4F6;
            --text-muted: #9CA3AF;
            --sidebar-width: 280px;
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
            overflow-x: hidden;
            display: flex;
        }

        /* Ambient Glow Lights in Background */
        .ambient-light {
            position: fixed;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 242, 254, 0.15) 0%, rgba(79, 172, 254, 0) 70%);
            filter: blur(80px);
            z-index: -1;
            pointer-events: none;
        }
        .light-top-right {
            top: -100px;
            right: -100px;
        }
        .light-bottom-left {
            bottom: -150px;
            left: -150px;
            background: radial-gradient(circle, rgba(244, 63, 94, 0.1) 0%, rgba(244, 63, 94, 0) 70%);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: var(--bg-primary);
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Sidebar Styling (Glassmorphic & Sleek) */
        aside {
            width: var(--sidebar-width);
            background-color: rgba(17, 24, 39, 0.6);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 1px solid var(--panel-border);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            padding: 2rem 1.5rem;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 3rem;
            padding-left: 0.5rem;
        }

        .brand-logo {
            width: 32px;
            height: 32px;
            background: var(--accent-glow);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 20px rgba(0, 242, 254, 0.4);
        }

        .brand-logo i {
            color: #fff;
            font-size: 1.1rem;
        }

        .brand-name {
            font-size: 1.35rem;
            font-weight: 700;
            letter-spacing: 1px;
            background: var(--accent-glow);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        nav {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            flex-grow: 1;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.85rem 1rem;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid transparent;
        }

        .nav-item:hover, .nav-item.active {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.03);
            border-color: rgba(255, 255, 255, 0.05);
            transform: translateX(5px);
        }

        .nav-item.active {
            background: linear-gradient(90deg, rgba(0, 242, 254, 0.08) 0%, rgba(79, 172, 254, 0.01) 100%);
            border-left: 3px solid #00F2FE;
        }

        .nav-item i {
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
            transition: color 0.3s ease;
        }

        .nav-item:hover i, .nav-item.active i {
            color: #00F2FE;
        }

        .nav-badge {
            margin-left: auto;
            background-color: var(--accent-pink);
            color: white;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.15rem 0.5rem;
            border-radius: 20px;
            box-shadow: 0 0 10px rgba(244, 63, 94, 0.4);
        }

        .logout-form {
            margin-top: auto;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 1rem;
            width: 100%;
            padding: 0.85rem 1rem;
            background: none;
            border: 1px solid transparent;
            color: #EF4444;
            font-family: inherit;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            border-radius: 12px;
            transition: all 0.3s ease;
            text-align: left;
        }

        .logout-btn:hover {
            background-color: rgba(239, 68, 68, 0.08);
            border-color: rgba(239, 68, 68, 0.15);
            transform: translateX(5px);
        }

        /* Main Workspace Content Area */
        main {
            margin-left: var(--sidebar-width);
            flex-grow: 1;
            padding: 2.5rem;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            gap: 2rem;
            z-index: 10;
        }

        /* Top Header Navigation Panel */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--panel-border);
        }

        .header-title h1 {
            font-size: 1.85rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .header-title p {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-top: 0.25rem;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: var(--panel-bg);
            border: 1px solid var(--panel-border);
            padding: 0.5rem 1.25rem;
            border-radius: 50px;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--accent-glow);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #fff;
            font-size: 0.9rem;
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-size: 0.9rem;
            font-weight: 600;
        }

        .user-role {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        /* Alerts and Toast Messages */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 12px;
            border: 1px solid transparent;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideDown 0.4s ease forwards;
        }

        .alert-success {
            background-color: rgba(16, 185, 129, 0.08);
            border-color: rgba(16, 185, 129, 0.15);
            color: #34D399;
        }

        .alert-error {
            background-color: rgba(244, 63, 94, 0.08);
            border-color: rgba(244, 63, 94, 0.15);
            color: #FB7185;
        }

        /* Glassmorphic Panel Cards */
        .card {
            background: var(--panel-bg);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid var(--panel-border);
            border-radius: 20px;
            padding: 1.5rem 1.75rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3), 0 0 15px rgba(0, 242, 254, 0.05);
        }

        /* Tables & Lists */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            padding: 1rem 1.25rem;
            color: var(--text-muted);
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--panel-border);
        }

        td {
            padding: 1.15rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
            font-size: 0.95rem;
            color: var(--text-primary);
        }

        tr:hover td {
            background-color: rgba(255, 255, 255, 0.01);
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.65rem;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-info { background: rgba(59, 130, 246, 0.1); color: #60A5FA; }
        .badge-success { background: rgba(16, 185, 129, 0.1); color: #34D399; }
        .badge-warning { background: rgba(245, 158, 11, 0.1); color: #FBBF24; }
        .badge-danger { background: rgba(239, 68, 68, 0.1); color: #F87171; }

        /* Premium Form Controls */
        .form-group {
            margin-bottom: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-group label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            letter-spacing: 0.3px;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--panel-border);
            border-radius: 12px;
            padding: 0.85rem 1.15rem;
            color: #fff;
            font-family: inherit;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #00F2FE;
            background: rgba(255, 255, 255, 0.05);
            box-shadow: 0 0 15px rgba(0, 242, 254, 0.15);
        }

        /* Buttons with Glowing Accent effects */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-family: inherit;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            border: 1px solid transparent;
        }

        .btn-primary {
            background: var(--accent-glow);
            color: #fff;
            box-shadow: 0 4px 15px rgba(0, 242, 254, 0.25);
        }

        .btn-primary:hover {
            box-shadow: 0 6px 20px rgba(0, 242, 254, 0.4);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--panel-border);
            color: var(--text-primary);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-2px);
        }

        .btn-danger {
            background: rgba(239, 68, 68, 0.1);
            border-color: rgba(239, 68, 68, 0.2);
            color: #F87171;
        }

        .btn-danger:hover {
            background: #EF4444;
            color: #fff;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
            transform: translateY(-2px);
        }

        /* Animations */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Utility classes */
        .text-right { text-align: right; }
        .flex-between { display: flex; justify-content: space-between; align-items: center; }
        .flex-gap-2 { display: flex; gap: 0.75rem; align-items: center; }
    </style>
    
    @yield('styles')
</head>
<body>

    <!-- Ambient Lights -->
    <div class="ambient-light light-top-right"></div>
    <div class="ambient-light light-bottom-left"></div>

    <!-- Glassmorphic Sidebar -->
    <aside>
        <div class="brand">
            <div class="brand-logo">
                <i class="fa-solid fa-gem"></i>
            </div>
            <span class="brand-name">ServicePro</span>
        </div>

        @php
            $routeActuelle = request()->route()->getName();
            
            // Calculer les compteurs en attente de manière dynamique pour la sidebar
            $sidebarKycCount = \App\Domain\Prestataire\Models\ProfilPrestataire::where('statut_kyc', \App\Domain\Prestataire\Enums\StatutKyc::EN_ATTENTE)->count();
            $sidebarRetraitsCount = \App\Domain\Paiement\Models\Retrait::where('statut', 'en_attente')->count();
        @endphp

        <nav>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ $routeActuelle === 'admin.dashboard' ? 'active' : '' }}">
                <i class="fa-solid fa-chart-pie"></i>
                Tableau de bord
            </a>
            
            <a href="{{ route('admin.kyc.index') }}" class="nav-item {{ str_starts_with($routeActuelle, 'admin.kyc') ? 'active' : '' }}">
                <i class="fa-solid fa-passport"></i>
                Vérifications KYC
                @if($sidebarKycCount > 0)
                    <span class="nav-badge">{{ $sidebarKycCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.retraits.index') }}" class="nav-item {{ $routeActuelle === 'admin.retraits.index' ? 'active' : '' }}">
                <i class="fa-solid fa-money-bill-transfer"></i>
                Retraits
                @if($sidebarRetraitsCount > 0)
                    <span class="nav-badge">{{ $sidebarRetraitsCount }}</span>
                @endif
            </a>

            <a href="{{ route('admin.utilisateurs.index') }}" class="nav-item {{ $routeActuelle === 'admin.utilisateurs.index' ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i>
                Utilisateurs
            </a>

            <a href="{{ route('admin.categories.index') }}" class="nav-item {{ $routeActuelle === 'admin.categories.index' ? 'active' : '' }}">
                <i class="fa-solid fa-folder-tree"></i>
                Catégories
            </a>
        </nav>

        <form action="{{ route('admin.logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                Déconnexion
            </button>
        </form>
    </aside>

    <!-- Main Content Workspace -->
    <main>
        
        <!-- Header -->
        <header>
            <div class="header-title">
                <h1>@yield('title')</h1>
                <p>@yield('subtitle')</p>
            </div>

            <div class="user-profile">
                <div class="user-avatar">
                    {{ substr(auth('web')->user()->prenom, 0, 1) }}{{ substr(auth('web')->user()->nom, 0, 1) }}
                </div>
                <div class="user-info">
                    <span class="user-name">{{ auth('web')->user()->prenom }} {{ auth('web')->user()->nom }}</span>
                    <span class="user-role">{{ auth('web')->user()->type->label() }}</span>
                </div>
            </div>
        </header>

        <!-- Messages Flash (Alerts) -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- View Content -->
        @yield('content')

    </main>

    @yield('scripts')
</body>
</html>
