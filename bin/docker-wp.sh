#!/usr/bin/env bash
# Runs WP-CLI inside the local Docker test environment.
# Usage: npm run docker:wp -- plugin list
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT_DIR"

exec docker compose --profile tools run --rm wpcli wp "$@"
