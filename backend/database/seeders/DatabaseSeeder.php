<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Package;
use App\Models\StudioSlot;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedPackages();
        $this->seedStudioSlots();
        $this->seedAdmin();
    }

    /**
     * Les 6 formules évoquées dans la vidéo. Seul le prix de la séance unique
     * (15 000 FCFA) est cité : les autres prix sont PROVISOIRES, à fixer par
     * Bovann Group dans l'administration (Formules).
     */
    private function seedPackages(): void
    {
        $both = ['presentiel', 'distance'];

        $packages = [
            [
                'slug' => 'seance-unique', 'name' => 'Séance unique', 'sort_order' => 1,
                'tagline' => 'Un live de 1 h 30 pour présenter vos produits',
                'sessions_count' => 1, 'price' => 15000, 'validity_days' => null, 'modes' => $both,
                'features' => ['1 live de 1 h 30', 'Régie et caméras du studio', 'Bandeau produit, prix et téléphone', 'Diffusion sur House of Challenge'],
            ],
            [
                'slug' => 'pack-4-seances', 'name' => 'Pack 4 séances', 'sort_order' => 2, 'is_featured' => true,
                'tagline' => 'Un live par semaine pendant un mois, à prix réduit',
                'sessions_count' => 4, 'price' => 50000, 'validity_days' => 60, 'modes' => $both,
                'features' => ['4 lives de 1 h 30', 'Prix par live réduit', 'Créneaux à choisir librement', 'Valable 60 jours'],
            ],
            [
                'slug' => 'pack-promotion', 'name' => 'Pack Promotion', 'sort_order' => 3,
                'tagline' => 'Votre live mis en avant sur le site',
                'sessions_count' => 1, 'price' => 25000, 'validity_days' => null, 'modes' => $both,
                'features' => ['1 live de 1 h 30', 'Mise en avant sur la page d’accueil', 'Lien direct vers votre WhatsApp', 'Diffusion sur House of Challenge'],
            ],
            [
                'slug' => 'pack-annonce', 'name' => 'Pack Annonce', 'sort_order' => 4,
                'tagline' => 'Bovann annonce votre live en vidéo avant votre passage',
                'sessions_count' => 1, 'price' => 35000, 'validity_days' => null, 'modes' => $both, 'includes_announcement' => true,
                'features' => ['Vidéo d’annonce par Bovann', '1 live de 1 h 30', 'Publication sur le compte House of Challenge', 'Audience préparée avant le direct'],
            ],
            [
                'slug' => 'pack-mensuel', 'name' => 'Pack Mensuel', 'sort_order' => 5,
                'tagline' => 'Des lives réguliers pendant tout un mois',
                'sessions_count' => 8, 'price' => 90000, 'validity_days' => 31, 'modes' => $both,
                'features' => ['8 lives de 1 h 30', 'Deux passages par semaine', 'Priorité sur les créneaux', 'Valable 31 jours'],
            ],
            [
                'slug' => 'distance-animatrice', 'name' => 'Distance + Animatrice', 'sort_order' => 6,
                'tagline' => 'Vous êtes loin ? Une animatrice dédiée porte votre live au studio',
                'sessions_count' => 1, 'price' => 25000, 'validity_days' => null, 'modes' => ['distance'],
                'features' => ['1 live à distance de 1 h 30', 'Animatrice dédiée au studio', 'Test de connexion la veille', 'Depuis l’Afrique ou le monde'],
            ],
        ];

        foreach ($packages as $data) {
            Package::query()->updateOrCreate(['slug' => $data['slug']], $data + ['currency' => 'XOF', 'is_active' => true]);
        }
    }

    /** Gabarit provisoire : lundi → samedi, 5 lives par jour (1 h 30 + 30 min de tampon). */
    private function seedStudioSlots(): void
    {
        foreach (range(1, 6) as $weekday) {
            foreach (['09:00', '11:00', '14:00', '16:00', '18:00'] as $time) {
                StudioSlot::query()->firstOrCreate(['weekday' => $weekday, 'start_time' => $time], ['is_active' => true]);
            }
        }
    }

    private function seedAdmin(): void
    {
        $email = env('OCD_ADMIN_SEED_EMAIL', 'admin@ocdlive.tg');
        if (User::query()->where('email', $email)->exists()) {
            return;
        }

        $password = env('OCD_ADMIN_SEED_PASSWORD') ?: Str::password(16, symbols: false);

        User::create([
            'name' => 'Administrateur OCD Live',
            'email' => $email,
            'role' => UserRole::Admin,
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $this->command?->warn("Compte admin créé : {$email} / {$password} (changez-le après la première connexion).");
    }
}
