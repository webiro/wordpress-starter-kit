#!/usr/bin/env bash
# Creates the default page set and menus in the local Docker site.
# Usage: npm run docker:seed
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT_DIR"

if [[ ! -f .env ]]; then
  echo "Missing .env. Run: npm run docker:setup" >&2
  exit 1
fi

docker compose --profile tools run --rm wpcli wp eval-file wp-content/tooling/docker/seed-content.php
