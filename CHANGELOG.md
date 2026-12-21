# Changelog

All notable changes to this project are recorded here. This project follows
[Semantic Versioning](https://semver.org/).

## [1.0.3] — 2026-12-20

### Changed

- Tested on Zen Cart 2.0.2, 2.1.1 and 2.2.3, which are now in the manifest's list of supported versions.
- No other changes.

### Upgrading

Upload the `v1.0.3` folder beside the old one, then click **Upgrade** in
Plugin Manager. Saved layouts are kept.

## [1.0.2] — 2026-12-02

### Changed

- **readme.html is replaced by README.md.** The ReadMe button in Plugin
  Manager opens it inside the admin, for superusers only, in its own window
  (`index.php?cmd=dashboard_boxes_readme`); it is no longer a public file
  under `zc_plugins/`. The same README.md is at the root of the download.
- The Plugin Manager buttons read ReadMe | Forum Thread | GitHub.
- Nothing changes on the dashboard; saved layouts are untouched.
- The guide has a Donations section.
- The author is listed as myZenCartZone.com (dbltoe).

### Upgrading

Upload the `v1.0.2` folder beside the old one, then click **Upgrade** in
Plugin Manager. Saved layouts are kept.

## [1.0.1] — 2026-10-06

### Changed

- Plugin ID is now 2461, the ID the Zen Cart Plugins Library assigned on
  6 October 2026 (the listing's earlier ID 2263 belonged to another plugin),
  so update notices in Plugin Manager now report this plugin. No code or
  settings changes; saved layouts are untouched. Upgrading is optional.

### Upgrading

Upload the `v1.0.1` folder beside the old one, then click **Upgrade** in
Plugin Manager. On Zen Cart 2.2 and later, Plugin Manager picks up the new
ID the next time it is opened. On 2.0 and 2.1 it records the ID only when it
first lists the plugin; to set it there, run
`UPDATE plugin_control SET zc_contrib_id = 2461 WHERE unique_key = 'DashboardBoxes';`
in Admin > Tools > Install SQL Patches, which adds your table prefix itself
(in phpMyAdmin, add the prefix to `plugin_control`). It is not required.

## [1.0.0] — 2026-09-21

First release.

The Zen Cart 3.0.0 admin dashboard for Zen Cart 2.0.0 through 2.3, as an
encapsulated plugin: ten panels, drag-and-drop arrangement saved per admin,
order-status colors where the store has them. Nothing outside `zc_plugins/`
is written, and uninstalling restores the stock dashboard.

### Added

- Ten panels: Today at a Glance, Sales, Recent Orders, Traffic History, Orders
  by Status, Top Sellers, Who's Online, New Customers, Sales and Specials,
  Store Snapshot.
- Drag-and-drop across a top strip, a main area and a sidebar, saved per admin
  in the plugin's own table, with a Reset link.
- Status badges from the Orders Status color column on Zen Cart 2.2.1 and
  later; Bootstrap badges below that.
- A width model for every box (full, two thirds or one third of the page, kept with the layout and rendered as a wrapping row), with no control in Free; a layout controller sets it.
- Two notifiers for other plugins: `NOTIFY_DASHBOARD_BOXES_REGISTRY` to add or
  remove panels and `NOTIFY_DASHBOARD_BOXES_LAYOUT` to replace the layout
  that is about to be rendered.
- Chart.js 4.5.1 bundled and served from the plugin directory; no CDN.
- One codebase for Zen Cart v2.0.0 through v2.3 and PHP 8.0 through 8.5,
  verified against each release branch. Installs and stands aside on v3.0.0.

[1.0.3]: https://github.com/dbltoe/Dashboard_Boxes/releases/tag/v1.0.3
[1.0.2]: https://github.com/dbltoe/Dashboard_Boxes/releases/tag/v1.0.2
[1.0.1]: https://github.com/dbltoe/Dashboard_Boxes/releases/tag/v1.0.1
[1.0.0]: https://github.com/dbltoe/Dashboard_Boxes/releases/tag/v1.0.0
