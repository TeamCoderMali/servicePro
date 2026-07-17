@extends('admin.layouts.app')

@section('title', 'Instruction de Dossier KYC')
@section('subtitle')
    Dossier de {{ $dossier->utilisateur->prenom }} {{ $dossier->utilisateur->nom }}
@endsection

@section('styles')
<style>
    .kyc-layout {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
    }

    @media (max-width: 900px) {
        .kyc-layout {
            grid-template-columns: 1fr;
        }
    }

    .detail-list {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.03);
        padding-bottom: 0.75rem;
    }

    .detail-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-value {
        font-size: 1rem;
        font-weight: 500;
    }

    .kyc-decision-box {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .decision-buttons {
        display: flex;
        gap: 1rem;
    }

    .action-choice {
        flex: 1;
        cursor: pointer;
        padding: 1.25rem;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid var(--panel-border);
        text-align: center;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
    }

    .action-choice i {
        font-size: 1.5rem;
    }

    .choice-approve:hover, .action-choice.selected-approve {
        border-color: var(--accent-green);
        background: rgba(16, 185, 129, 0.05);
        color: #34D399;
    }

    .choice-reject:hover, .action-choice.selected-reject {
        border-color: var(--accent-pink);
        background: rgba(244, 63, 94, 0.05);
        color: #FB7185;
    }

    #rejet-reason-container {
        display: none;
        animation: slideDown 0.3s ease forwards;
    }
</style>
@endsection

@section('content')

    <div class="flex-between">
        <a href="{{ route('admin.kyc.index') }}" class="btn btn-secondary btn-sm">
            <i class="fa-solid fa-arrow-left"></i>
            Retour à la liste
        </a>
    </div>

    <div class="kyc-layout">
        
        <!-- Informations du prestataire -->
        <div class="card">
            <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">Informations du profil</h2>
            
            <div class="detail-list">
                
                <div class="detail-item">
                    <span class="detail-label">Identité</span>
                    <span class="detail-value">{{ $dossier->utilisateur->prenom }} {{ $dossier->utilisateur->nom }}</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Adresse Email</span>
                    <span class="detail-value">{{ $dossier->utilisateur->email }}</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Téléphone</span>
                    <span class="detail-value">{{ $dossier->utilisateur->telephone ?? 'Non renseigné' }}</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Adresse d'intervention</span>
                    <span class="detail-value">
                        {{ $dossier->adresse ?? 'N/A' }}<br>
                        {{ $dossier->code_postal }} {{ $dossier->ville }} ({{ $dossier->pays }})
                    </span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Expérience déclarée</span>
                    <span class="detail-value">{{ $dossier->annees_experience }} ans</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Biographie</span>
                    <span class="detail-value" style="font-style: italic; line-height: 1.5;">
                        "{{ $dossier->biographie ?? 'Aucune biographie rédigée.' }}"
                    </span>
                </div>

            </div>
        </div>

        <!-- Décision administrative -->
        <div class="card kyc-decision-box">
            <h2 style="font-size: 1.25rem; font-weight: 700;">Décision administrative</h2>
            
            @if($dossier->statut_kyc->value === 'en_attente')
                
                <form action="{{ route('admin.kyc.valider', $dossier->id) }}" method="POST" id="kyc-form">
                    @csrf
                    
                    <input type="hidden" name="action" id="action-input" value="">

                    <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem;">
                        Veuillez examiner attentivement le profil ci-contre. Choisissez d'approuver ou de rejeter le profil prestataire.
                    </p>

                    <div class="decision-buttons">
                        <div class="action-choice choice-approve" onclick="selectAction('approuver')">
                            <i class="fa-solid fa-circle-check"></i>
                            <span style="font-weight: 600;">Approuver</span>
                        </div>
                        <div class="action-choice choice-reject" onclick="selectAction('rejeter')">
                            <i class="fa-solid fa-circle-xmark"></i>
                            <span style="font-weight: 600;">Rejeter</span>
                        </div>
                    </div>

                    <!-- Motif de rejet obligatoire en cas de rejet -->
                    <div id="rejet-reason-container" class="form-group" style="margin-top: 1.5rem;">
                        <label for="motif_rejet">Motif du rejet (Sera visible par le prestataire)</label>
                        <textarea name="motif_rejet" id="motif_rejet" class="form-control" rows="4" placeholder="Ex: Les documents d'identité sont illisibles ou le profil manque de professionnalisme. Veuillez soumettre à nouveau..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1.5rem;" id="submit-btn" disabled>
                        Enregistrer la décision
                    </button>
                </form>

            @else
                
                <!-- Si déjà traité -->
                <div style="text-align: center; padding: 2rem 0; display: flex; flex-direction: column; align-items: center; gap: 1rem;">
                    <i class="fa-solid @if($dossier->statut_kyc->value === 'approuve') fa-circle-check @else fa-circle-xmark @endif" 
                       style="font-size: 3rem; color: @if($dossier->statut_kyc->value === 'approuve') var(--accent-green) @else var(--accent-pink) @endif"></i>
                    
                    <div>
                        <h3 style="font-size: 1.2rem; font-weight: 700; margin-bottom: 0.25rem;">
                            Dossier {{ $dossier->statut_kyc->value }}
                        </h3>
                        <p style="color: var(--text-muted); font-size: 0.9rem;">
                            Ce dossier a été traité le <strong>{{ $dossier->kyc_verifie_le ? $dossier->kyc_verifie_le->format('d/m/Y à H:i') : 'N/A' }}</strong>
                            par <strong>{{ $dossier->kycVerificateur ? $dossier->kycVerificateur->prenom . ' ' . $dossier->kycVerificateur->nom : 'le Système' }}</strong>.
                        </p>
                    </div>
                </div>

            @endif

        </div>

    </div>

@endsection

@section('scripts')
<script>
    function selectAction(action) {
        // Enregistrer la valeur
        document.getElementById('action-input').value = action;
        
        // Gérer les styles des boutons
        const appBtn = document.querySelector('.choice-approve');
        const rejBtn = document.querySelector('.choice-reject');
        
        if (action === 'approuver') {
            appBtn.classList.add('selected-approve');
            rejBtn.classList.remove('selected-reject');
            document.getElementById('rejet-reason-container').style.display = 'none';
            document.getElementById('motif_rejet').required = false;
        } else {
            rejBtn.classList.add('selected-reject');
            appBtn.classList.remove('selected-approve');
            document.getElementById('rejet-reason-container').style.display = 'block';
            document.getElementById('motif_rejet').required = true;
        }
        
        // Activer le bouton de soumission
        document.getElementById('submit-btn').disabled = false;
    }
</script>
@endsection
