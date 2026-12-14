# Roles and Capabilities

Webiro Core defines the `webiro_site_manager` role ("Webiro Site Manager"). It is intended for clients and site operators who manage day-to-day content and store operations without owning the hosting-level WordPress installation.

The role is created and refreshed by the plugin on activation and when `webiro_core_role_version` differs from the plugin version. The theme never creates roles.

## Granted capabilities

**Content and media**

`read`, `upload_files`, `edit_posts`, `edit_others_posts`, `edit_published_posts`, `publish_posts`, `delete_posts`, `delete_others_posts`, `delete_published_posts`, `edit_pages`, `edit_others_pages`, `edit_published_pages`, `publish_pages`, `delete_pages`, `delete_others_pages`, `delete_published_pages`, `manage_categories`, `manage_links`, `moderate_comments`, `edit_comment`.

**Users (non-administrators only)**

`list_users`, `create_users`, `edit_users`, `delete_users`.

**Presentation**

`edit_theme_options` (menus, widgets, customizer).

**Webiro**

`manage_webiro` (Webiro dashboard and settings).

**WooCommerce**

`manage_woocommerce`, `view_woocommerce_reports`, product capabilities (`edit_*_products`, `publish_products`, `read_private_products`, `delete_*_products`, product term caps) and order capabilities (`edit_*_shop_orders`, `publish_shop_orders`, `read_private_shop_orders`, `delete_*_shop_orders`, shop order term caps).

## Denied capabilities

Removed after applying the `webiro_core_site_manager_capabilities` filter, so a filter cannot re-grant them:

- Plugin/theme installation, activation, update, deletion and editing:
  `install_plugins`, `activate_plugins`, `update_plugins`, `delete_plugins`, `edit_plugins`, `install_themes`, `update_themes`, `delete_themes`, `edit_themes`, `switch_themes`.
- Core/updates/files: `update_core`, `edit_files`.
- Privileged options and roles: `manage_options`, `promote_users`, `promote_user`, `remove_users`, `unfiltered_html`, `import`, `export`.
- Multisite/network: `manage_network`, `manage_sites`, `manage_network_users`, `manage_network_plugins`, `manage_network_themes`, `manage_network_options`, `upgrade_network`, `setup_network`, `create_sites`, `delete_sites`.

## Enforcement layers

Capabilities alone are not enough because of meta capabilities and crafted requests. The plugin enforces restrictions in several places:

1. **`map_meta_cap` (priority 10, 4 args)**
   - For restricted site managers (has `webiro_site_manager`, is not also an administrator):
     - any denied capability returns `do_not_allow`;
     - `promote_user` always returns `do_not_allow` (blocks changing any role, including their own);
     - `edit_user`, `delete_user`, `remove_user` against a target user who has `manage_options`, `activate_plugins` or is a super admin returns `do_not_allow`;
     - `delete_user` / `remove_user` on themselves returns `do_not_allow`.
2. **`editable_roles`** hides every role except `subscriber`, `contributor`, `author` and `editor` for restricted site managers. This removes administrator and Webiro Site Manager from role dropdowns.
3. **`wp_pre_insert_user_data`** forces the role of newly created users to `subscriber` when a restricted site manager supplies any role outside the assignable list. This closes the crafted POST / REST create-user escalation path where `create_users` is present but `promote_users` is absent.
4. **`user_profile_update_errors`** rejects a self role change when the submitted `role` differs from the stored role.
5. **Page-level checks** in the dashboard, settings and System tab require `manage_webiro`; the settings option-page capability filter maps the group to `manage_webiro`, not `manage_options`.

REST endpoints use the same `create_users`, `edit_user`, `delete_user`, `promote_user` and custom capability checks, so requests to `/wp-json/wp/v2/users` and `/wp-json/wp/v2/settings` hit the same guard rails. Direct admin URLs (`plugins.php?action=activate`, `theme-editor.php`, `update-core.php`, `user-edit.php?user_id=1`) are rejected by capability checks.

## What a site manager can still do

- Create, edit, publish and delete posts/pages/media, moderate comments.
- Create and manage non-administrator users with content roles; reset their passwords (WordPress `edit_users` behavior for non-admins).
- Manage menus, widgets and customizer settings.
- Manage Webiro branding, typography, login and custom CSS settings.
- Manage WooCommerce products, orders and store settings when WooCommerce is active.

## Administrator behavior

Administrators receive `manage_webiro` on activation. They are not affected by `map_meta_cap`, `editable_roles` or role-assignment guards. Removing the plugin capability from an administrator is possible via code/role management but will hide Webiro screens for that administrator.

## Extending capabilities

```php
add_filter( 'webiro_core_site_manager_capabilities', function ( $caps ) {
    $caps['edit_shop_coupons'] = true; // Example: allow coupon management.
    return $caps;
} );
```

Denied capabilities are removed after this filter, so filters cannot re-enable plugin/theme/core installation or administrator management. Test any added capability for escalation paths (for example `edit_users` combined with role assignment is already guarded).

## Changing the role later

If requirements change, edit `Webiro_Core_Roles::site_manager_capabilities()` or the denied list, bump the plugin version (the role refreshes on version change) and add a changelog entry. Do not rely on manually editing roles in the database, because activation/update will re-apply the definition.

## Removing a site manager

An administrator can change the user's role under **Users → All Users**. The role itself remains defined until plugin uninstall (and only if no users have it at that point).
