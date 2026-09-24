# L'ELISIR — Boutique de cosmétiques

Application e-commerce développée avec **Symfony 8**, permettant de mettre en place une plateforme moderne dédiée à la vente de produits cosmétiques.

## 🛠️ Technologies

* **Backend :** PHP 8+ · Symfony 8
* **Frontend :** Twig · HTML · CSS · JavaScript
* **Base de données :** MySQL
* **ORM :** Doctrine
* **Conteneurisation :** Docker · Docker Compose
* **Serveur web :** Nginx
* **Tests :** PHPUnit

## ✨ Présentation

L'Elisir est une application web e-commerce conçue autour d'une architecture Symfony et d'un environnement Dockerisé.

Le projet met en œuvre les principales technologies et pratiques utilisées dans le développement d'applications web modernes avec PHP et Symfony.

## 🚀 Démarrage du projet

### Prérequis

* Docker
* Docker Compose
* Git

### Installation

Cloner le projet :

```bash
git clone https://github.com/Meryemmokhtari/Elixir.git
cd Elixir
```

Créer le fichier d'environnement :

```bash
cp .env.example .env
```

Configurer notamment la variable `APP_SECRET` dans le fichier `.env`.

Lancer les conteneurs :

```bash
docker compose up -d --build
```

Installer les dépendances :

```bash
docker compose exec app composer install
```

Exécuter les migrations :

```bash
docker compose exec app php bin/console doctrine:migrations:migrate --no-interaction
```

Charger les données de démonstration :

```bash
docker compose exec app php bin/console doctrine:fixtures:load --no-interaction
```

L'application est ensuite accessible à :

**http://localhost**

## 🐳 Environnement Docker

Le projet utilise Docker Compose afin de faciliter la configuration et l'exécution de l'application.

L'environnement comprend notamment :

* Nginx
* PHP-FPM
* MySQL
* Application Symfony

## 🧪 Tests

Les tests peuvent être exécutés avec PHPUnit :

```bash
docker compose exec app php bin/phpunit
```

## 📁 Structure du projet

```text
Elixir/
├── assets/
├── bin/
├── config/
├── design/
├── docs/
├── infra/
├── migrations/
├── public/
├── src/
├── templates/
├── tests/
├── translations/
├── docker-compose.yml
├── composer.json
└── README.md
```

## 🎯 Objectifs du projet

* Développer une application web e-commerce avec Symfony
* Mettre en pratique l'architecture MVC
* Gérer les données avec Doctrine et MySQL
* Utiliser un environnement Dockerisé
* Structurer une application web maintenable et évolutive
* Mettre en œuvre les bonnes pratiques du développement PHP/Symfony

## 👩‍💻 Auteur

**Meryem Mokhtari**

Étudiante en 4ème année de Génie Informatique — Développement Informatique.

[LinkedIn](https://www.linkedin.com/in/meryem-mokhtari-b23822410)
