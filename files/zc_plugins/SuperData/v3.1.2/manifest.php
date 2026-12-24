<?php

declare(strict_types=1);

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

/**
 * @author PRO-Webs.net
 * @link https://pro-webs.net/
 * @contributors torvista, Zen4All, ZenExpert
 * @license GNU General Public License v2.0 (see LICENSE)
 * @version ZenExpert 19 Dec 2025
 */
return [
    'pluginVersion' => 'v3.1.2',
    'pluginName' => 'SuperData',
    'pluginDescription' => 'Modern JSON-LD, Open Graph, and social metadata for Zen Cart.',
    'pluginAuthor' => 'PRO-Webs.net, torvista, Zen4All, ZenExpert',
    'pluginId' => 1984, // Super Data Markup ID in the Zen Cart Plugins Library
    'supportThread' => 'https://www.zen-cart.com/threads/207592',
    'zcVersions' => ['v2.0.0', 'v2.0.1', 'v2.0.2', 'v2.1.0', 'v2.1.1', 'v2.2.0', 'v2.2.1', 'v2.2.2', 'v2.2.3'],
    'changelog' => 'https://github.com/mprough/super_data/blob/master/RELEASE_NOTES_3.1.2.md',
    'github_repo' => 'https://github.com/mprough/super_data',
    'pluginGroups' => [],
];
