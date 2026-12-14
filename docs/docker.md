# Docker test environment

The repository includes a local WordPress + MariaDB stack for testing the theme
and plugin together without touching production. It is development tooling
only and is never included in the theme or plugin ZIPs.

## Requirements

- Docker Desktop or Docker Engine with Compose v2 (`docker compose`)
- Node.js 20+ (used to generate `.env` and build assets)
- `curl` (used by the setup script to wait for WordPress)

## Quick start

```bash
npm install     # first time only
./start.sh      # or: npm start
```

`./start.sh` is the friendly one-command path. It opens Docker Desktop when the
engine is not running, creates `.env` with random local database passwords,
starts WordPress, MariaDB and phpMyAdmin, installs and activates both packages,
seeds the default pages and sets a known local administrator account. The
administrator username and password are printed at the top of the terminal
immediately, and again in the summary at the end. Override them by editing
`WP_ADMIN_USER`, `WP_ADMIN_PASSWORD` and `WP_ADMIN_DISPLAY_NAME` in `.env`.

For the lower-level path:

```bash
npm run docker:setup   # creates .env on first run, starts containers, installs WP
```

Open `http://localhost:8080` for the site and `http://localhost:8081` for
phpMyAdmin. The setup script prints the admin URL, branded login URL and
username. Database passwords are generated randomly and stored only in the
gitignored `.env` file.

On first setup it also creates the default Home, Blog, About Us, Contact Us and
Privacy Policy pages, assigns the front/posts pages and builds the Primary,
Footer and Legal menus. Set `WP_SEED_CONTENT=0` in `.env` to skip this.

### What gets created

- `db` — MariaDB 11.4 with a persistent `db_data` volume.
- `wordpress` — WordPress 7.2 on PHP 8.5/Apache (`wordpress:7.2-php8.5-apache`); the `wpcli` service uses `wordpress:cli-php8.5`. Bump both tags together when moving to a newer WordPress/PHP. `wp_data` holds core and
  uploads; the repository theme and plugin are bind-mounted at:
  - `/var/www/html/wp-content/themes/webiro-starter-kit`
  - `/var/www/html/wp-content/plugins/webiro-core`
- `wpcli` — on-demand WP-CLI service sharing the WordPress volumes. The
  repository `tooling/` directory is mounted read-only at
  `/var/www/html/wp-content/tooling`, so the page seeder can run with
  `wp eval-file`.
- `phpmyadmin` — phpMyAdmin 5.2 on `http://localhost:8081`, preconfigured to
  connect to the `db` service. Sign in with `WP_DB_USER` / `WP_DB_PASSWORD` from
  `.env`. Change the port with `WP_PMA_PORT`.

Because the theme and plugin are mounted directly from the checkout, editing
PHP/CSS/JS in the repository is reflected immediately. Run `npm run build` after
changing Tailwind/JS sources so the compiled assets are refreshed.

## Commands

| Command | Purpose |
| --- | --- |
| `npm start` (`./start.sh`) | One command: Docker, full stack, admin account and credentials |
| `npm run docker:setup` | Start stack and install/activate theme + plugin |
| `npm run docker:up` | Start containers without running installation |
| `npm run docker:down` | Stop containers (data volumes kept) |
| `npm run docker:reset` | Remove containers and volumes (fresh install next time) |
| `npm run docker:logs` | Follow WordPress container logs |
| `npm run docker:wp -- <args>` | Run WP-CLI in the `wpcli` container |
| `npm run docker:seed` | Create default pages and menus (idempotent) |
| `npm run docker:init` | Create `.env` with random local passwords only |

Examples:

```bash
npm run docker:wp -- plugin list
npm run docker:wp -- theme list
npm run docker:wp -- option get home
npm run docker:wp -- user list --role=webiro_site_manager
npm run docker:wp -- rewrite flush --hard
```

## Configuration

Run `npm run docker:init` to create `.env` from `.env.example`. Edit `.env` to
change:

- `WP_PORT` (default `8080`)
- `WP_TITLE`, `WP_ADMIN_USER`, `WP_ADMIN_EMAIL`
- generated `WP_ADMIN_PASSWORD`, `WP_DB_PASSWORD`, `WP_DB_ROOT_PASSWORD`
- `WP_TABLE_PREFIX`, `WP_DEBUG`
- `WP_SEED_CONTENT` (`1` to create the default pages and menus on setup)
- `WP_LOCALE` (site language for the local install, default `fa_IR`)

`.env` is gitignored. Never commit it or reuse its generated passwords on a
real site.

Changing the database password after the `db_data` volume was created requires
`npm run docker:reset` (the database keeps the original credentials).

## Testing notes

- WordPress is installed with pretty permalinks so `/wb-admin/` works.
- `wp-login.php` is always reachable for password-reset and recovery testing.
- Create a test user with the Webiro Site Manager role under **Users** to test
  capability restrictions, admin menu visibility and REST requests.
- WooCommerce/SEO/multilingual/LiteSpeed plugins are not bundled. Install them
  temporarily in the container (or add a local override) when testing those
  compatibility layers; do not commit downloaded plugin ZIPs. After activating
  WooCommerce, run `npm run docker:seed` again to create the shop, cart,
  checkout and My Account pages.

  ```bash
  npm run docker:wp -- plugin install woocommerce --activate
  npm run docker:seed
  ```
- Uploads and database state live in Docker volumes. `npm run docker:reset`
  destroys them.

## Troubleshooting

| Symptom | Fix |
| --- | --- |
| Port 8080 already in use | Change `WP_PORT` in `.env`, then rerun `npm run docker:setup` |
| WordPress unreachable after start | Run `npm run docker:logs`; wait for MariaDB health then retry |
| `/wb-admin/` returns 404 | Run `npm run docker:wp -- rewrite flush --hard` or save permalinks |
| Theme/plugin changes not visible | Confirm the bind mounts are in `compose.yaml` and containers are running |
| DB authentication error after editing `.env` | Run `npm run docker:reset` to recreate the database volume |
| Setup script says password empty | Run `npm run docker:init` (only creates `.env` if missing) |

## Security scope

This stack is for local development only. It uses default local database names,
exposes WordPress over plain HTTP on localhost, and stores generated local
passwords in a gitignored file. Do not expose it to the public internet or use
it as a production deployment recipe.
