# Héberger SETUP-Gabon sur InfinityFree avec WinSCP

InfinityFree n'offre ni terminal (SSH), ni Composer, ni Node.js, ni `php artisan`. Tout se prépare donc **sur ton PC**, puis s'envoie par FTP avec WinSCP. La base de données passe par phpMyAdmin.

## Ce qu'il faut savoir avant de commencer

| Limite InfinityFree | Conséquence pour le site |
|---|---|
| PHP 8.3 minimum requis par Laravel 13 | Vérifie la version dans le panneau (« Account details » → PHP version). En dessous de 8.3, le site ne démarrera pas. |
| Pas de lien symbolique | Les images sont rangées directement dans `htdocs/storage` grâce à `FILESYSTEM_PUBLIC_IN_WEBROOT=true`. |
| Fichiers de 10 Mo maximum | Les vidéos de plus de 10 Mo ne passent pas. Seule `rvZrnv…mp4` (3,4 Mo) est utilisée par un produit. |
| Nombre de fichiers limité (inodes) | Envoie `vendor` sans les outils de développement (`composer install --no-dev`). |
| Pas de `php artisan` | Pas de `config:cache`, `migrate` ni `storage:link` : la base s'importe, et les caches de `bootstrap/cache` ne doivent **pas** être envoyés. |
| Pas de tâches planifiées | Aucun besoin : les e-mails partent tout de suite, sans file d'attente. |

## Organisation des fichiers sur le serveur

```
htdocs/
├── .htaccess          ← celui de public/
├── index.php          ← celui de public/, modifié (voir étape 2)
├── build/             ← public/build (CSS, JS, graphiques)
├── img/  favicon.ico  robots.txt
├── storage/           ← contenu de storage/app/public (photos, logos, vidéos)
└── laravel/           ← tout le reste de l'application
    ├── .htaccess      ← « Require all denied » : rien n'est lisible depuis le web
    ├── .env           ← réglages de production
    ├── app/ bootstrap/ config/ database/ resources/ routes/ storage/ vendor/
    └── artisan  composer.json
```

Le contenu de `public/` est posé directement dans `htdocs`. Les adresses restent ainsi propres (`https://ton-site/produits`, sans `/public`), et le code, le `.env` et les mots de passe ne sont jamais accessibles depuis le web.

## Étape 1 : préparer le dossier à envoyer (sur le PC)

Travaille dans une **copie**, pour ne pas toucher au projet de développement :

1. Copie le projet dans `C:\wamp64\www\SETUP_GABON_DEPLOY\laravel` (sans `node_modules`, `.git`, `tests`).
2. Dans cette copie : `composer install --no-dev --optimize-autoloader`.
3. Vide `laravel/bootstrap/cache` (garde seulement `.gitignore`). Ces fichiers contiennent les chemins de ton PC et la liste des paquets de développement : envoyés tels quels, ils feraient planter le site.
4. Vide `laravel/storage/framework/cache/data`, `sessions`, `views` et `laravel/storage/logs` (garde les dossiers).
5. Déplace le contenu de `laravel/public` dans `SETUP_GABON_DEPLOY` (à côté de `laravel`), puis copie `laravel/storage/app/public/*` dans `SETUP_GABON_DEPLOY/storage/` (sans les vidéos de plus de 10 Mo).
6. Crée `laravel/.htaccess` avec une seule ligne : `Require all denied`.

## Étape 2 : adapter `index.php`

Remplace le contenu de `SETUP_GABON_DEPLOY/index.php` par :

```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/laravel/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/laravel/vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/laravel/bootstrap/app.php';

// Le dossier web est htdocs : c'est là que se trouvent build/ et storage/
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
```

## Étape 3 : créer la base sur InfinityFree

1. Panneau InfinityFree → **MySQL Databases** → crée une base (ex. `setup`). Note les quatre informations affichées : **hôte** (`sqlXXX.infinityfree.com`), **nom** (`if0_XXXXXXXX_setup`), **utilisateur** (`if0_XXXXXXXX`) et **mot de passe** (celui du compte, visible dans « Account details »).
2. Sur ton PC, exporte la base locale : `http://localhost/phpmyadmin` → base `setup_gabon` → **Exporter** → méthode rapide, format SQL.
3. Sur InfinityFree, ouvre **phpMyAdmin** depuis le panneau → choisis ta base. Si elle contient encore les tables de l'ancienne version, exporte-les pour garder une sauvegarde, puis supprime-les (coche tout → « Supprimer »).
4. **Importer** → sélectionne le fichier `.sql` local.

Si l'import affiche « Unknown collation utf8mb4_0900_ai_ci », ouvre le `.sql` dans VS Code et remplace partout `utf8mb4_0900_ai_ci` par `utf8mb4_unicode_ci`, puis réimporte.

## Étape 4 : le `.env` de production

Crée `SETUP_GABON_DEPLOY/laravel/.env` à partir de ton `.env` local, en changeant ces lignes :

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://ton-domaine.infinityfreeapp.com

LOG_LEVEL=error

DB_HOST=sqlXXX.infinityfree.com
DB_PORT=3306
DB_DATABASE=if0_XXXXXXXX_setup
DB_USERNAME=if0_XXXXXXXX
DB_PASSWORD=mot_de_passe_du_compte_infinityfree

QUEUE_CONNECTION=sync
FILESYSTEM_PUBLIC_IN_WEBROOT=true

BOUTIQUE_HEBERGEUR_NOM="InfinityFree (iFastNet Ltd)"
BOUTIQUE_HEBERGEUR_ADRESSE="adresse indiquée dans les conditions d'InfinityFree"
```

Garde tel quel : `APP_KEY`, les lignes `MAIL_*` (dont le mot de passe d'application Gmail) et les autres `BOUTIQUE_*`.

Ce fichier contient des mots de passe : ne l'envoie jamais sur GitHub.

## Étape 5 : envoyer avec WinSCP

1. Panneau InfinityFree → **FTP Details** : note l'hôte (`ftpupload.net`), l'utilisateur (`if0_XXXXXXXX`), le mot de passe et le port 21.
2. WinSCP → **Nouveau site** → protocole **FTP**, chiffrement **TLS/SSL explicite** (si la connexion échoue, choisis « Pas de chiffrement ») → renseigne hôte, utilisateur, mot de passe → **Connexion**.
3. À droite, ouvre `htdocs`. Télécharge d'abord l'ancienne version sur ton PC (glisse-la à gauche) pour pouvoir revenir en arrière, puis supprime-la du serveur.
4. Dans WinSCP : **Options → Préférences → Transfert** : mode **Binaire**. Dans **Panneaux**, coche « Afficher les fichiers cachés », sinon `.env` et `.htaccess` n'apparaissent pas.
5. À gauche, ouvre `C:\wamp64\www\SETUP_GABON_DEPLOY`, sélectionne **tout** son contenu et glisse-le dans `htdocs`. L'envoi de `vendor` prend du temps (des milliers de petits fichiers) : laisse finir.
6. Vérifie que `laravel/storage` et `laravel/bootstrap/cache` sont modifiables : clic droit → **Propriétés** → droits `755` (case « appliquer récursivement »).

## Étape 6 : vérifier

1. Panneau InfinityFree → **SSL Certificates** : demande le certificat gratuit pour avoir le HTTPS.
2. Ouvre le site : page d'accueil, une fiche produit (photo et vidéo), le panier.
3. Connecte-toi à l'espace gérante, puis **change le mot de passe**.
4. Ajoute une image à un produit : elle doit s'afficher tout de suite.
5. Passe une commande avec ton propre e-mail pour vérifier l'envoi. Si l'e-mail n'arrive pas, essaie `MAIL_PORT=465` et `MAIL_SCHEME=smtps`.
6. En cas de page blanche ou d'erreur 500 : lis `htdocs/laravel/storage/logs/laravel.log` avec WinSCP.

## Mettre à jour le site plus tard

- **Seulement des vues, du CSS ou du PHP modifiés** : renvoie les fichiers changés (`laravel/resources/views/…`, `laravel/app/…`, `build/…`). Si tu as modifié le CSS ou les graphiques, lance d'abord `npm run build` puis renvoie tout le dossier `build`. Vide ensuite `laravel/storage/framework/views` sur le serveur.
- **Nouvelle migration (nouvelle table ou colonne)** : exécute le SQL correspondant dans le phpMyAdmin d'InfinityFree. Pour l'obtenir : `php artisan migrate --pretend` en local.
- **Nouveau paquet Composer** : refais `composer install --no-dev` dans la copie et renvoie `laravel/vendor`.
- **Ne renvoie jamais** `laravel/bootstrap/cache/*.php` depuis ton PC, ni le `.env` local.
