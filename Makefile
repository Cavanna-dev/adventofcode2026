UID ?= $(shell id -u)
GID ?= $(shell id -g)
export UID GID

DOCKER := docker compose run --rm php

.DEFAULT_GOAL := help

.PHONY: help build install test run fetch new

help: ## Liste les cibles disponibles
	@echo "Cibles :"
	@echo "  make build                 Build l'image Docker PHP"
	@echo "  make install               composer install (vendor/)"
	@echo "  make test                  Lance PHPUnit"
	@echo "  make run day=1 part=1      Exécute une solution (input.txt)"
	@echo "  make fetch day=1           Télécharge l'input AoC du jour"
	@echo "  make new day=2             Crée le squelette Solution + test"

build: ## Build l'image Docker
	docker compose build

install: ## Installe les dépendances Composer
	$(DOCKER) composer install

test: ## Lance tous les tests PHPUnit
	$(DOCKER) vendor/bin/phpunit

run: ## Exécute day/part sur days/dayNN/input.txt (ex: make run day=1 part=1)
ifndef day
	$(error day est obligatoire, ex: make run day=1 part=1)
endif
ifndef part
	$(error part est obligatoire, ex: make run day=1 part=1)
endif
	$(DOCKER) php bin/run.php $(day) $(part)

fetch: ## Télécharge l'input (ex: make fetch day=1)
ifndef day
	$(error day est obligatoire, ex: make fetch day=1)
endif
	$(DOCKER) php bin/fetch-input.php $(day)

new: ## Crée src/DayNN + tests/DayNN + days/dayNN (ex: make new day=2)
ifndef day
	$(error day est obligatoire, ex: make new day=2)
endif
	@$(DOCKER) php bin/new-day.php $(day)
