dc = docker compose

install:
	$(dc) up -d mysql
	$(dc) run --rm php composer install
	$(dc) run --rm php bin/console doctrine:migrations:migrate --no-interaction
	$(dc) up -d

up:
	$(dc) up -d

down:
	$(dc) down

bash:
	$(dc) exec php bash

logs:
	$(dc) logs -f

test:
	$(dc) run --rm php vendor/bin/phpunit

lint:
	$(dc) run --rm php vendor/bin/php-cs-fixer fix --dry-run --diff

fix:
	$(dc) run --rm php vendor/bin/php-cs-fixer fix

stan:
	$(dc) run --rm php vendor/bin/phpstan analyse src

migration:
	$(dc) run --rm php bin/console doctrine:migrations:diff

migrate:
	$(dc) run --rm php bin/console doctrine:migrations:migrate --no-interaction