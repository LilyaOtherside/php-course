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
