<?php
/**
 * Dashboard Boxes -- plugin manifest.
 *
 * @package  DashboardBoxes
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 */

// Only ever read by Plugin Manager, inside the admin, where this is defined.
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

/**
 * Links shown in the Plugin Manager, alongside Install / Uninstall / Disable.
 *
 * Zen Cart echoes `pluginDescription` into the Plugin Manager's info box as
 * raw HTML, so the buttons live here, where the store owner is already
 * looking.
 *
 * ReadMe opens README.md through the plugin's own admin page
 * (index.php?cmd=dashboard_boxes_readme): behind the admin login, superusers
 * only, in its own window. It is shown only to superusers; the page enforces
 * that too, because Zen Cart 2.0 and 2.1 keep the description they first saw.
 * Forum Thread and GitHub go off-site, so they open in a new window with
 * rel="noopener noreferrer" (zencart/zencart#8031).
 *
 * On v2.0 and v2.1 the description is written only by the INSERT that first
 * creates the plugin_control row, so nothing else state-dependent belongs
 * here.
 */
$dbxReadmeUrl = 'index.php?cmd=dashboard_boxes_readme';
// Zen Cart 3.0.0 reads every manifest on every admin page, early (template resolver),
// before admin access is set up: zen_is_superuser() there is a fatal "Undefined constant
// SUPERUSER_PROFILE" that takes down the whole admin. Ask only once that exists.
$dbxShowReadme = true;
if (function_exists('zen_is_superuser') && defined('SUPERUSER_PROFILE')) {
    $dbxShowReadme = zen_is_superuser();
}
$dbxGithubUrl = 'https://github.com/dbltoe/Dashboard_Boxes';

/**
 * The Zen Cart forum's support thread for this plugin.
 *
 * Set it BEFORE THE FIRST RELEASE: on v2.0 and v2.1 the description is
 * captured on the first scan and never refreshed. The forum runs on XenForo, whose thread address
 * is /threads/<id>/. An empty string renders nothing.
 */
$dbxForumUrl = 'https://www.zen-cart.com/threads/207350';

// One row of buttons: ReadMe | Forum Thread | GitHub, styled as Plugin
// Manager's own. This plugin has no settings page, so there is no Settings
// button.
$dbxButtonGap = '4px';
$dbxButtonStyle = ' style="margin:0 ' . $dbxButtonGap . ' 0 0;padding-left:8px;padding-right:8px"';
$dbxButton = static function ($url, $label) use ($dbxButtonStyle) {
    return '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '"'
        . ' target="_blank" rel="noopener noreferrer"'
        . ' class="btn btn-primary" role="button"' . $dbxButtonStyle . '>' . $label . '</a>';
};

$dbxLinks =
    '<div style="margin:10px 0 0;padding:0 0 0 ' . $dbxButtonGap . '">'
    . ($dbxShowReadme ? $dbxButton($dbxReadmeUrl, 'ReadMe') : '')
    . ($dbxForumUrl !== '' ? $dbxButton($dbxForumUrl, 'Forum Thread') : '')
    . $dbxButton($dbxGithubUrl, 'GitHub')
    . '</div>';

return [
    'pluginVersion' => 'v1.0.3',
    'pluginName' => 'Dashboard Boxes',
    'pluginDescription' =>
        'A modern admin home for Zen Cart 2.0 through 2.3: a strip of today\'s numbers, '
        . 'a sales chart, recent orders with status badges, top sellers, traffic, who\'s '
        . 'online and the rest, in panels you drag into the arrangement you want. Each '
        . 'admin keeps their own layout. Installs from Plugin Manager; no core file is '
        . 'changed, and uninstalling puts the stock dashboard back. On Zen Cart 3.0.0, '
        . 'where this dashboard is part of core, the plugin installs and stands aside.'
        . $dbxLinks,
    // Shown as the Author in Plugin Manager (varchar(64)).
    'pluginAuthor' => 'myZenCartZone.com (dbltoe)',
    // The Zen Cart Plugins Library's ID for this plugin
    // (https://www.zen-cart.com/plugins/dashboard-boxes), assigned on
    // 6 October 2026; the listing's earlier ID 2263 also belonged to another
    // plugin. Plugin Manager sends it to the Library's version check, so it is
    // what makes "a new version is available" report this plugin. An integer.
    'pluginId' => 2461,
    'zcVersions' => ['v2.0.0', 'v2.0.1', 'v2.0.2', 'v2.1.0', 'v2.1.1', 'v2.2.0', 'v2.2.1', 'v2.2.2', 'v2.2.3', 'v2.3.0', 'v3.0.0'],
    'changelog' => 'changelog.txt',
    'github_repo' => $dbxGithubUrl,
    'pluginGroups' => [],
];
