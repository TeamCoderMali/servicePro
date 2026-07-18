<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Prestataire - ServicePro</title>
    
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 1rem;
            position: relative;
            overflow-x: hidden;
        }

        .ambient-glow {
            position: absolute;
            width: 700px;
            height: 700px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 242, 254, 0.12) 0%, rgba(79, 172, 254, 0) 70%);
            filter: blur(120px);
            pointer-events: none;
            z-index: 1;
        }
        .glow-1 { top: -250px; left: -150px; }
        .glow-2 { bottom: -250px; right: -150px; background: radial-gradient(circle, rgba(139, 92, 246, 0.1) 0%, rgba(139, 92, 246, 0) 70%); }

        .register-container {
            width: 100%;
            max-width: 700px;
            z-index: 10;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
            transition: color 0.3s ease;
        }

        .btn-back:hover {
            color: #00F2FE;
        }

        .register-card {
            background: var(--panel-bg);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid var(--panel-border);
            border-radius: 24px;
            padding: 3.5rem 3rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
            position: relative;
            overflow: hidden;
        }

        .register-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--accent-glow);
        }

        .brand-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            background: var(--accent-glow);
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 20px rgba(0, 242, 254, 0.3);
            margin-bottom: 1rem;
        }

        .brand-icon i {
            color: #fff;
            font-size: 1.4rem;
        }

        .brand-title {
            font-size: 1.75rem;
            font-weight: 800;
            background: var(--accent-glow);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 0.5px;
        }

        .brand-subtitle {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin-top: 0.5rem;
        }

        .section-subtitle {
            font-size: 1rem;
            font-weight: 700;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            padding-bottom: 0.5rem;
            margin: 2rem 0 1.25rem 0;
            color: #00F2FE;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        @media (max-width: 600px) {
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
            margin-top: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .btn-submit:hover {
            box-shadow: 0 8px 25px rgba(0, 242, 254, 0.45);
            transform: translateY(-2px);
        }

        .banner {
            padding: 0.85rem 1.15rem;
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .banner-danger {
            background-color: rgba(244, 63, 94, 0.1);
            border: 1px solid rgba(244, 63, 94, 0.2);
            color: #FB7185;
        }
    </style>
</head>
<body>

    <div class="ambient-glow glow-1"></div>
    <div class="ambient-glow glow-2"></div>

    <div class="register-container">
        
        <a href="/" class="btn-back">
            <i class="fa-solid fa-arrow-left"></i>
            Retour à l'accueil
        </a>

        <div class="register-card">
            
            <div class="brand-header">
                <div class="brand-icon">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
                <h1 class="brand-title">Espace Prestataire</h1>
                <p class="brand-subtitle">Rejoignez ServicePro pour proposer vos services de manière déclarée</p>
            </div>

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

            <form action="{{ route('inscription.prestataire') }}" method="POST">
                @csrf
                
                <!-- SECTION 1 : COMPTE UTILISATEUR -->
                <div class="section-subtitle">1. Identifiants de connexion</div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="prenom">Prénom</label>
                        <input type="text" name="prenom" id="prenom" class="form-input" placeholder="Marc" value="{{ old('prenom') }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="nom">Nom</label>
                        <input type="text" name="nom" id="nom" class="form-input" placeholder="Lemoine" value="{{ old('nom') }}" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="email">Adresse Email</label>
                        <input type="email" name="email" id="email" class="form-input" placeholder="marc.lemoine@gmail.com" value="{{ old('email') }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="telephone">Téléphone</label>
                        <input type="text" name="telephone" id="telephone" class="form-input" placeholder="+33698765432" value="{{ old('telephone') }}">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="mot_de_passe">Mot de passe</label>
                        <input type="password" name="mot_de_passe" id="mot_de_passe" class="form-input" placeholder="••••••••" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="mot_de_passe_confirmation">Confirmation</label>
                        <input type="password" name="mot_de_passe_confirmation" id="mot_de_passe_confirmation" class="form-input" placeholder="••••••••" required>
                    </div>
                </div>

                <!-- SECTION 2 : PROFIL PRO & KYC -->
                <div class="section-subtitle">2. Informations Professionnelles & KYC</div>

                <div class="form-row">
                    <div class="form-group" style="grid-column: span 2;">
                        <label class="form-label" for="biographie">Biographie Professionnelle (Présentation pour les clients)</label>
                        <textarea name="biographie" id="biographie" class="form-input" rows="4" placeholder="Décrivez votre expérience, vos spécialités et vos valeurs professionnelles..." required>{{ old('biographie') }}</textarea>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="annees_experience">Années d'expérience professionnelle</label>
                        <input type="number" name="annees_experience" id="annees_experience" class="form-input" placeholder="Ex: 5" value="{{ old('annees_experience') }}" min="0" max="60" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="code_parrainage">Code Parrainage (Facultatif)</label>
                        <input type="text" name="code_parrainage" id="code_parrainage" class="form-input" placeholder="Ex: JEANPARR" value="{{ old('code_parrainage') }}">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="adresse">Adresse de Résidence (Base d'intervention)</label>
                    <input type="text" name="adresse" id="adresse" class="form-input" placeholder="15 Rue Royale" value="{{ old('adresse') }}" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="code_postal">Code Postal</label>
                        <input type="text" name="code_postal" id="code_postal" class="form-input" placeholder="75008" value="{{ old('code_postal') }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="ville">Ville</label>
                        <input type="text" name="ville" id="ville" class="form-input" placeholder="Paris" value="{{ old('ville') }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="pays">Pays</label>
                    <input type="text" name="pays" id="pays" class="form-input" placeholder="France" value="{{ old('pays', 'FR') }}" required>
                </div>

                <button type="submit" class="btn-submit">
                    <span>Soumettre mon dossier Prestataire</span>
                    <i class="fa-solid fa-briefcase"></i>
                </button>

            </form>

        </div>
    </div>

</body>
</html>
