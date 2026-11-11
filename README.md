# OCD Live — plateforme de réservation de lives

Chaîne de télé-achat africaine à la demande (Bovann Group · House of Challenge).
Ce dépôt contient **un seul backend** qui sert à la fois :

- le **site web** (thème Audicast, Blade + Bootstrap) : intro animée du logo sur l’accueil, puis les deux choix « à distance / en présentiel » ;
- l’**administration / régie** (Filament) pour Bovann Group ;
- l’**API v1** consommée par le parcours de réservation du site **et** par la future application mobile iOS / Android.

```
ocd-live/
├── backend/          Laravel 13 · PHP 8.3 · Filament 5 · Sanctum
│   ├── app/Services/Booking     moteur de réservation (créneaux, blocage 10 min, états)
│   ├── app/Services/Payments    paiement : manuel (lancement) + CinetPay (agrégateur)
│   ├── app/Filament             administration (réservations, paiements, studio, formules)
│   ├── routes/api.php           API v1 (site + mobile)
│   └── tests/Feature            tests du parcours complet
├── docs/
│   ├── API.md                   contrat de l’API pour l’application mobile
│   └── DEPLOIEMENT.md           mise en production (VPS, file d’attente, cron, sauvegardes)
└── mobile/           (à venir) application Flutter iOS + Android
```

## Démarrer en local (Windows / XAMPP ou autre)

Prérequis : PHP 8.3 avec les extensions `intl`, `pdo_mysql`, `gd`, `zip` ; Composer ; MySQL / MariaDB
(celui de XAMPP convient : MariaDB 10.4+).

Créer la base et son utilisateur (console MySQL ou phpMyAdmin) :

```sql
CREATE DATABASE ocdlive CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'ocdlive'@'localhost' IDENTIFIED BY 'un-mot-de-passe-solide';
GRANT ALL PRIVILEGES ON ocdlive.* TO 'ocdlive'@'localhost';
```

```bash
cd backend
composer install
cp .env.example .env            # renseigner DB_PASSWORD, puis les numéros, e-mails…
php artisan key:generate
php artisan migrate --seed      # formules, horaires du studio, compte admin (mot de passe affiché)
php artisan db:seed --class=DemoSeeder   # facultatif : réservations de démonstration
php artisan serve
```

Sans MySQL sous la main, `DB_CONNECTION=sqlite` fonctionne aussi (fichier `database/database.sqlite`).

- Site : http://127.0.0.1:8000
- Administration : http://127.0.0.1:8000/admin
- Tests : `php artisan test` (SQLite en mémoire, aucune base à préparer). Pour les rejouer sur MySQL / MariaDB,
  créer une base `ocdlive_test` et lancer les tests avec `DB_CONNECTION=mariadb DB_DATABASE=ocdlive_test` dans l’environnement.

En local, les e-mails sont écrits dans `storage/logs/laravel.log` et les messages WhatsApp
sont journalisés tant que `WHATSAPP_ENABLED=false`.

## Ce qui est livré (MVP du 1er décembre)

| Bloc | Contenu |
|---|---|
| Choisir | Intro animée du logo, puis fenêtre à deux grands choix (à distance / en présentiel), 6 formules. `/?intro=1` rejoue l’intro |
| Réserver | Formulaire sur une seule page : mode, date et heure (seuls les créneaux libres sont proposés, en temps réel), formule, coordonnées |
| Bloquer | Créneau bloqué 10 min pendant le paiement ; **zéro double réservation** (verrou + index unique + contrainte PostgreSQL) |
| Payer | T-Money / Flooz en mode manuel (référence vérifiée par l’équipe), CinetPay prêt à activer, webhooks signés et idempotents |
| Valider | Validation éditoriale, refus, annulation, replanification, séance recréditée automatiquement |
| Notifier | E-mail + WhatsApp + cloche de l’administration ; rappels J-3, J-1, H-2 ; fichier agenda (.ics) |
| Préparer | Page de suivi sans compte, checklist, **test de connexion** caméra/micro/débit pour le live à distance |
| Espace vendeur | Connexion par code e-mail (sans mot de passe), séances prépayées des packs |
| Mesurer | Journal d’événements (clics Appeler / WhatsApp, étapes du parcours) pour le futur fil « Découvrir » |

## Points à fournir par Bovann Group

1. **Prix définitifs** des 5 formules autres que la séance unique (15 000 FCFA) — modifiables dans *Administration › Formules*.
2. **Numéros T-Money / Flooz** et nom du compte à afficher (`.env`).
3. **Horaires et capacité du studio** — *Administration › Horaires du studio* (par défaut : lundi–samedi, 5 lives/jour).
4. **Compte marchand** chez un agrégateur (RCCM, NIF, RIB) pour activer le paiement automatique.
5. **WhatsApp Business** : numéro, jeton Meta et modèles de messages approuvés.
6. Photos réelles du studio pour remplacer les images de démonstration du thème.
