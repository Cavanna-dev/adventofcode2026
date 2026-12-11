# Advent of Code 2026

Projet PHP natif (sans framework) pour résoudre les puzzles Advent of Code, en TDD avec PHPUnit.

## Prérequis

- Docker et Docker Compose
- Cookie de session AoC dans `.env` (voir `.env.example`)

## Commandes (Makefile)

```bash
make help                 # liste des cibles
make build                # image Docker PHP
make install              # composer install
make test                 # PHPUnit
make fetch day=1          # télécharge days/day01/input.txt
make run day=1 part=1     # exécute une partie sur l'input
make run day=1 part=2
make new day=2            # squelette Solution + test + example.txt
```

Les commandes passent par Docker Compose avec ton UID/GID (vendor/ lisible par PhpStorm).

## PhpStorm

Configure un interpréteur PHP distant basé sur le service Compose `php` (Docker), avec le mapping du projet sur `/app`. Indique Composer et PHPUnit sur `vendor/autoload.php` / `vendor/bin/phpunit` du projet. Marque `src` comme Sources et `tests` comme Tests. Après `make install`, invalide les caches / resynchronise Composer si `PHPUnit\Framework\TestCase` reste non résolu.

## Structure

- Logique : `src/DayXX/Solution.php` (`part1` / `part2`)
- Tests : `tests/DayXX/SolutionTest.php` (via `Tests\InputLoader`)
- Exemple énoncé : `days/dayXX/example.txt` (commité)
- Input réel : `days/dayXX/input.txt` (ignoré par git, via `make fetch`)
- Lanceur : `bin/run.php` / `make run`

Les `input*.txt`, `.env` et `vendor/` sont ignorés par git.
