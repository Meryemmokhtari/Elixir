# Rapport — Étape 1, Mission 0 : Initialisation Symfony

## Objectif

Installer Symfony 8 dans le conteneur Docker et vérifier que la stack (nginx + php-fpm + MySQL) fonctionne.

## Fichiers créés/modifiés

| Fichier | Action |
|---------|--------|
| `docker-compose.yml` | phpMyAdmin retiré ; service `app` documenté (php-fpm) ; `container_name: elisir-php-fpm` ; correction après recipe Symfony (postgres supprimé) |
| `infra/php/Dockerfile` | PHP **8.4** (requis par Symfony 8.0.99) |
| `.env` | `DATABASE_URL` → MySQL `database:3306/elisir_db` |
| `composer.json`, `composer.lock`, `bin/`, `config/`, `public/`, `src/`, `symfony.lock`, `vendor/` | Projet Symfony 8 + webapp-pack |
| `docs/task_1_mission_0_report.md` | Ce rapport |

## Commandes exécutées

```bash
docker compose up -d --build
docker compose build app
docker compose down && docker compose up -d
docker compose exec app composer create-project symfony/skeleton:8.0.* /tmp/sf --no-interaction
docker compose exec app bash -c "cp -r /tmp/sf/. /var/www/html/"
docker compose exec app composer require webapp --no-interaction
docker compose exec app php bin/console --version
```

## Architecture php-fpm (clarification)

Le service s’appelle **`app`** dans Compose, mais c’est bien **php-fpm** :

- Image : `php:8.4-fpm-alpine`
- Conteneur visible : **`elisir-php-fpm`**
- Port interne **9000** (FastCGI)
- Nginx (`webserver`) envoie le PHP vers `fastcgi_pass app:9000` dans `infra/nginx/conf.d/default.conf`

```mermaid
flowchart LR
  Browser --> Nginx[webserver :80]
  Nginx -->|FastCGI :9000| FPM[app / elisir-php-fpm]
  FPM --> Symfony[public/index.php]
  FPM --> MySQL[(database :3306)]
```

Commandes Symfony : `docker compose exec app ...` (nom du service inchangé).

## Résultat

✅ **Succès** (avec ajustements)

- Stack Docker : **nginx**, **php-fpm** (`elisir-php-fpm`), **MySQL** — pas de phpMyAdmin
- Symfony **8.0.12**, `php bin/console` OK
- `DATABASE_URL` pointe vers MySQL Docker

⚠️ **Points rencontrés**

1. **Symfony 8.0.99** exige PHP ≥ 8.4 → passage de 8.2 à **8.4** dans le Dockerfile.
2. **Premier build** long (~12 min) : compilation extensions + Xdebug.
3. **`composer require webapp`** : échec script `importmap:require` (asset-mapper) ; les paquets sont installés, console fonctionnelle. À corriger si besoin Asset Mapper en étape ultérieure.
4. **Recipe Symfony** avait injecté PostgreSQL dans `docker-compose.yml` → fichier nettoyé, MySQL conservé.

## Prochaine étape

Mission 1 — `templates/base.html.twig` + `HomeController` + page d’accueil minimale.
