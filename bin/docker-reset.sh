#!/usr/bin/env bash
# Destroys the local Docker WordPress database and uploads volume.
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT_DIR"

docker compose --profile tools down -v --remove-orphans
echo "✓ Docker volumes removed. Run \`npm run docker:setup\` to start fresh."
