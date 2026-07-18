<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réserver un service - ServicePro</title>
    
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
            max-width: 900px;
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

        /* Layout booking */
        .booking-layout {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 2rem;
            margin-top: 2rem;
            margin-bottom: 4rem;
            align-items: start;
        }

        @media (max-width: 800px) {
            .booking-layout {
                grid-template-columns: 1fr;
            }
        }

        .card {
            background: var(--panel-bg);
            border: 1px solid var(--panel-border);
            border-radius: 24px;
            padding: 2.25rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        @media (max-width: 480px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            margin-bottom: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .form-input {
            width: 100%;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--panel-border);
            border-radius: 14px;
            padding: 0.85rem 1.15rem;
            color: #fff;
            font-family: inherit;
            font-size: 0.95rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-input:focus {
            outline: none;
            border-color: #00F2FE;
            background: rgba(255, 255, 255, 0.06);
            box-shadow: 0 0 15px rgba(0, 242, 254, 0.15);
        }

        .btn-submit {
            width: 100%;
            background: var(--accent-glow);
            color: #fff;
            border: none;
            border-radius: 14px;
            padding: 1rem;
            font-family: inherit;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            box-shadow: 0 5px 20px rgba(0, 242, 254, 0.3);
            transition: all 0.3s ease;
            margin-top: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .btn-submit:hover:not(:disabled) {
            box-shadow: 0 8px 25px rgba(0, 242, 254, 0.45);
            transform: translateY(-2px);
        }

        .btn-submit:disabled {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--panel-border);
            color: var(--text-muted);
            cursor: not-allowed;
            box-shadow: none;
        }

        .banner {
            padding: 1rem;
            border-radius: 14px;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            line-height: 1.5;
        }

        .banner-danger {
            background-color: rgba(244, 63, 94, 0.08);
            border: 1px solid rgba(244, 63, 94, 0.15);
            color: #FB7185;
        }

        .banner-info {
            background-color: rgba(0, 242, 254, 0.05);
            border: 1px solid rgba(0, 242, 254, 0.15);
            color: #67e8f9;
        }

        .wallet-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--panel-border);
            border-radius: 16px;
            padding: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>

    <div class="ambient-glow glow-1"></div>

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

        <a href="{{ route('prestataires.show', $service->prestataire_id) }}" style="display: inline-flex; align-items: center; gap: 0.5rem; color: var(--text-muted); text-decoration: none; font-size: 0.95rem; margin-bottom: 2rem; font-weight: 500; transition: color 0.3s ease;">
            <i class="fa-solid fa-arrow-left"></i>
            Retour au profil prestataire
        </a>

        @if(session('error'))
            <div class="banner banner-danger">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="banner banner-danger">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <div class="booking-layout">
            
            <!-- Formulaire de réservation (Gauche) -->
            <div class="card">
                <h2 style="font-size: 1.35rem; font-weight: 800; margin-bottom: 1.5rem;">Détails de l'intervention</h2>

                <form action="{{ route('reservations.creer', $service->id) }}" method="POST">
                    @csrf
                    
                    <div class="form-group">
                        <label class="form-label" for="planifie_le">Date & Heure de rendez-vous</label>
                        <input type="datetime-local" name="planifie_le" id="planifie_le" class="form-input" value="{{ old('planifie_le') }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="type_intervention">Type d'intervention</label>
                        <select name="type_intervention" id="type_intervention" class="form-input" required>
                            <option value="domicile" {{ old('type_intervention', $service->type_intervention) === 'domicile' ? 'selected' : '' }}>A mon domicile (Présentiel)</option>
                            <option value="a_distance" {{ old('type_intervention', $service->type_intervention) === 'a_distance' ? 'selected' : '' }}>À distance (Télé-assistance)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="adresse">Adresse complète</label>
                        <input type="text" name="adresse" id="adresse" class="form-input" placeholder="10 Rue de la Paix" value="{{ old('adresse') }}" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="code_postal">Code Postal</label>
                            <input type="text" name="code_postal" id="code_postal" class="form-input" placeholder="75002" value="{{ old('code_postal') }}" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="ville">Ville</label>
                            <input type="text" name="ville" id="ville" class="form-input" placeholder="Paris" value="{{ old('ville') }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="pays">Pays</label>
                        <input type="text" name="pays" id="pays" class="form-input" placeholder="FR" value="{{ old('pays', 'FR') }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="notes_client">Instructions / Consignes</label>
                        <textarea name="notes_client" id="notes_client" class="form-input" rows="3" placeholder="Indiquez toute consigne utile pour l'intervention (ex: code d'entrée, étage, description de la panne...)">{{ old('notes_client') }}</textarea>
                    </div>

                    @php
                        $soldeSuffisant = $portefeuille && $portefeuille->solde_disponible >= $service->prix;
                    @endphp

                    <button type="submit" class="btn-submit" @if(!$soldeSuffisant) disabled @endif>
                        <span>Confirmer & Payer ({{ number_format($service->prix, 2, ',', ' ') }} €)</span>
                        <i class="fa-solid fa-lock"></i>
                    </button>

                </form>
            </div>

            <!-- Récapitulatif & Portefeuille (Droite) -->
            <div class="card" style="z-index: 1;">
                <h2 style="font-size: 1.35rem; font-weight: 800; margin-bottom: 1.5rem;">Récapitulatif financier</h2>

                <div class="wallet-card">
                    <div>
                        <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">Mon solde disponible</div>
                        <div style="font-size: 1.5rem; font-weight: 800; margin-top: 0.15rem;">{{ number_format($portefeuille->solde_disponible, 2, ',', ' ') }} €</div>
                    </div>
                    <div style="font-size: 2rem; color: var(--accent-cyan);">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                </div>

                <div style="margin-bottom: 2rem;">
                    <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600; margin-bottom: 0.75rem;">Service sélectionné</div>
                    <div style="font-weight: 700; font-size: 1.1rem; margin-bottom: 0.25rem;">{{ $service->titre }}</div>
                    <div style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 0.75rem;">par {{ $service->prestataire->prenom }} {{ $service->prestataire->nom }}</div>
                    
                    <div style="display: flex; gap: 0.5rem; margin-bottom: 1.25rem;">
                        <span style="font-size: 0.75rem; background: rgba(255,255,255,0.03); border: 1px solid var(--panel-border); padding: 0.2rem 0.5rem; border-radius: 8px; color: var(--text-muted);"><i class="fa-solid fa-clock"></i> {{ $service->duree_estimee_minutes }} min</span>
                        <span style="font-size: 0.75rem; background: rgba(255,255,255,0.03); border: 1px solid var(--panel-border); padding: 0.2rem 0.5rem; border-radius: 8px; color: var(--text-muted);"><i class="fa-solid fa-tag"></i> {{ $service->type_tarification }}</span>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid rgba(255,255,255,0.03); padding-top: 1rem;">
                        <span style="font-weight: 600;">Montant total :</span>
                        <span style="font-size: 1.5rem; font-weight: 800; color: var(--accent-green);">{{ number_format($service->prix, 2, ',', ' ') }} €</span>
                    </div>
                </div>

                @if(!$soldeSuffisant)
                    <div class="banner banner-danger">
                        <i class="fa-solid fa-triangle-exclamation" style="margin-top: 0.15rem;"></i>
                        <div>
                            <strong>Solde insuffisant !</strong><br>
                            Il vous manque {{ number_format($service->prix - $portefeuille->solde_disponible, 2, ',', ' ') }} € pour confirmer cette réservation. <br>
                            <span style="font-size: 0.8rem; display: block; margin-top: 0.5rem; font-style: italic;">
                                Astuce : Créez un nouveau compte client depuis la page d'inscription pour obtenir 150,00 € offerts sur votre portefeuille de test !
                            </span>
                        </div>
                    </div>
                @else
                    <div class="banner banner-info">
                        <i class="fa-solid fa-circle-info" style="margin-top: 0.15rem;"></i>
                        <div>
                            <strong>Garantie Séquestre</strong><br>
                            En cliquant sur Confirmer, {{ number_format($service->prix, 2, ',', ' ') }} € seront bloqués sous séquestre. Le prestataire recevra ses gains une fois l'intervention terminée et validée par vos soins.
                        </div>
                    </div>
                @endif

            </div>

        </div>
    </div>

</body>
</html>
