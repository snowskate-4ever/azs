#!/bin/sh
set -eu

WP_PATH=/var/www/html
WP_URL="${WP_URL:-http://localhost:4444}"

echo "Waiting for WordPress (wp-config.php)..."
until [ -f "$WP_PATH/wp-config.php" ]; do
  sleep 2
done

# Даём Apache-контейнеру время подключиться к MariaDB
sleep 5

if ! wp core is-installed --path="$WP_PATH" --allow-root 2>/dev/null; then
  echo "Installing WordPress..."
  wp core install \
    --path="$WP_PATH" \
    --url="$WP_URL" \
    --title="${WP_TITLE:-АлмазСервис}" \
    --admin_user="${WP_ADMIN_USER:-admin}" \
    --admin_password="${WP_ADMIN_PASSWORD:-admin}" \
    --admin_email="${WP_ADMIN_EMAIL:-dev@almazservice.local}" \
    --skip-email \
    --allow-root
fi

wp option update home "$WP_URL" --path="$WP_PATH" --allow-root
wp option update siteurl "$WP_URL" --path="$WP_PATH" --allow-root

if ! wp plugin is-installed advanced-custom-fields --path="$WP_PATH" --allow-root 2>/dev/null; then
  echo "Installing ACF..."
  wp plugin install advanced-custom-fields --activate --path="$WP_PATH" --allow-root
else
  wp plugin activate advanced-custom-fields --path="$WP_PATH" --allow-root 2>/dev/null || true
fi

wp plugin activate almazservice-core --path="$WP_PATH" --allow-root 2>/dev/null || true
wp theme activate almazservice --path="$WP_PATH" --allow-root 2>/dev/null || true
wp rewrite structure '/%postname%/' --path="$WP_PATH" --allow-root 2>/dev/null || true
wp rewrite flush --path="$WP_PATH" --allow-root

if wp plugin is-active almazservice-core --path="$WP_PATH" --allow-root 2>/dev/null; then
  wp eval 'if (!get_option("almaz_contacts_demo_seeded")) { Almaz_Activator::seed_contacts_demo(); update_option("almaz_contacts_demo_seeded", 1, false); }' --path="$WP_PATH" --allow-root 2>/dev/null || true
  wp eval 'if (!get_option("almaz_slug_migration_v1")) { Almaz_Migrations::run_slug_migration_v1(); }' --path="$WP_PATH" --allow-root 2>/dev/null || true
fi

echo ""
echo "Ready: $WP_URL"
echo "Admin: $WP_URL/wp-admin/ (${WP_ADMIN_USER:-admin} / ${WP_ADMIN_PASSWORD:-admin})"
