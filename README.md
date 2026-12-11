# Advent of Code 2026

Projet PHP natif (sans framework) pour résoudre les puzzles Advent of Code, en TDD avec PHPUnit.

## Prérequis

- Docker et Docker Compose
- Cookie de session AoC dans `.env` (voir `.env.example`)

## Installer les dépendances

```bash
docker compose build
# UID/GID (défaut 1000) : vendor/ appartient à ton utilisateur, pas à root
UID=$(id -u) GID=$(id -g) docker compose run --rm php composer install
```

## Lancer PHP

```bash
docker compose run --rm php php -v
```

## Tests (TDD)

```bash
docker compose run --rm php vendor/bin/phpunit
# ou :
docker compose run --rm php composer test
```

La logique d'un jour vit dans `src/DayXX/Solution.php`, les tests dans `tests/DayXX/SolutionTest.php`.
Les tests lisent `days/dayXX/example.txt` (commité) et `days/dayXX/input.txt` (via `Tests\InputLoader`, après `bin/fetch-input.php`).

## PhpStorm

Configure un interpréteur PHP distant basé sur le service Compose `php` (Docker), avec le mapping du projet sur `/app`. Indique Composer et PHPUnit sur `vendor/autoload.php` / `vendor/bin/phpunit` du projet. Marque `src` comme Sources et `tests` comme Tests. Après `composer install` (avec ton UID), invalide les caches / resynchronise Composer si `PHPUnit\Framework\TestCase` reste non résolu.

## Récupérer l'input d'un jour

```bash
cp .env.example .env   # puis renseigner AOC_SESSION
docker compose run --rm php php bin/fetch-input.php 1
# année optionnelle, écrasement :
docker compose run --rm php php bin/fetch-input.php 1 2026 --force
```

Écrit `days/day01/input.txt` (dossier créé si besoin). Les `input*.txt`, `.env` et `vendor/` sont ignorés par git.

## Exécuter une solution

```bash
docker compose run --rm php php days/day01/solution.php
```
