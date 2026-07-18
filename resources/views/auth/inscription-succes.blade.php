<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription réussie - ServicePro</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bg-primary: #060813;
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
            padding: 2rem 1rem;
            position: relative;
            overflow: hidden;
        }

        .ambient-glow {
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 242, 254, 0.1) 0%, rgba(79, 172, 254, 0) 70%);
            filter: blur(100px);
            pointer-events: none;
            z-index: 1;
        }
        .glow-1 { top: -200px; left: -100px; }

        .succes-container {
            width: 100%;
            max-width: 550px;
            z-index: 10;
            text-align: center;
        }

        .succes-card {
            background: var(--panel-bg);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid var(--panel-border);
            border-radius: 24px;
            padding: 4rem 3rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
            position: relative;
        }

        .succes-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--accent-glow);
        }

        .succes-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(16, 185, 129, 0.08);
            border: 1px solid rgba(16, 185, 129, 0.2);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #34D399;
            margin-bottom: 2rem;
            box-shadow: 0 0 30px rgba(16, 185, 129, 0.15);
        }

        .succes-title {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 1rem;
        }

        .succes-desc {
            color: var(--text-muted);
            font-size: 1.05rem;
            line-height: 1.6;
            margin-bottom: 2.5rem;
        }

        .credentials-box {
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.03);
            border-radius: 14px;
            padding: 1.25rem;
            margin-bottom: 2.5rem;
            font-family: monospace;
            text-align: left;
            font-size: 0.95rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .btn-home {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background: var(--accent-glow);
            color: #fff;
            text-decoration: none;
            padding: 0.85rem 2rem;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1rem;
            box-shadow: 0 5px 20px rgba(0, 242, 254, 0.3);
            transition: all 0.3s ease;
        }

        .btn-home:hover {
            box-shadow: 0 8px 25px rgba(0, 242, 254, 0.45);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <div class="ambient-glow glow-1"></div>

    <div class="succes-container">
        <div class="succes-card">
            
            <div class="succes-icon">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <h1 class="succes-title">Compte créé avec succès !</h1>
            
            <p class="succes-desc">
                {{ session('success') }}
            </p>

            <div class="credentials-box">
                <div><span style="color: var(--text-muted);">Type de compte :</span> {{ strtoupper(session('type')) }}</div>
                <div><span style="color: var(--text-muted);">Adresse Email :</span> {{ session('email') }}</div>
                @if(session('type') === 'client')
                    <div style="color: #34D399; font-weight: bold;"><span style="color: var(--text-muted);">Solde Offert :</span> 150,00 €</div>
                @else
                    <div style="color: #FBBF24;"><span style="color: var(--text-muted);">Dossier KYC :</span> EN ATTENTE ADMIN</div>
                @endif
            </div>

            <a href="/" class="btn-home">
                <i class="fa-solid fa-house"></i>
                Retour à l'accueil
            </a>

        </div>
    </div>

</body>
</html>
