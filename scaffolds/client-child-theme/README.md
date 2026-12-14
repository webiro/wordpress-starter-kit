# Client child theme scaffold

Copy this folder into a client project as:

```text
wp-content/themes/<client-slug>/
```

Then:

1. Rename the folder to the project slug (lowercase, hyphens).
2. Update `Theme Name`, `Text Domain` and the `webiro_client_*` prefix if needed.
3. Keep `Template: webiro-starter-kit` so the parent theme is inherited.
4. Put structural overrides in this child theme; put small CSS/JS tweaks in the
   parent theme's `assets/custom/app.css` and `assets/custom/app.js`.
5. Use Webiro Core settings for branding, typography, login and attribution.

The child theme inherits all parent templates, components, section parts and
block patterns automatically. Only copy a template from the parent when the
project genuinely needs a structural change, and record why in the project
changelog.
