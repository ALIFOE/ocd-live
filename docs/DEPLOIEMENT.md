# Mise en production

Cible recommandée : un VPS (Europe, 2 vCPU / 4 Go) sous Ubuntu 24.04, géré avec Laravel Forge ou Coolify,
ou à la main avec la recette ci-dessous. Pour un **hébergement mutualisé cPanel**, voir
[`DEPLOIEMENT-CPANEL.md`](DEPLOIEMENT-CPANEL.md). Pour **Hostinger (hPanel, sous-domaine)**, voir
[`DEPLOIEMENT-HOSTINGER.md`](DEPLOIEMENT-HOSTINGER.md).

## Pile

| Élément | Choix |
|---|---|
| Web | Nginx + PHP-FPM 8.3 (`intl`, `pdo_pgsql`, `redis`, `gd`, `zip`, `bcmath`, opcache activé) |
| Base de données | **PostgreSQL 16** (contrainte d’exclusion anti-chevauchement activée automatiquement) — MySQL 8 fonctionne aussi |
| Cache, verrous, files | Redis |
| Tâches de fond | Supervisor : `php artisan queue:work` |
| Planificateur | cron : `php artisan schedule:run` chaque minute |
| HTTPS | Let’s Encrypt (certbot) ou Cloudflare devant |
| Surveillance | Sentry (erreurs), Uptime Kuma sur `/up` |

## `.env` de production (extrait)

```
APP_NAME="Église Baptiste SHALOM"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://eglise-shalom.tg
APP_LOCALE=fr

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_DATABASE=shalom
DB_USERNAME=shalom
DB_PASSWORD=********

CACHE_STORE=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis
SESSION_SECURE_COOKIE=true

MAIL_MAILER=smtp            # ou resend / postmark / ses
MAIL_FROM_ADDRESS=contact@eglise-shalom.tg
```

Plus toutes les variables `OCD_*`, `CINETPAY_*`, `WHATSAPP_*` de `.env.example`.
Ne pas oublier `OCD_PAYMENT_DRIVER`, `OCD_MOMO_*`, `OCD_CONTACT_WHATSAPP`, `OCD_ADMIN_EMAIL`.

## Déploiement

```bash
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize          # config, routes, vues, événements en cache
php artisan filament:optimize
php artisan queue:restart
```

Première installation : `php artisan db:seed --force` (formules, horaires, compte admin dont le mot de passe s’affiche une fois).
Penser à changer le mot de passe admin après la première connexion.

## Supervisor (`/etc/supervisor/conf.d/shalom-worker.conf`)

```
[program:shalom-worker]
command=php /var/www/shalom/backend/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
numprocs=2
autostart=true
autorestart=true
user=www-data
stopwaitsecs=3600
```

## Cron

```
* * * * * cd /var/www/shalom/backend && php artisan schedule:run >> /dev/null 2>&1
```

Il libère les places non payées (chaque minute) et envoie les rappels J-3 / J-1 / H-2 (toutes les 5 minutes).

## Nginx

Racine sur `backend/public`, `client_max_body_size 8M;` (test de débit), compression gzip/brotli,
cache long sur `/assets`, `/css`, `/js`, `/images`.

## Sauvegardes

- `pg_dump` quotidien chiffré vers un stockage S3 (Backblaze B2 / Cloudflare R2), rétention 30 jours.
- Restauration testée une fois par mois.

## Paiement automatique (dès que le compte marchand est ouvert)

1. Renseigner `CINETPAY_API_KEY`, `CINETPAY_SITE_ID`, `CINETPAY_SECRET_KEY`.
2. Déclarer l’URL de notification : `https://eglise-shalom.tg/api/webhooks/payments/cinetpay`.
3. Passer `OCD_PAYMENT_DRIVER=cinetpay`, puis `php artisan optimize`.
4. Faire un paiement réel de test de bout en bout **avant** d’annoncer l’ouverture (Gate 2).

Le driver CinetPay suit l’API checkout v2 ; noms de champs et calcul du jeton `x-token`
sont à confirmer en environnement de test lors de l’ouverture du compte.
