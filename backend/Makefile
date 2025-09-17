# Variables
PHP=php
CONSOLE=$(PHP) bin/console
COMPOSER=composer

# Lancer le serveur Symfony
serve:
	symfony serve

# Arrêter le serveur Symfony
stop:
	symfony server:stop

# Installer les dépendances
install:
	$(COMPOSER) install

# Créer la base de données
db-create:
	$(CONSOLE) doctrine:database:create --if-not-exists

# Supprimer la base de données
db-drop:
	$(CONSOLE) doctrine:database:drop --force --if-exists

# Migration (créer et exécuter)
migrate:
	$(CONSOLE) make:migration
	$(CONSOLE) doctrine:migrations:migrate --no-interaction

# Charger les fixtures
fixtures:
	$(CONSOLE) doctrine:fixtures:load --no-interaction --purge-with-truncate

# Lancer les tests
test:
	$(PHP) bin/phpunit
# Nettoyer le cache
cache-clear:
	$(CONSOLE) cache:clear

# ajouter ou modifier une entité
entity:
	$(CONSOLE) make:entity
	
