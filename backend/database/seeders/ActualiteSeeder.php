<?php

namespace Database\Seeders;

use App\Models\Actualite;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

/** Quelques actualités de démonstration, modifiables dans l'administration → Contenus → Actualités. */
class ActualiteSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'slug' => 'culte-de-reconnaissance-et-baptemes',
                'title' => 'Culte de reconnaissance et baptêmes de fin d’année',
                'category' => 'Vie d’église',
                'excerpt' => 'Dimanche 20 décembre, l’assemblée se réunira pour un culte d’actions de grâce et célébrera le baptême de nouveaux disciples.',
                'body' => "L’Église Baptiste SHALOM termine l’année dans la louange et l’action de grâce. Le culte de célébration du dimanche 20 décembre sera particulièrement consacré à la reconnaissance pour la fidélité de Dieu tout au long de l’année écoulée.\n\nÀ l’issue de la prédication, plusieurs personnes qui ont suivi le parcours de préparation recevront le baptême par immersion, signe visible de leur union à Christ.\n\n- **Date** : dimanche 20 décembre 2026\n- **Heure** : 8 h 00 – 10 h 30\n- **Lieu** : temple de l’Église Baptiste SHALOM, Lomé\n\nToute l’assemblée est invitée à venir prier pour ces nouveaux baptisés et à partager ensuite un repas fraternel. Que chacun prépare son cœur pour ce moment de joie !",
                'cover_image' => 'assets/img/blog/blog-2-1.jpg',
                'published_at' => '2026-12-14 09:00:00',
                'is_featured' => true,
            ],
            [
                'slug' => 'veillee-de-priere-reveille-toi-eglise',
                'title' => 'Veillée de prière « Réveille-toi, Église » : vendredi 18 décembre',
                'category' => 'Annonce',
                'excerpt' => 'Une nuit de prière, de louange et d’intercession pour clôturer l’année et préparer la nouvelle saison.',
                'body' => "L’église vous donne rendez-vous pour une veillée de prière qui durera de 21 h 00 à minuit. Nous prierons pour le réveil spirituel de notre assemblée, pour les familles, pour la jeunesse et pour notre nation.\n\nLe programme comprendra un temps de louange conduit par la chorale, des moments d’intercession en petits groupes et une courte exhortation de la Parole.\n\n> Réveille-toi, toi qui dors, et relève-toi d’entre les morts, et Christ t’éclairera. — Éphésiens 5, 14\n\nVenez nombreux, et invitez vos proches et vos voisins à vivre cette nuit de grâce avec nous.",
                'cover_image' => 'assets/img/blog/blog-2-2.jpg',
                'published_at' => '2026-12-10 18:00:00',
            ],
            [
                'slug' => 'retour-sur-la-retraite-des-jeunes',
                'title' => 'Retour sur la retraite spirituelle des jeunes',
                'category' => 'Jeunesse',
                'excerpt' => 'Enseignements, ateliers, sport et témoignages : les jeunes de SHALOM ont vécu une journée forte en bénédictions.',
                'body' => "La Jeunesse SHALOM s’est retrouvée pour une journée de retraite spirituelle sur le thème « Un cœur pur, une vie utile ». Les jeunes ont participé à des ateliers sur la prière personnelle, la gestion du temps et le service dans l’église.\n\nPlusieurs témoignages ont été partagés : des jeunes ont exprimé leur désir de s’engager davantage dans la lecture de la Parole et dans les projets solidaires du groupe.\n\nMerci à tous les animateurs, aux parents et aux membres qui ont soutenu cette journée. Les rencontres de la jeunesse reprennent chaque samedi après-midi.",
                'cover_image' => 'assets/img/blog/blog-2-3.jpg',
                'published_at' => '2026-12-03 12:00:00',
            ],
            [
                'slug' => 'inscriptions-convention-baptiste-du-togo',
                'title' => 'Ouverture des inscriptions pour la Convention Baptiste du Togo',
                'category' => 'Événement',
                'excerpt' => 'La session annuelle de la Convention Baptiste du Togo se tiendra le 27 décembre. Les inscriptions sont ouvertes.',
                'body' => "Les églises membres de la Convention Baptiste du Togo se retrouveront pour leur session annuelle le samedi 27 décembre 2026. Ce sera un temps de communion fraternelle, de rapports et d’orientations pour l’année à venir.\n\nLes personnes qui souhaitent y participer peuvent s’inscrire dès maintenant en ligne depuis la page Événements du site ou auprès du secrétariat de l’église.\n\n- **Date** : samedi 27 décembre 2026\n- **Heure** : 9 h 00 – 16 h 00\n- **Inscription** : en ligne ou au secrétariat\n\nPrions pour que cette session soit un temps de bénédiction et d’unité pour toutes les églises baptistes du Togo.",
                'cover_image' => 'assets/img/blog/blog-2-4.png',
                'published_at' => '2026-11-26 08:00:00',
            ],
        ];

        foreach ($items as $item) {
            $data = $item;
            $data['published_at'] = CarbonImmutable::parse($item['published_at']);
            $data['is_published'] = true;
            $data['is_featured'] = $item['is_featured'] ?? false;

            Actualite::query()->updateOrCreate(['slug' => $item['slug']], $data);
        }
    }
}
