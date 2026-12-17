# Église Baptiste SHALOM — site et gestion des inscriptions

Site officiel de l’**Église Baptiste SHALOM** (Convention Baptiste du Togo · Association AGAPE) :
présentation de l’église, événements, prédications, dons et **inscriptions en ligne aux événements**
avec paiement Mobile Money.

Ce dépôt contient **un seul backend Laravel** qui sert à la fois :

- le **site public** (thème Audicast adapté, Blade + Bootstrap) : accueil, Qui sommes-nous ?,
  Nos églises, Nos ministères (une page par ministère), Groupes de maison, Formations, Témoignages,
  Servir, C.S.A. (signalement des abus), **Actualités**, Espace médias, Prédications, Événements,
  Dons, FAQ, Contact, Conditions générales, Confidentialité ;
- le **parcours d’inscription** (`/inscription`) : choix de la participation (sur place / en ligne),
  de la date, de la formule, puis coordonnées ; suivi sans compte via `/inscription/{référence}` ;
- l’**administration** (Filament) pour l’équipe de l’église : inscriptions, paiements, formules,
  horaires des événements, **actualités** (publication, mise à la une, image), églises locales & groupes, messages de contact ;
- l’**API v1** (`/api/v1`) consommée par le site **et** par la future application mobile.

```
ocd-live/
├── backend/          Laravel 13 · PHP 8.3 · Filament 5 · Sanctum
│   ├── config/eglise.php       textes du site (identité, cultes, ministères, événements, dons, FAQ, contact)
│   ├── config/ocdlive.php      réglages techniques (modes, délais, paiements, contacts, pays)
│   ├── app/Services/Booking    moteur d’inscription (horaires, blocage 10 min, états)
│   ├── app/Services/Payments   paiement : manuel (T-Money / Flooz) + CinetPay (agrégateur)
│   ├── app/Filament            administration (inscriptions, paiements, formules, horaires)
│   ├── routes/web.php          pages publiques et espace membre
│   ├── routes/api.php          API v1 (site + mobile)
│   └── tests/Feature           tests du parcours complet
├── docs/
│   ├── API.md                  contrat de l’API pour l’application mobile
│   ├── DEPLOIEMENT.md          mise en production (VPS, file d’attente, cron, sauvegardes)
│   ├── DEPLOIEMENT-CPANEL.md   mise en production sur hébergement mutualisé cPanel
│   └── DEPLOIEMENT-HOSTINGER.md   mise en production sur Hostinger (sous-domaine, hPanel)
└── mobile/           (à venir) application Flutter iOS + Android
```

## Adapter le contenu de l’église

Tous les textes éditoriaux sont dans **`backend/config/eglise.php`**. Les mentions `[À COMPLÉTER]`
signalent les informations à fournir par l’église :

| Clé | À compléter |
|---|---|
| `pasteur`, `equipe` | nom du pasteur, titre, membres de l’équipe et responsables |
| `ministeres` | responsables de chaque ministère (et jours de réunion si besoin) |
| `groupes` | coordinateur et horaires des groupes de maison |
| `formations`, `nos_eglises`, `servir`, `signalement` | informations pratiques, adresses, contacts C.S.A. |
| `temoignages` | témoignages réels (avec l’accord des personnes citées) |
| `predications` | nom du prédicateur et liens YouTube / audio réels |
| `evenements` | dates, lieux, horaires et conditions d’entrée réels |
| `dons` | numéros T-Money / Flooz, IBAN et régime fiscal |
| `contact` | adresse exacte, quartier, téléphone, WhatsApp, e-mail, réseaux sociaux |

Les **actualités** ne sont pas dans `config/eglise.php` : elles se gèrent dans l’administration
(*Contenus › Actualités*) — titre, rubrique, résumé, contenu, image de couverture, date de publication,
article « à la une » (affiché dans le bandeau en haut du site) et statut publié/brouillon.

Compléter aussi `backend/.env` : `OCD_CONTACT_*`, `OCD_ADMIN_EMAIL`, `OCD_MOMO_*` et `OCD_SOCIAL_*`
(les numéros Mobile Money affichés sur le site viennent de `OCD_MOMO_*`).

## Démarrer en local (Windows / XAMPP ou autre)

Prérequis : PHP 8.3 avec les extensions `intl`, `pdo_mysql`, `gd`, `zip` ; Composer ; MySQL / MariaDB
(celui de XAMPP convient : MariaDB 10.4+).

Créer la base et son utilisateur (console MySQL ou phpMyAdmin) :

```sql
CREATE DATABASE shalom CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'shalom'@'localhost' IDENTIFIED BY 'un-mot-de-passe-solide';
GRANT ALL PRIVILEGES ON shalom.* TO 'shalom'@'localhost';
```

```bash
cd backend
composer install
cp .env.example .env            # renseigner DB_PASSWORD, puis les numéros, e-mails…
php artisan key:generate
php artisan migrate --seed      # formules, horaires, actualités de démonstration, compte admin (mot de passe affiché)
php artisan db:seed --class=DemoSeeder   # facultatif : inscriptions de démonstration
php artisan serve
```

Sans MySQL sous la main, `DB_CONNECTION=sqlite` fonctionne aussi (fichier `database/database.sqlite`).

- Site : http://127.0.0.1:8000
- Administration : http://127.0.0.1:8000/admin
- Tests : `php artisan test` (SQLite en mémoire, aucune base à préparer). Pour les rejouer sur MySQL / MariaDB,
  créer une base `shalom_test` et lancer les tests avec `DB_CONNECTION=mariadb DB_DATABASE=shalom_test` dans l’environnement.

En local, les e-mails sont écrits dans `storage/logs/laravel.log` et les messages WhatsApp
sont journalisés tant que `WHATSAPP_ENABLED=false`.

## Ce qui est livré

| Bloc | Contenu |
|---|---|
| Site public | Accueil, Qui sommes-nous ?, Nos églises, Nos ministères (8 pages), Groupes de maison, Formations, Témoignages, Servir, C.S.A., Actualités (liste + article), Espace médias, Prédications, Événements, Dons, FAQ, Contact, pages légales |
| S’inscrire | Formulaire en étapes : participation (sur place / en ligne), date et heure (places libres en temps réel), formule, précisions et coordonnées |
| Bloquer | Place bloquée 10 min pendant le paiement ; **zéro double inscription** (verrou + index unique + contrainte PostgreSQL) |
| Payer | T-Money / Flooz en mode manuel (référence vérifiée par l’équipe), CinetPay prêt à activer, webhooks signés et idempotents |
| Valider | Validation par l’équipe, refus, annulation, replanification, crédit d’inscription recrédité automatiquement |
| Notifier | E-mail + WhatsApp + cloche de l’administration ; rappels J-3, J-1, H-2 ; fichier agenda (.ics) |
| Suivre | Page de suivi sans compte (`/inscription/{référence}`), checklist, test de connexion caméra/micro/débit pour la participation en ligne |
| Espace membre | Connexion par code e-mail (sans mot de passe), mes inscriptions, crédits d’inscription, mon église locale / groupe |
| Administration | Tableau de bord, inscriptions, paiements, formules, horaires hebdomadaires, fermetures, participants, messages, **actualités** |
| Mesurer | Journal d’événements (clics Appeler / WhatsApp, étapes du parcours) pour le futur fil « Découvrir » |

## Points à fournir par l’église

1. **Informations de contact réelles** : adresse exacte et quartier, téléphone, WhatsApp, e-mail, horaires du secrétariat.
2. **Équipe** : nom du pasteur et des responsables (pasteur, anciens, louange, jeunes, enfants, femmes, hommes, diaconie).
3. **Numéros T-Money / Flooz** et nom du compte à afficher (`OCD_MOMO_*` dans `.env`).
4. **Prix et intitulés définitifs** des formules d’inscription — modifiables dans *Administration › Formules*
   (valeurs de départ : inscription simple 5 000 FCFA, couple 8 000 FCFA, jeune 2 000 FCFA, en ligne 3 000 FCFA,
   retraite des jeunes 10 000 FCFA, séminaire des couples 15 000 FCFA, carte 4 places 15 000 FCFA).
5. **Horaires et capacité réels** des événements — *Administration › Horaires* (par défaut : lundi–samedi, 5 horaires par jour).
6. **Prédications** : liens YouTube / fichiers audio et visuels des séries.
7. **Réseaux sociaux** et éventuelle chaîne YouTube.
8. **Compte marchand** chez un agrégateur (RCCM, NIF, RIB) pour activer le paiement automatique,
   et **WhatsApp Business** (numéro, jeton Meta, modèles de messages approuvés).
9. **Photos réelles** du temple et des événements pour remplacer les images de démonstration du thème.
