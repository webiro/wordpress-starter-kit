# Documentation

Detailed guides for the Webiro WordPress Starter Kit. Start with the root [README](../README.md) for installation and feature overview.

| Document | Audience | Contents |
| --- | --- | --- |
| [architecture.md](architecture.md) | Developers | Repository layers, package boundaries, request flow |
| [installation.md](installation.md) | Site owners / developers | Theme and plugin installation, upgrades, rollback |
| [development.md](development.md) | Developers | Local setup, commands, coding conventions |
| [docker.md](docker.md) | Developers | Local WordPress/MariaDB test stack, WP-CLI, reset |
| [using-in-a-project.md](using-in-a-project.md) | Agents / developers | Client project adoption, prompt template, workflow |
| [site-blueprints.md](site-blueprints.md) | Agents / designers | Corporate, service, ecommerce and blog page maps |
| [components-and-patterns.md](components-and-patterns.md) | Developers | PHP components, section parts, block patterns |
| [page-layouts.md](page-layouts.md) | Agents / developers | Default home, blog, about and contact layouts |
| [woocommerce.md](woocommerce.md) | Developers | Shop, product, cart, checkout and My Account structure |
| [build-and-release.md](build-and-release.md) | Maintainers | Build pipeline, validation, ZIP packaging, GitHub Actions |
| [theme.md](theme.md) | Theme developers | Templates, hooks, asset loading, child themes |
| [plugin.md](plugin.md) | Plugin developers | Bootstrap, modules, public API, lifecycle |
| [settings-api.md](settings-api.md) | Plugin developers | Field types, sanitization, extension hooks |
| [branding.md](branding.md) | Developers / designers | Branding storage, CSS variables, JS config |
| [typography.md](typography.md) | Developers / designers | Local fonts, font stacks, admin/login typography |
| [login.md](login.md) | Developers / administrators | Branded login, auth compatibility, recovery |
| [roles-and-capabilities.md](roles-and-capabilities.md) | Developers / administrators | Site Manager role, restrictions, guard rails |
| [compatibility.md](compatibility.md) | Developers | WooCommerce, SEO plugins, WPML/Polylang, LiteSpeed |
| [design-system.md](design-system.md) | Designers / developers | Token architecture, typography, spacing, breakpoints, RTL/LTR conventions |
| [anti-ai-slop.md](anti-ai-slop.md) | Agents / designers | Mandatory anti-generic-AI design standard and review checklist |
| [ui-ux-pro-max.md](ui-ux-pro-max.md) | Agents / maintainers | Official UI/UX Pro Max skill: location, usage, update procedure |
| [ui-kit.md](ui-kit.md) | Developers / designers | Persian-first UI component kit: categories, variants, architecture |
| [component-usage.md](component-usage.md) | Developers | PHP usage examples for UI Kit template parts and components |
| [customization.md](customization.md) | Developers | Safe client customization workflow |
| [troubleshooting.md](troubleshooting.md) | Support / developers | Symptom → cause → recovery table |

Conventions used throughout:

- `theme/` refers to `theme/webiro-starter-kit/`.
- `plugin/` refers to `plugin/webiro-core/`.
- Commands run from the repository root unless stated otherwise.
- Docker is development-only; production installs use the release ZIPs.
