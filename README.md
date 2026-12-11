# Advent of Code 2026

Projet PHP natif (sans framework) pour résoudre les puzzles Advent of Code.

## Prérequis

- Docker et Docker Compose
- Cookie de session AoC dans `.env` (voir `.env.example`)

## Lancer PHP

```bash
docker compose run --rm php php -v
```

## Récupérer l'input d'un jour

```bash
cp .env.example .env   # puis renseigner AOC_SESSION
docker compose run --rm php php bin/fetch-input.php 1
# année optionnelle, écrasement :
docker compose run --rm php php bin/fetch-input.php 1 2026 --force
```

Écrit `days/day01/input.txt` (dossier créé si besoin). Les `input*.txt` et `.env` sont ignorés par git.

## Exécuter une solution

```bash
docker compose run --rm php php days/day01/solution.php
```
