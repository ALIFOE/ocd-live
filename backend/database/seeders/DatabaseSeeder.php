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
        $this->call(ActualiteSeeder::class);
        $this->seedAdmin();
    }

    /**
     * Formules d'inscription aux événements. Les prix et intitulés sont des
     * valeurs de départ, à ajuster dans l'administration (Formules).
     */
    private function seedPackages(): void
    {
        $both = ['presentiel', 'distance'];

        $packages = [
            [
                'slug' => 'inscription-simple', 'name' => 'Inscription simple', 'sort_order' => 1,
                'tagline' => 'Participation individuelle à un événement',
                'sessions_count' => 1, 'price' => 5000, 'validity_days' => null, 'modes' => $both,
                'features' => ['Accès à l’événement choisi', 'Support de l’enseignement', 'Pause fraternelle'],
            ],
            [
                'slug' => 'inscription-couple', 'name' => 'Inscription couple', 'sort_order' => 2, 'is_featured' => true,
                'tagline' => 'Deux participants, un tarif avantageux',
                'sessions_count' => 1, 'price' => 8000, 'validity_days' => null, 'modes' => $both,
                'features' => ['Accès pour 2 personnes', 'Support pour chacun', 'Pause fraternelle'],
            ],
            [
                'slug' => 'inscription-jeune', 'name' => 'Jeune / étudiant', 'sort_order' => 3,
                'tagline' => 'Tarif réduit sur présentation d’une carte',
                'sessions_count' => 1, 'price' => 2000, 'validity_days' => null, 'modes' => $both,
                'features' => ['Accès à l’événement choisi', 'Support de l’enseignement', 'Pause fraternelle'],
            ],
            [
                'slug' => 'participation-en-ligne', 'name' => 'Participation en ligne', 'sort_order' => 4,
                'tagline' => 'Suivez l’événement par visioconférence',
                'sessions_count' => 1, 'price' => 3000, 'validity_days' => null, 'modes' => ['distance'],
                'features' => ['Lien de connexion envoyé par e-mail / WhatsApp', 'Questions en direct', 'Replay 7 jours si disponible'],
            ],
            [
                'slug' => 'retraite-jeunes', 'name' => 'Retraite des jeunes', 'sort_order' => 5,
                'tagline' => 'Journée complète, repas inclus',
                'sessions_count' => 1, 'price' => 10000, 'validity_days' => null, 'modes' => ['presentiel'],
                'features' => ['Accès à la journée', 'Repas de midi', 'Livret de la retraite'],
            ],
            [
                'slug' => 'carte-4-places', 'name' => 'Carte 4 places', 'sort_order' => 7,
                'tagline' => 'Quatre entrées pour votre famille ou votre groupe',
                'sessions_count' => 4, 'price' => 15000, 'validity_days' => 90, 'modes' => $both,
                'features' => ['4 entrées au choix', 'Prix par entrée réduit', 'Valable 90 jours', 'Transmissible à vos proches'],
            ],
            [
                'slug' => 'seminaire-couples', 'name' => 'Séminaire des couples', 'sort_order' => 6,
                'tagline' => 'Journée pour les couples, repas inclus',
                'sessions_count' => 1, 'price' => 15000, 'validity_days' => null, 'modes' => ['presentiel'],
                'features' => ['Accès pour le couple', 'Repas de midi', 'Ateliers pratiques', 'Support du séminaire'],
            ],
        ];

        foreach ($packages as $data) {
            Package::query()->updateOrCreate(['slug' => $data['slug']], $data + ['currency' => 'XOF', 'is_active' => true]);
        }
    }

    /**
     * Gabarit de départ : lundi à samedi, 5 sessions par jour
     * (durée 1 h 30 + 30 min de tampon). À ajuster dans l'administration.
     */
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
        $email = env('OCD_ADMIN_SEED_EMAIL', 'admin@eglise-shalom.tg');
        if (User::query()->where('email', $email)->exists()) {
            return;
        }

        $password = env('OCD_ADMIN_SEED_PASSWORD') ?: Str::password(16, symbols: false);

        User::create([
            'name' => 'Administrateur SHALOM',
            'email' => $email,
            'role' => UserRole::Admin,
            'password' => $password,
            'email_verified_at' => now(),
        ]);

        $this->command?->warn("Compte admin créé : {$email} / {$password} (changez-le après la première connexion).");
    }
}
