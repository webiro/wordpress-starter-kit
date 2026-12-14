#!/usr/bin/env bash
# Starts the Docker WordPress test site and installs it if needed.
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT_DIR"

if ! command -v docker >/dev/null 2>&1; then
  echo "Docker is not installed or not on PATH." >&2
  exit 1
fi

if ! docker compose version >/dev/null 2>&1; then
  echo "Docker Compose v2 is required (docker compose)." >&2
  exit 1
fi

if [[ ! -f .env ]]; then
  node tooling/docker/init.mjs
fi

set -a
# shellcheck disable=SC1091
source .env
set +a

WP_PORT="${WP_PORT:-8080}"
WP_URL="${WP_URL:-http://localhost:${WP_PORT}}"
WP_LOCALE="${WP_LOCALE:-fa_IR}"
WP_TITLE="${WP_TITLE:-Webiro Starter Kit Dev}"
WP_ADMIN_USER="${WP_ADMIN_USER:-admin}"
WP_ADMIN_EMAIL="${WP_ADMIN_EMAIL:-admin@example.test}"
WP_ADMIN_PASSWORD="${WP_ADMIN_PASSWORD:-}"

if [[ -z "$WP_ADMIN_PASSWORD" ]]; then
  echo "WP_ADMIN_PASSWORD is empty in .env. Run: npm run docker:init" >&2
  exit 1
fi

compose_wp() {
  docker compose --profile tools run --rm wpcli wp "$@"
}

echo "→ Starting WordPress, MariaDB and phpMyAdmin…"
docker compose up -d db wordpress phpmyadmin

echo "→ Waiting for WordPress container to create wp-config.php…"
ready=0
for _ in $(seq 1 60); do
  if curl -fsS -o /dev/null "http://localhost:${WP_PORT}/wp-login.php" 2>/dev/null; then
    ready=1
    break
  fi
  sleep 2
done

if [[ "$ready" -ne 1 ]]; then
  echo "WordPress did not become reachable at http://localhost:${WP_PORT}" >&2
  echo "Inspect logs with: docker compose logs wordpress db" >&2
  exit 1
fi

if compose_wp core is-installed --url="$WP_URL" >/dev/null 2>&1; then
  echo "✓ WordPress is already installed."
else
  echo "→ Installing WordPress at ${WP_URL}…"
  compose_wp core install \
    --url="$WP_URL" \
    --title="$WP_TITLE" \
    --admin_user="$WP_ADMIN_USER" \
    --admin_password="$WP_ADMIN_PASSWORD" \
    --admin_email="$WP_ADMIN_EMAIL" \
    --locale="$WP_LOCALE" \
    --skip-email
fi

# Always ensure the language pack is present and active (fresh installs on
# newer WP-CLI do not download it via --locale alone), so the admin, settings
# panel, branded login and seeded default pages are in WP_LOCALE (fa_IR).
compose_wp core language install "$WP_LOCALE" >/dev/null 2>&1 || true
compose_wp option update WPLANG "$WP_LOCALE" >/dev/null 2>&1 || true

echo "→ Activating Webiro Starter Kit theme and Webiro Core plugin…"
compose_wp theme activate webiro-starter-kit
compose_wp plugin activate webiro-core

echo "→ Setting pretty permalinks for /wb-admin/…"
compose_wp rewrite structure '/%postname%/' --hard
compose_wp rewrite flush --hard

if [[ "${WP_SEED_CONTENT:-1}" != "0" ]]; then
  echo "→ Creating default pages and menus…"
  compose_wp eval-file wp-content/tooling/docker/seed-content.php || echo "Seed skipped (run npm run docker:seed later)."
fi

if [[ "${WEBIRO_SETUP_QUIET:-0}" != "1" ]]; then
cat <<EOF

✓ WordPress test site is ready.

  Site:      ${WP_URL}
  Admin:     ${WP_URL}/wp-admin/
  Branded:   ${WP_URL}/wb-admin/
  phpMyAdmin: http://localhost:${WP_PMA_PORT:-8081}
  Username:  ${WP_ADMIN_USER}
  Password:  stored in .env (WP_ADMIN_PASSWORD)
  WP-CLI:    npm run docker:wp -- plugin list
  Stop:      npm run docker:down
  Reset:     npm run docker:reset
EOF
fi
