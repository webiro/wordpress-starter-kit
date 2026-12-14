# Installation and Upgrades

## Requirements

- WordPress 6.5+
- PHP 8.1+
- A standard MySQL/MariaDB database
- Write access for WordPress to install packages (normal admin upload)

The production server does **not** need Node.js, Composer, SSH, WP-CLI or a shell.

## Install the theme

1. Obtain `webiro-starter-kit.zip` (GitHub Release or `npm run package` → `dist/`).
2. **Appearance → Themes → Add New → Upload Theme**.
3. Choose the ZIP and install.
4. Activate **Webiro Starter Kit**.
5. **Appearance → Menus**: create and assign `Primary`, `Footer` and `Legal` menus.
6. **Appearance → Widgets**: populate `Blog Sidebar` and optional `Footer Column 1–3`.
7. **Appearance → Customize → Site Identity**: set logo, title and tagline as needed.
8. Create a static front page if required under **Settings → Reading**.

The theme contains one top-level folder. Do not unzip and upload the inner folders manually; use the ZIP so WordPress places files correctly.

## Install the plugin

1. Obtain `webiro-core.zip`.
2. **Plugins → Add New → Upload Plugin**.
3. Choose the ZIP and install.
4. Activate **Webiro Core**.
5. Open **Webiro** in the admin sidebar. Administrators automatically receive `manage_webiro`.

Activation creates the `webiro_site_manager` role, grants the Webiro capability to administrators and flushes rewrite rules for `/wb-admin/`. It never creates a user account.

## Recommended order

Either order works because the packages are independent. The smoothest sequence is:

1. Install/activate the theme.
2. Install/activate the plugin.
3. Configure branding, typography and login.
4. Assign the Site Manager role to a client account.
5. Configure SEO, WooCommerce and multilingual plugins if used.

## Upgrading

### From a GitHub Release

1. Download the newer ZIP.
2. **Appearance → Themes → Add New → Upload Theme** and confirm replacement, or **Plugins → Add New → Upload Plugin** and choose “Replace current with uploaded”.
3. WordPress keeps options, content and roles. The plugin re-applies role definitions when its version changes.

### From source

```bash
git pull
npm install        # only when dependencies change
npm run build
npm run validate
npm run package
```

Upload the rebuilt ZIPs. Built assets are committed, so a source checkout without `node_modules` can still be packaged after build.

### Version rules

- Theme version: `style.css` and `inc/version.php` must match.
- Plugin version: `webiro-core.php` header and `WEBIRO_CORE_VERSION` must match.
- `CHANGELOG.md` must contain the current versions; `npm run validate` enforces this.

## Rollback

- Keep the previous release ZIP. Re-upload it using the same replace flow.
- If a plugin update causes an admin issue, deactivate Webiro Core via **Plugins** or rename its folder over SFTP; the theme continues to work.
- If a theme update causes a frontend issue, activate another theme; plugin settings and roles remain.
- The plugin never deletes content on deactivation. Deletion cleanup is documented in [plugin.md](plugin.md#uninstall).

## Multisite

The packages can be network-activated. The role is site-level (not network-wide), and uninstall attempts option cleanup per site when WordPress runs the uninstall routine in a multisite context. Network-level capabilities are explicitly denied to the Site Manager role.

## Uninstalling

- **Deactivate** removes no data and does not remove the role.
- **Delete** (plugin) runs `uninstall.php`: removes Webiro options, removes `manage_webiro` from administrators, and removes the Site Manager role **only when no user still has it**.
- Deleting the theme removes theme files only; content and plugin settings remain.
