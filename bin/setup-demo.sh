#!/usr/bin/env sh
set -eu

docker compose up -d database wordpress

until docker compose run --rm wpcli core is-installed >/dev/null 2>&1; do
    if docker compose run --rm wpcli core install \
        --url="http://localhost:${WORDPRESS_PORT:-8080}" \
        --title="CraftCommerce Demo" \
        --admin_user=admin \
        --admin_password=password \
        --admin_email=admin@example.com \
        --skip-email; then
        break
    fi
    sleep 3
done

docker compose run --rm wpcli plugin install woocommerce --activate
docker compose run --rm wpcli plugin activate store-suite-core
docker compose run --rm wpcli theme activate craft-commerce
docker compose run --rm wpcli store-suite seed --yes
docker compose run --rm wpcli option update permalink_structure '/%postname%/'
docker compose run --rm wpcli rewrite flush

printf '%s\n' "CraftCommerce is ready at http://localhost:${WORDPRESS_PORT:-8080}"
printf '%s\n' "Admin login: admin / password"
