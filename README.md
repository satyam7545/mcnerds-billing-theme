# McNerds Aurora

McNerds Aurora is a dark-default theme overlay for CtrlPanel. It ships compiled CSS and JavaScript, a visitor-persisted light mode toggle, a command palette (`Ctrl/Cmd + K`), mobile bottom navigation with a slide-out drawer, and a JSON-backed admin appearance customizer.

## Included

- **Theme overlay (`themes/aurora/`, `public/themes/aurora/`)** — Restyles the main shell, auth pages (`split`, `centered`, or `background` layouts), dashboard metrics, server cards, store (`Cards` and `Table` views), and admin appearance page. Unoverridden views fall back to `themes/default`.
- **Desktop navigation modes** — Switch between `Sidebar`, `Top Navigation`, and `Compact Dock` from the admin customizer.
- **Mobile navigation** — Fixed bottom bar (`Home`, `Servers`, `Store`, `Menu`) paired with a slide-out drawer and stacked tables on small screens.
- **Light and dark modes** — Defaults to dark (`#090817` canvas, `rgba(22, 19, 44, 0.74)` glass surfaces, `18px` backdrop blur, `#7C3AED` to `#6366F1` primary gradient, `#22D3EE` focus/accent). Visitors can toggle light mode from the top bar or drawer; preferences are stored in `localStorage`.
- **Admin appearance customizer (`/admin/aurora`)** — Update brand name, default mode, desktop and auth layouts, sign-in copy, palette colors, backdrop blur, custom CSS, and uploaded logo, favicon, or sign-in background. Settings persist to `storage/app/aurora-theme.json` with JSON export, import, and reset.

## Requirements

- CtrlPanel 1.2+ / 1.3
- PHP 8.2+

## Installation

1. Clone this repository or copy it to your server:

```bash
git clone https://github.com/satyam7545/mcnerds-billing-theme.git
cd mcnerds-billing-theme
chmod +x install.sh uninstall.sh
```

2. Run the installer against your CtrlPanel directory (defaults to `/var/www/ctrlpanel`):

```bash
sudo bash install.sh /var/www/ctrlpanel
```

The script copies `themes/aurora`, `public/themes/aurora`, `AuroraTheme.php`, `AuroraCustomizerController.php`, and `routes/aurora.php`, wires the customizer route into `routes/web.php`, activates `aurora` in `GeneralSettings`, sets `www-data` ownership, and clears Laravel view, config, route, and application caches.

3. Open `/admin/aurora` in your panel (requires Settings permissions) to configure branding, layout, or media.

## Uninstall

```bash
sudo bash uninstall.sh /var/www/ctrlpanel
```

This restores `default` in `GeneralSettings`, removes the `routes/aurora.php` include from `routes/web.php`, deletes the `aurora` theme files, and clears Laravel caches.
