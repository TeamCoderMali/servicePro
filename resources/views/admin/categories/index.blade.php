@extends('admin.layouts.app')

@section('title', 'Gestion des Catégories')
@section('subtitle', 'Créez et organisez le catalogue des métiers et services disponibles pour les clients.')

@section('styles')
<style>
    .cat-layout {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 2rem;
        align-items: start;
    }

    @media (max-width: 900px) {
        .cat-layout {
            grid-template-columns: 1fr;
        }
    }

    /* Category Tree styling */
    .category-tree {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .category-root {
        border: 1px solid var(--panel-border);
        border-radius: 16px;
        padding: 1.25rem;
        background: rgba(255, 255, 255, 0.01);
    }

    .category-root-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.03);
        margin-bottom: 1rem;
    }

    .category-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.15rem;
        font-weight: 700;
    }

    .category-title i {
        color: #00F2FE;
        font-size: 1.25rem;
    }

    .children-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        padding-left: 2rem;
    }

    .category-child {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.75rem 1rem;
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid var(--panel-border);
        border-radius: 10px;
        font-size: 0.95rem;
    }

    /* Inline Edit Accordions */
    details.edit-accordion {
        background: none;
        border: none;
        padding: 0;
    }

    details.edit-accordion summary {
        list-style: none;
        cursor: pointer;
        outline: none;
        font-size: 0.85rem;
        color: var(--text-muted);
        transition: color 0.3s ease;
    }

    details.edit-accordion summary:hover {
        color: #00F2FE;
    }

    details.edit-accordion summary::-webkit-details-marker {
        display: none;
    }

    .edit-form-box {
        margin-top: 1rem;
        background: rgba(0, 0, 0, 0.2);
        border-radius: 12px;
        padding: 1.25rem;
        border: 1px solid rgba(255, 255, 255, 0.03);
        animation: slideDown 0.3s ease forwards;
        text-align: left;
    }
</style>
@endsection

@section('content')

    <div class="cat-layout">
        
        <!-- Formulaire de création (Panneau Gauche) -->
        <div class="card">
            <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem;">
                <i class="fa-solid fa-plus" style="color: #00F2FE; margin-right: 0.5rem;"></i>
                Créer une catégorie
            </h2>

            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="nom">Nom de la catégorie</label>
                    <input type="text" name="nom" id="nom" class="form-control" placeholder="Ex: Dépannage plomberie" required>
                </div>

                <div class="form-group">
                    <label for="parent_id">Catégorie parente</label>
                    <select name="parent_id" id="parent_id" class="form-control">
                        <option value="">-- Aucune (Catégorie Racine) --</option>
                        @foreach($categoriesRacines as $racine)
                            <option value="{{ $racine->id }}">{{ $racine->nom }}</option>
                        @endforeach
                    </select>
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.25rem;">
                        Sélectionnez une catégorie parente pour créer une sous-catégorie.
                    </p>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="3" placeholder="Description courte des services associés..."></textarea>
                </div>

                <div class="form-group">
                    <label for="icone">Classe de l'icône (FontAwesome)</label>
                    <input type="text" name="icone" id="icone" class="form-control" placeholder="Ex: fa-broom, fa-hammer, fa-laptop">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                    Créer la catégorie
                </button>

            </form>
        </div>

        <!-- Catalogue des Catégories (Arborescence) (Panneau Droite) -->
        <div class="card">
            <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: space-between;">
                <span>Catalogue arborescent</span>
                <span class="badge badge-info">{{ \App\Domain\Categorie\Models\Categorie::count() }} catégories</span>
            </h2>

            <div class="category-tree">
                
                @forelse($categoriesRacines as $racine)
                    <div class="category-root">
                        
                        <!-- Ligne Catégorie Racine -->
                        <div class="category-root-header">
                            <div class="category-title">
                                <i class="fa-solid {{ $racine->icone }}"></i>
                                <span>{{ $racine->nom }}</span>
                            </div>
                            
                            <!-- Option Edition Racine -->
                            <details class="edit-accordion">
                                <summary><i class="fa-solid fa-pen-to-square"></i> Modifier</summary>
                                <div class="edit-form-box">
                                    <form action="{{ route('admin.categories.modifier', $racine->id) }}" method="POST">
                                        @csrf
                                        
                                        <div class="form-group">
                                            <label for="nom_edit_{{ $racine->id }}">Nom</label>
                                            <input type="text" name="nom" id="nom_edit_{{ $racine->id }}" class="form-control" value="{{ $racine->nom }}" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="desc_edit_{{ $racine->id }}">Description</label>
                                            <textarea name="description" id="desc_edit_{{ $racine->id }}" class="form-control" rows="2">{{ $racine->description }}</textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="icon_edit_{{ $racine->id }}">Icône</label>
                                            <input type="text" name="icone" id="icon_edit_{{ $racine->id }}" class="form-control" value="{{ $racine->icone }}">
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-sm" style="width: 100%;">Enregistrer</button>
                                    </form>
                                </div>
                            </details>

                        </div>

                        <!-- Ligne Sous-Catégories Enfants -->
                        <div class="children-list">
                            @forelse($racine->sousCategories as $enfant)
                                <div class="category-child">
                                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                                        <i class="fa-solid fa-caret-right" style="color: var(--text-muted);"></i>
                                        <strong>{{ $enfant->nom }}</strong>
                                    </div>

                                    <!-- Option Edition Enfant -->
                                    <details class="edit-accordion">
                                        <summary><i class="fa-solid fa-pen-to-square"></i> Modifier</summary>
                                        <div class="edit-form-box">
                                            <form action="{{ route('admin.categories.modifier', $enfant->id) }}" method="POST">
                                                @csrf
                                                
                                                <div class="form-group">
                                                    <label for="nom_edit_{{ $enfant->id }}">Nom</label>
                                                    <input type="text" name="nom" id="nom_edit_{{ $enfant->id }}" class="form-control" value="{{ $enfant->nom }}" required>
                                                </div>

                                                <div class="form-group">
                                                    <label for="desc_edit_{{ $enfant->id }}">Description</label>
                                                    <textarea name="description" id="desc_edit_{{ $enfant->id }}" class="form-control" rows="2">{{ $enfant->description }}</textarea>
                                                </div>

                                                <button type="submit" class="btn btn-primary btn-sm" style="width: 100%;">Enregistrer</button>
                                            </form>
                                        </div>
                                    </details>

                                </div>
                            @empty
                                <div style="color: var(--text-muted); font-size: 0.85rem; font-style: italic;">
                                    Aucune sous-catégorie pour le moment.
                                </div>
                            @endforelse
                        </div>

                    </div>
                @empty
                    <p style="text-align: center; color: var(--text-muted); padding: 2rem 0;">Aucune catégorie dans la base de données. Créez-en une à gauche !</p>
                @endforelse

            </div>
        </div>

    </div>

@endsection
