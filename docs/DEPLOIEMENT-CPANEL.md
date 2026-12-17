# Déploiement sur hébergement mutualisé cPanel

Recette pas à pas pour installer le site de l’**Église Baptiste SHALOM** sur un hébergement cPanel
(avec accès SSH/Terminal de préférence). Le dépôt est cloné ou déposé dans `/home/<UTILISATEUR>/ocd-live` :
la racine web du domaine doit pointer sur `backend/public`.

## 1. Prérequis cPanel

- **PHP 8.3** activé pour le domaine (*MultiPHP Manager* → PHP 8.3).
- Extensions PHP vérifiées (*Select PHP Version* ou *MultiPHP INI Editor*) : `intl`, `pdo_mysql`, `gd`,
  `zip`, `mbstring`, `openssl`, `fileinfo`, `curl`, `tokenizer`, `xml`, `ctype`. `bcmath` est utile mais optionnel.
- **MySQL / MariaDB** : créer la base et l’utilisateur dans *MySQL Databases* (nom complet du type
  `utilisateur_shalom`), noter le mot de passe.
- **Accès Terminal / SSH** (ou à défaut, prévoir `composer install` en local et l’envoi de `vendor/` par FTP).

## 2. Dépôt du code

Dans *Terminal* cPanel :

```bash
cd ~
git clone -b site-eglise https://github.com/ALIFOE/ocd-live.git ocd-live
# ou, si le dépôt est déjà cloné :
cd ~/ocd-live && git pull
```

## 3. Racine du domaine vers `backend/public`

Option recommandée : dans *Domains* (ou *Addon Domains* / *Subdomains*), modifier la **Document Root**
du domaine (ou sous-domaine) pour qu’elle pointe vers :

```
/home/<UTILISATEUR>/ocd-live/backend/public
```

Si l’hébergement ne permet pas de changer la racine web, créer un sous-domaine dédié avec cette racine.
À défaut, dans `public_html/.htaccess` (uniquement si le domaine pointe sur `public_html`) :

```apache
RewriteEngine On
RewriteRule ^(.*)$ /ocd-live/backend/public/$1 [L]
```

## 4. Dépendances et configuration

```bash
cd ~/ocd-live/backend
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

Puis éditer `.env` avec les vraies valeurs :

```
APP_NAME="Église Baptiste SHALOM"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://<domaine>

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=<utilisateur>_shalom
DB_USERNAME=<utilisateur>_shalom
DB_PASSWORD=********

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
SESSION_SECURE_COOKIE=true

MAIL_MAILER=smtp
MAIL_HOST=mail.<domaine>
MAIL_PORT=465
MAIL_USERNAME=<adresse e-mail cPanel>
MAIL_PASSWORD=********
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=<adresse e-mail cPanel>
MAIL_FROM_NAME="${APP_NAME}"

OCD_CONTACT_PHONE=…
OCD_CONTACT_WHATSAPP=…
OCD_CONTACT_EMAIL=…
OCD_CONTACT_ADDRESS=…
OCD_ADMIN_EMAIL=…
OCD_MOMO_TMONEY=…
OCD_MOMO_FLOOZ=…
```

Laisser `QUEUE_CONNECTION=database` : les files d’attente sont traitées par une tâche cron (étape 6).

## 5. Base de données et cache

```bash
cd ~/ocd-live/backend
php artisan migrate --force
php artisan db:seed --force          # formules, horaires, compte admin (mot de passe affiché une seule fois)
php artisan optimize
php artisan filament:optimize
```

Noter le mot de passe admin affiché à la première exécution, puis changer le mot de passe après la
première connexion sur `https://<domaine>/admin`.

Permissions (si erreur d’écriture) : les dossiers `storage/` et `bootstrap/cache/` doivent être accessibles
en écriture par PHP (`chmod -R 775 storage bootstrap/cache`).

## 6. Tâches cron cPanel

Dans *Cron Jobs*, ajouter (adapter le chemin de PHP donné par cPanel, par exemple
`/usr/local/bin/php` ou `/opt/cpanel/ea-php83/root/usr/bin/php`) :

```cron
* * * * * cd /home/<UTILISATEUR>/ocd-live/backend && /usr/local/bin/php artisan schedule:run >> /dev/null 2>&1
* * * * * cd /home/<UTILISATEUR>/ocd-live/backend && /usr/local/bin/php artisan queue:work --stop-when-empty --max-time=55 --sleep=3 --tries=3 >> /dev/null 2>&1
```

- La première libère les places non payées (chaque minute) et envoie les rappels J-3 / J-1 / H-2 (toutes les 5 minutes).
- La seconde traite les e-mails et messages WhatsApp en attente (mutualisé : pas de Supervisor, on redémarre
  le worker chaque minute ; `--stop-when-empty` évite d’en laisser tourner plusieurs).

Vérifier dans *Cron Jobs* que les deux tâches sont bien enregistrées et consulter les journaux en cas d’échec.

## 7. HTTPS et finitions

- Activer **AutoSSL** (Let’s Encrypt) sur le domaine dans cPanel, puis forcer la redirection HTTP → HTTPS.
- Vérifier `https://<domaine>/`, `/notre-eglise`, `/evenements`, `/inscription`, `/admin/login` et `/up`.
- Changer le mot de passe du compte administrateur après la première connexion.
- Si l’hébergement n’autorise pas les connexions SMTP/WhatsApp sortantes, basculer l’e-mail vers un service
  transactionnel compatible (Resend, Brevo, Postmark… en SMTP/API) et laisser `WHATSAPP_ENABLED=false` en attendant.
- Sauvegardes : activer les sauvegardes cPanel et télécharger régulièrement un export SQL de la base.

## 8. Mise à jour du site

```bash
cd ~/ocd-live
git pull
cd backend
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize
php artisan filament:optimize
```

Pour le paiement automatique CinetPay, suivre `docs/DEPLOIEMENT.md` (section « Paiement automatique »)
dès l’ouverture du compte marchand.
