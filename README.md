# L'ELISIR — Boutique cosmétiques (Symfony 8)

Application e-commerce Symfony 8, Docker (Nginx, PHP-FPM, MySQL).

## Démarrage

```bash
cp .env.example .env
# Renseigner APP_SECRET dans .env

docker compose up -d --build
docker compose exec app composer install
docker compose exec app php bin/console doctrine:migrations:migrate --no-interaction
docker compose exec app php bin/console doctrine:fixtures:load --no-interaction
```

Site : http://localhost

## Commandes utiles

```bash
docker compose exec app php bin/console <commande>
docker compose exec app composer <commande>
```
