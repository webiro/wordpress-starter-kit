#!/usr/bin/env bash
#
# Webiro Starter Kit — one-command local environment.
#
# Starts Docker (opening Docker Desktop on macOS when needed), boots WordPress,
# MariaDB and phpMyAdmin, installs/activates the theme and plugin, seeds the
# default pages and makes sure a known administrator account exists.
#
# Local development only. Never commit the generated .env file.

set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$ROOT_DIR"

# ---------------------------------------------------------------- presentation
if [[ -t 1 ]]; then
  RESET=$'\033[0m'
  BOLD=$'\033[1m'
  DIM=$'\033[2m'
  CYAN=$'\033[38;5;51m'
  GREEN=$'\033[38;5;42m'
  YELLOW=$'\033[38;5;220m'
  RED=$'\033[38;5;203m'
  MAGENTA=$'\033[38;5;213m'
else
  RESET=""
  BOLD=""
  DIM=""
  CYAN=""
  GREEN=""
  YELLOW=""
  RED=""
  MAGENTA=""
fi

divider() {
  printf '%s\n' "${DIM}──────────────────────────────────────────────────────────────${RESET}"
}

step() {
  printf '  %s %s\n' "${CYAN}›${RESET}" "$1"
}

note() {
  printf '    %s%s%s\n' "${DIM}" "$1" "${RESET}"
}

ok() {
  printf '  %s %s\n' "${GREEN}✓${RESET}" "$1"
}

warn() {
  printf '  %s %s\n' "${YELLOW}!${RESET}" "$1"
}

fail() {
  printf '  %s %s\n' "${RED}✗${RESET}" "$1" >&2
}

trap 'printf "\n"; fail "Startup interrupted."; exit 130' INT TERM

SETUP_LOG=""
setup_pid=""

cleanup() {
  if [[ -n "${setup_pid}" ]] && kill -0 "${setup_pid}" 2>/dev/null; then
    kill "${setup_pid}" 2>/dev/null || true
  fi
  if [[ -n "${SETUP_LOG}" ]]; then
    rm -f "${SETUP_LOG}"
  fi
}
trap cleanup EXIT

# -------------------------------------------------------------------- env file
if [[ ! -f .env ]]; then
  step "Creating .env with random local passwords"
  node tooling/docker/init.mjs >/dev/null
  ok ".env created"
fi

# Keep the local database passwords filled in and pin the administrator account
# to the credentials this script prints. `.env` is gitignored and never shipped.
node --input-type=module - <<'NODE'
import { randomBytes } from 'node:crypto';
import { readFileSync, writeFileSync } from 'node:fs';

const path = '.env';
const pinned = {
  WP_ADMIN_USER: 'pedram',
  WP_ADMIN_EMAIL: 'pedram@example.test',
  WP_ADMIN_PASSWORD: 'iAMthePedramGholizadeh#123',
  WP_ADMIN_DISPLAY_NAME: 'Pedram Gholizadeh',
};

const quote = (value) => `"${value.replace(/(["\\$`])/g, '\\$1')}"`;
const unquote = (value) => {
  const trimmed = value.trim();
  if (trimmed.length > 1 && trimmed.startsWith('"') && trimmed.endsWith('"')) {
    return trimmed.slice(1, -1).replace(/\\(.)/g, '$1');
  }
  return trimmed;
};

const seen = new Set();
let changed = false;

const lines = readFileSync(path, 'utf8')
  .split('\n')
  .map((line) => {
    const match = /^([A-Z0-9_]+)=(.*)$/.exec(line);
    if (!match) return line;
    const [, key, value] = match;

    if (key in pinned) {
      seen.add(key);
      if (unquote(value) === pinned[key]) return line;
      changed = true;
      return `${key}=${quote(pinned[key])}`;
    }

    if (!key.endsWith('PASSWORD') || value.trim() !== '') return line;
    changed = true;
    return `${key}=${randomBytes(16).toString('hex')}`;
  });

for (const [key, value] of Object.entries(pinned)) {
  if (seen.has(key)) continue;
  changed = true;
  lines.push(`${key}=${quote(value)}`);
}

if (changed) {
  const next = lines.join('\n');
  writeFileSync(path, next.endsWith('\n') ? next : `${next}\n`, { mode: 0o600 });
}
NODE

set -a
# shellcheck disable=SC1091
source .env
set +a

WP_PORT="${WP_PORT:-8080}"
WP_PMA_PORT="${WP_PMA_PORT:-8081}"
WP_URL="${WP_URL:-http://localhost:${WP_PORT}}"
PMA_URL="http://localhost:${WP_PMA_PORT}"
WP_DB_NAME="${WP_DB_NAME:-wordpress}"
WP_DB_USER="${WP_DB_USER:-wordpress}"
WP_DB_PASSWORD="${WP_DB_PASSWORD:-wordpress}"

ADMIN_USER="${WP_ADMIN_USER:-pedram}"
ADMIN_PASS="${WP_ADMIN_PASSWORD:-iAMthePedramGholizadeh#123}"
ADMIN_EMAIL="${WP_ADMIN_EMAIL:-pedram@example.test}"
ADMIN_NAME="${WP_ADMIN_DISPLAY_NAME:-Pedram Gholizadeh}"

# ---------------------------------------------------------------- credentials
printf '\n'
printf '%s\n' "${BOLD}${MAGENTA}Webiro Starter Kit${RESET}  ${DIM}· local WordPress environment${RESET}"
divider
printf '  %s\n' "${BOLD}WordPress administrator${RESET}"
printf '    %-10s %s\n' "Username" "${BOLD}${ADMIN_USER}${RESET}"
printf '    %-10s %s\n' "Password" "${BOLD}${ADMIN_PASS}${RESET}"
printf '  %s\n' "${DIM}Use these credentials at /wp-admin/ or the branded /wb-admin/ login.${RESET}"
divider
printf '\n'

# --------------------------------------------------------------------- docker
if ! command -v docker >/dev/null 2>&1; then
  fail "Docker is not installed or not on PATH."
  note "Install Docker Desktop from https://www.docker.com/products/docker-desktop/"
  exit 1
fi

if ! docker compose version >/dev/null 2>&1; then
  fail "Docker Compose v2 is required (docker compose)."
  exit 1
fi

step "Checking Docker"
if ! docker info >/dev/null 2>&1; then
  if [[ "$(uname -s)" == "Darwin" ]]; then
    step "Opening Docker Desktop"
    open -a Docker >/dev/null 2>&1 || true
    printf '    %s' "${DIM}Waiting for the Docker engine${RESET}"
    for i in $(seq 1 120); do
      if docker info >/dev/null 2>&1; then
        break
      fi
      if [[ -t 1 ]]; then
        printf '.'
      fi
      sleep 2
    done
    printf '\n'
  fi
fi

if ! docker info >/dev/null 2>&1; then
  fail "Docker is not ready."
  note "Start Docker Desktop, then run ./start.sh again."
  exit 1
fi
ok "Docker is running"

# ------------------------------------------------------------------ wordpress
step "Starting containers and preparing WordPress"
note "The first run downloads images and can take a few minutes."
SETUP_LOG="$(mktemp -t webiro-start)"
setup_status=0
if [[ -t 1 ]]; then
  WEBIRO_SETUP_QUIET=1 bash bin/docker-setup.sh >"${SETUP_LOG}" 2>&1 &
  setup_pid=$!
  frames=('⠋' '⠙' '⠹' '⠸' '⠼' '⠴' '⠦' '⠧' '⠇' '⠏')
  frame=0
  while kill -0 "${setup_pid}" 2>/dev/null; do
    printf '\r    %s %s' "${frames[$((frame % 10))]}" "${DIM}Preparing containers and WordPress…${RESET}"
    sleep 0.12
    frame=$((frame + 1))
  done
  printf '\r\033[K'
  if wait "${setup_pid}"; then :; else setup_status=$?; fi
  setup_pid=""
else
  if WEBIRO_SETUP_QUIET=1 bash bin/docker-setup.sh >"${SETUP_LOG}" 2>&1; then :; else setup_status=$?; fi
fi

if [[ "${setup_status}" -ne 0 ]]; then
  printf '\n'
  fail "WordPress setup did not complete."
  note "Recent setup output:"
  tail -n 30 "${SETUP_LOG}" || true
  exit 1
fi
ok "WordPress, theme, plugin and default pages are ready"

step "Configuring the administrator account"
admin_output=""
if docker compose --profile tools run --rm wpcli wp user get "$ADMIN_USER" --field=ID >/dev/null 2>&1; then
  if ! admin_output=$(docker compose --profile tools run --rm wpcli wp user update "$ADMIN_USER" \
    --user_pass="$ADMIN_PASS" \
    --user_email="$ADMIN_EMAIL" \
    --display_name="$ADMIN_NAME" \
    --role=administrator 2>&1); then
    fail "Could not update the administrator account."
    printf '%s\n' "${admin_output}" | tail -n 10
    exit 1
  fi
else
  if ! admin_output=$(docker compose --profile tools run --rm wpcli wp user create "$ADMIN_USER" "$ADMIN_EMAIL" \
    --user_pass="$ADMIN_PASS" \
    --display_name="$ADMIN_NAME" \
    --role=administrator 2>&1); then
    fail "Could not create the administrator account."
    printf '%s\n' "${admin_output}" | tail -n 10
    exit 1
  fi
fi
ok "Administrator ready: ${ADMIN_USER}"

# ---------------------------------------------------------------- phpmyadmin
step "Starting phpMyAdmin"
if ! docker compose up -d phpmyadmin >/dev/null 2>&1; then
  fail "Could not start phpMyAdmin."
  note "Check: docker compose logs phpmyadmin"
  exit 1
fi

pma_ready=0
for _ in $(seq 1 60); do
  if curl -fsS -o /dev/null "${PMA_URL}/" 2>/dev/null; then
    pma_ready=1
    break
  fi
  sleep 1
done

if [[ "$pma_ready" -eq 1 ]]; then
  ok "phpMyAdmin is reachable"
else
  warn "phpMyAdmin is still starting. Check: docker compose logs phpmyadmin"
fi

# -------------------------------------------------------------------- summary
printf '\n'
divider
printf '  %s %s\n' "${BOLD}${GREEN}READY${RESET}" "${DIM}— your local environment is running${RESET}"
divider
printf '  %-14s %s\n' "${CYAN}WordPress${RESET}" "${BOLD}${WP_URL}${RESET}"
printf '  %-14s %s\n' "${CYAN}Admin panel${RESET}" "${WP_URL}/wp-admin/"
printf '  %-14s %s\n' "${CYAN}Branded login${RESET}" "${WP_URL}/wb-admin/"
printf '  %-14s %s\n' "${CYAN}phpMyAdmin${RESET}" "${BOLD}${PMA_URL}${RESET}"
divider
printf '  %s\n' "${BOLD}WordPress administrator${RESET}"
printf '    %-10s %s\n' "Username" "${BOLD}${ADMIN_USER}${RESET}"
printf '    %-10s %s\n' "Password" "${BOLD}${ADMIN_PASS}${RESET}"
divider
printf '  %s\n' "${BOLD}phpMyAdmin login${RESET}"
printf '    %-10s %s\n' "Server" "db (preconfigured)"
printf '    %-10s %s\n' "Username" "${WP_DB_USER}"
printf '    %-10s %s\n' "Password" "${WP_DB_PASSWORD}"
printf '    %-10s %s\n' "Database" "${WP_DB_NAME}"
printf '  %s\n' "${DIM}Root database credentials are stored in the gitignored .env file.${RESET}"
divider
printf '  %s\n' "${DIM}Stop:  npm run docker:down     Reset:  npm run docker:reset${RESET}"
printf '\n'
