# ConnectCue 2.1.2

A lightweight, accessible WordPress connectivity notifier with customizable online/offline toasts.

## Compatibility

- WordPress 6.4+
- Previously tested with WordPress 7.0.2; staging verification on WordPress 7.1 is still recommended.
- PHP 8.0+
- Modern evergreen browsers


## Status toast features

- Premium online, offline and checking toast design
- Built-in dependency-free SVG status icons
- Per-state custom inline SVG icon controls with server-side sanitization
- Accessible close/dismiss button with keyboard focus styling
- Responsive toaster layout with corrected centered animations

## Architecture

- PHP namespace: `Vynatics\ConnectCue`
- Settings option: `connectcue_settings`
- REST health endpoint: `/wp-json/connectcue/v1/ping`
- Frontend global: `window.ConnectCueConfig`
- Asset handles: `connectcue-admin`, `connectcue-frontend`

## Extension hooks

- `connectcue_settings` filters effective settings.
- `connectcue_should_enqueue` controls frontend loading.
- `connectcue_health_response` filters the REST health response.
- `connectcue_loaded` fires after the plugin registers its components.

## Commercial distribution notes

Add your licensing or update-delivery service as a separate module rather than hardcoding a vendor endpoint into the core runtime.

## Upgrade / migration

When installed alongside a previous WP Connection Detector Pro 2.x site database, ConnectCue copies settings from the previous `wpcd_pro_settings` option into `connectcue_settings` on activation (without deleting the source). If no 2.x settings exist, the legacy 1.x settings migration is retained. Disable the older plugin first to avoid duplicate notifications. The renamed plugin is a separate WordPress plugin folder and must be installed as a new plugin rather than as an in-place overwrite.

## WordPress.org slug compatibility

Display name and developer namespace are ConnectCue by Vynatics. The assigned WordPress.org slug, translation text domain and installation directory are `connectcue`. The main plugin file is `connectcue.php`. Existing `connectcue_settings` are preserved.
