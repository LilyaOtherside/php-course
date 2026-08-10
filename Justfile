# Composer alias
c *args:
    just composer {{args}}

# PHP composer
composer *args:
    docker compose exec backend composer {{args}}

# SSH connection to the container
ssh container_name:
    docker exec -it {{container_name}} bash

# Up docker
up *args:
    docker compose up {{args}}

cli *args:
    docker compose exec backend php cli.php {{args}}

tests *args:
    docker compose exec -e XDEBUG_MODE=off backend ./vendor/bin/phpunit {{args}}

# Tests with code coverage (Xdebug must start in coverage mode, so it is set here)
coverage *args:
    docker compose exec -e XDEBUG_MODE=coverage backend ./vendor/bin/phpunit --coverage-text {{args}}
