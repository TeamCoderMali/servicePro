<?php

/**
 * ============================================================
 * SEEDER : Initialise le catalogue de catégories de services
 * ============================================================
 *
 * POURQUOI CE FICHIER EXISTE :
 * Fournit un jeu de données initial de catégories et sous-catégories
 * indispensables pour tester la création de services par les prestataires
 * et la recherche par les clients.
 *
 * ============================================================
 */

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Domain\Categorie\Models\Categorie;

class CategorieSeeder extends Seeder
{
    /**
     * Lance l'insertion.
     */
    public function run(): void
    {
        $categories = [
            [
                'nom' => 'Ménage & Services à domicile',
                'slug' => 'menage-services-a-domicile',
                'description' => 'Ménage, repassage, nettoyage de vitres et entretien courant.',
                'icone' => 'fa-broom',
                'enfants' => [
                    [
                        'nom' => 'Nettoyage régulier de maison',
                        'slug' => 'nettoyage-regulier-maison',
                        'description' => 'Entretien hebdomadaire ou mensuel de votre logement.',
                    ],
                    [
                        'nom' => 'Lavage de vitres professionnel',
                        'slug' => 'lavage-vitres-professionnel',
                        'description' => 'Vitres intérieures, extérieures et baies vitrées.',
                    ]
                ]
            ],
            [
                'nom' => 'Bâtiment & Rénovation',
                'slug' => 'batiment-renovation',
                'description' => 'Travaux de plomberie, électricité, peinture et bricolage.',
                'icone' => 'fa-hammer',
                'enfants' => [
                    [
                        'nom' => 'Dépannage plomberie',
                        'slug' => 'depannage-plomberie',
                        'description' => 'Réparation de fuites, robinetterie et canalisations.',
                    ],
                    [
                        'nom' => 'Petits travaux électricité',
                        'slug' => 'petits-travaux-electricite',
                        'description' => 'Pose de prises, luminaires ou interrupteurs.',
                    ]
                ]
            ],
            [
                'nom' => 'Informatique & Freelance',
                'slug' => 'informatique-freelance',
                'description' => 'Création de sites web, graphisme, traduction et cours à distance.',
                'icone' => 'fa-laptop',
                'enfants' => [
                    [
                        'nom' => 'Développement site WordPress',
                        'slug' => 'developpement-site-wordpress',
                        'description' => 'Création, optimisation et mise en ligne de votre site vitrine.',
                    ],
                    [
                        'nom' => 'Cours de soutien scolaire',
                        'slug' => 'cours-soutien-scolaire',
                        'description' => 'Maths, physique ou anglais à distance.',
                    ]
                ]
            ]
        ];

        foreach ($categories as $catData) {
            // Crée ou récupère la catégorie racine
            $parent = Categorie::firstOrCreate(
                ['slug' => $catData['slug']],
                [
                    'nom' => $catData['nom'],
                    'description' => $catData['description'],
                    'icone' => $catData['icone'],
                    'est_active' => true,
                    'ordre_affichage' => 0
                ]
            );

            // Crée ses enfants (sous-catégories)
            if (isset($catData['enfants'])) {
                foreach ($catData['enfants'] as $enfantData) {
                    Categorie::firstOrCreate(
                        ['slug' => $enfantData['slug']],
                        [
                            'parent_id' => $parent->id,
                            'nom' => $enfantData['nom'],
                            'description' => $enfantData['description'],
                            'est_active' => true,
                            'ordre_affichage' => 0
                        ]
                    );
                }
            }
        }
    }
}
