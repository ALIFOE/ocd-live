# Déploiement sur Hostinger — sous-domaine (hPanel)

Recette pas à pas pour publier le site de l’**Église Baptiste SHALOM** sur un **sous-domaine**
de votre hébergement Hostinger, par exemple `eglise.votredomaine.tg`, dans un premier temps.
L’administration reste accessible à `https://<sous-domaine>/admin`.

> Les assets du back-office Filament (`backend/public/build/`) sont désormais **versionnés dans le dépôt** :
> aucun `npm` n’est nécessaire sur l’hébergement. La commande `composer install` publie automatiquement
> les scripts/styles Filament (`filament:upgrade`).

## 1. Créer le sous-domaine dans hPanel

1. hPanel → **Websites** → **Subdomains** (ou **Domains → Subdomains**).
2. Saisir le nom choisi (ex. `eglise`) et sélectionner votre domaine principal → **Create**.
3. Hostinger crée le dossier du sous-domaine. Sur les offres récentes, il se trouve ici :
   `/home/uXXXXXXXX/domains/<sous-domaine>/public_html`
   (sur les anciennes offres : `/home/uXXXXXXXX/public_html/<sous-domaine>`).
4. Si le domaine principal n’est **pas** enregistré chez Hostinger : ajouter dans la zone DNS (chez le
   registrar actuel) un enregistrement **A** pour le sous-domaine vers l’adresse IP de l’hébergement Hostinger
   (visible dans hPanel → *Websites → Manage → DNS* / informations du plan). Attendre la propagation.

## 2. Activer PHP 8.3 et les extensions

hPanel → **Websites** → *votre sous-domaine* → **Advanced → PHP Configuration** :

- **PHP version** : 8.3 (obligatoire, Laravel 13).
- Cocher / vérifier les extensions : `intl`, `pdo_mysql`, `gd`, `zip`, `mbstring`, `curl`, `openssl`, `fileinfo`, `bcmath`.
- Enregistrer.

## 3. Créer la base de données MySQL

hPanel → **Databases → MySQL Databases** :

- Créer une base et son utilisateur (Hostinger préfixe automatiquement par `uXXXXXXXX_`, ex. `u123456789_shalom`).
- Conserver le nom complet de la base, l’utilisateur et le mot de passe.

## 4. Ouvrir un accès SSH et récupérer le code

hPanel → **Advanced → SSH Access** → activer l’accès SSH (noter l’hôte et le port, généralement `65002`).

Dans votre terminal local :

```bash
ssh -p 65002 uXXXXXXXX@<serveur>.hostinger.com
```

Puis, sur le serveur :

```bash
cd ~
git clone -b site-eglise https://github.com/ALIFOE/ocd-live.git ocd-live
```

- Si le dépôt GitHub est privé, utilisez un jeton d’accès personnel : `git clone -b site-eglise https://<TOKEN>@github.com/ALIFOE/ocd-live.git ocd-live`
  (ou rendez le dépôt public le temps du clone).
- Sans SSH : télécharger le ZIP du dépôt depuis GitHub (branche `site-eglise`), l’envoyer par **File Manager**
  dans `/home/uXXXXXXXX/ocd-live` puis l’extraire.

## 5. Installer les dépendances PHP

Toujours en SSH :

```bash
php -v                 # doit afficher PHP 8.3.x
cd ~/ocd-live/backend
composer --version     # si absent : voir ci-dessous
composer install --no-dev --optimize-autoloader --no-interaction
```

Si `composer` n’est pas installé, sur Hostinger :

```bash
mkdir -p ~/bin
curl -sS https://getcomposer.org/installer | php -- --install-dir=$HOME/bin --filename=composer
export PATH="$HOME/bin:$PATH"
composer --version
```

Si la version PHP par défaut en SSH n’est pas 8.3, repérer le binaire 8.3 (`ls /usr/bin/php*`) et lancer
`/usr/bin/php8.3 ~/bin/composer install --no-dev --optimize-autoloader --no-interaction`. Le même binaire
sera à utiliser dans les tâches cron de l’étape 9.

## 6. Configurer `.env` en production

```bash
cd ~/ocd-live/backend
cp .env.example .env
php artisan key:generate
nano .env
```

Exemple pour le sous-domaine (remplacer les valeurs entre `<…>`) :

```
APP_NAME="Église Baptiste SHALOM"
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...            # généré par key:generate
APP_URL=https://<sous-domaine>

APP_LOCALE=fr
APP_FALLBACK_LOCALE=en

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=uXXXXXXXX_shalom
DB_USERNAME=uXXXXXXXX_shalom
DB_PASSWORD=<mot de passe MySQL>

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=database

# E-mail : créer une adresse dans hPanel → Emails, puis utiliser SMTP Hostinger
MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_SCHEME=smtps
MAIL_USERNAME=<adresse@votredomaine>
MAIL_PASSWORD=<mot de passe de la boîte>
MAIL_FROM_ADDRESS=<adresse@votredomaine>
MAIL_FROM_NAME="${APP_NAME}"

# Identité et contacts (à compléter avec les vraies informations de l’église)
OCD_BRAND="Église Baptiste SHALOM"
OCD_OPERATOR="Association AGAPE"
OCD_CHANNEL="Convention Baptiste du Togo"
OCD_CONTACT_PHONE="+228 ..."
OCD_CONTACT_WHATSAPP="228..."
OCD_CONTACT_EMAIL=contact@<domaine>
OCD_CONTACT_ADDRESS="<Adresse exacte>, Lomé, Togo"
OCD_ADMIN_EMAIL=<adresse qui reçoit les alertes>
OCD_ADMIN_WHATSAPP=

# Paiement Mobile Money (mode manuel au départ)
OCD_PAYMENT_DRIVER=manual
OCD_MOMO_ACCOUNT_NAME="Association AGAPE"
OCD_MOMO_TMONEY="+228 ..."
OCD_MOMO_FLOOZ="+228 ..."

# WhatsApp (laisser false tant que le compte WhatsApp Business n’est pas prêt)
WHATSAPP_ENABLED=false
```

Enregistrer (`Ctrl+O`, Entrée, `Ctrl+X`).

## 7. Base de données et optimisation

```bash
cd ~/ocd-live/backend
php artisan migrate --force
php artisan db:seed --force        # formules, horaires, compte admin (mot de passe affiché une seule fois)
php artisan optimize
php artisan filament:optimize
chmod -R 775 storage bootstrap/cache
```

Noter le mot de passe du compte `admin@eglise-shalom.tg` affiché par le seeder ; il faudra le changer après
la première connexion.

## 8. Faire pointer le sous-domaine vers Laravel

Le site doit être servi depuis `~/ocd-live/backend/public` (le reste du code ne doit pas être accessible par le web).

**Option A — changer la racine du site dans hPanel (si l’option est proposée)**
hPanel → **Websites** → *sous-domaine* → **Advanced → Website settings / Change document root** →
`/home/uXXXXXXXX/ocd-live/backend/public`.

**Option B — lien symbolique via SSH (fonctionne toujours)**

Repérer le dossier du sous-domaine (créé à l’étape 1), par exemple :

```bash
ls -d ~/domains/<sous-domaine>/public_html 2>/dev/null || ls -d ~/public_html/<sous-domaine>
```

Remplacer son contenu par un lien vers `backend/public` :

```bash
SUB_ROOT=~/domains/<sous-domaine>/public_html     # adapter selon le résultat ci-dessus
mv "$SUB_ROOT" "${SUB_ROOT}.orig"
ln -s ~/ocd-live/backend/public "$SUB_ROOT"
ls -la ~/domains/<sous-domaine>/
```

Vérifier que `https://<sous-domaine>/` affiche bien la page d’accueil de l’église.

## 9. Tâches cron Hostinger

hPanel → **Advanced → Cron Jobs** → ajouter deux tâches, exécutées **chaque minute** (`* * * * *`).
Utiliser le chemin PHP 8.3 vérifié à l’étape 5 (souvent `/usr/bin/php` ou `/usr/bin/php8.3`) et le bon
utilisateur (`uXXXXXXXX`) :

```cron
* * * * * cd /home/uXXXXXXXX/ocd-live/backend && /usr/bin/php artisan schedule:run >> /dev/null 2>&1
* * * * * cd /home/uXXXXXXXX/ocd-live/backend && /usr/bin/php artisan queue:work --stop-when-empty --max-time=55 --sleep=3 --tries=3 >> /dev/null 2>&1
```

- La première libère les places non payées après 10 minutes et envoie les rappels J-3 / J-1 / H-2.
- La seconde envoie les e-mails et messages WhatsApp en file d’attente (Hostinger mutualisé n’a pas de
  Supervisor : le worker redémarre chaque minute).

Vérifier après quelques minutes que les tâches sont exécutées sans erreur (hPanel affiche la dernière sortie/erreur)
et consulter `storage/logs/laravel.log` en cas de souci.

## 10. HTTPS et vérifications

1. hPanel → **Websites** → *sous-domaine* → **Security → SSL** : installer le certificat gratuit
   (Let’s Encrypt) et activer la redirection HTTP → HTTPS.
   Si le sous-domaine n’a pas de certificat automatique, recréer/réémettre le SSL depuis cette page.
2. Tester :
   - `https://<sous-domaine>/` (accueil)
   - `/notre-eglise`, `/evenements`, `/predications`, `/dons`, `/inscription`, `/contact`
   - `/admin/login` puis connexion avec le compte admin et visite du tableau de bord
   - `/up` (état de santé)
3. Se connecter à `/admin`, changer le mot de passe du compte administrateur.
4. Vérifier l’envoi d’un message de contact (il doit arriver dans `OCD_ADMIN_EMAIL` et la cloche de l’admin).

## 11. Mises à jour du site

```bash
cd ~/ocd-live
git pull
cd backend
composer install --no-dev --optimize-autoloader --no-interaction
php artisan migrate --force
php artisan optimize
php artisan filament:optimize
```

Penser à redémarrer/attendre la tâche cron du worker (elle reprend automatiquement) après une mise à jour.

## 12. Cas vécu : sous-domaine dédié (`ebs.hezouwe.com`)

Le site officiel est servi sur le sous-domaine **`ebs.hezouwe.com`**. Le domaine doit être
ajouté dans hPanel (Websites → `ebs.hezouwe.com`) pour qu'il soit rattaché à l'hébergement.
Le code Laravel est alors déposé dans
`/home/u920095541/domains/ebs.hezouwe.com/public_html/eglise`. Le code Laravel est déposé
directement dans ce dossier, avec à sa racine ce `.htaccess` (modèle : `deploy/hostinger/.htaccess`) :

```apache
Options -Indexes

<IfModule mod_rewrite.c>
    RewriteEngine On

    # Laisser passer les vérifications SSL (Let's Encrypt / AutoSSL Hostinger)
    RewriteCond %{REQUEST_URI} !^/\.well-known/
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>

<FilesMatch "^(\.env.*|composer\.(json|lock)|artisan|package(-lock)?\.json|phpunit\.xml|.*\.(sql|sqlite|log|sh|bak))$">
    Require all denied
</FilesMatch>
```

Points relevés lors du déploiement réel :

- `exec()` est désactivé en PHP CLI sur Hostinger : `php artisan storage:link` échoue. Créer le lien à la main :
  `ln -sfn ../storage/app/public public/storage`.
- Pas de commande `crontab` en SSH : les deux tâches cron se créent uniquement dans hPanel → **Advanced → Cron Jobs**.
- Créer `.well-known/acme-challenge/` dans le dossier du site pour que Hostinger puisse valider le certificat SSL.

## Dépannage rapide

| Symptôme | Piste |
|---|---|
| Erreur 500 à l’accueil | `storage/logs/laravel.log` ; permissions `storage` et `bootstrap/cache` ; `APP_KEY` présent ; PHP 8.3 |
| Erreur 500 sur `/admin` | Vérifier que `backend/public/build/manifest.json` est bien présent (déjà dans le dépôt) ; avoir lancé `composer install` (publication des assets Filament) |
| Page Hostinger par défaut | Le lien symbolique / la racine web ne pointe pas encore sur `backend/public` |
| E-mails non reçus | Tester les identifiants SMTP Hostinger ; en local `MAIL_MAILER=log` ; la file d’attente doit être traitée par le cron |
| « Vite manifest not found » | `public/build/` n’a pas été déployé : refaire `git pull` (les assets sont versionnés) |
| Cron ne s’exécute pas | Utiliser le chemin absolu de PHP 8.3 et l’utilisateur `uXXXXXXXX` ; tester la commande en SSH |
