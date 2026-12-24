<?php

declare(strict_types=1);

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

/**
 * @author: torvista
 * @link: https://github.com/torvista/Zen_Cart-Structured_Data
 * @license GNU General Public License v2.0 (see LICENSE)
 * @version torvista 08 Feb 2025
 */
define('ERROR_SUPERDATA_CONFLICTING_FILE', 'SuperData did not alter the existing Structured Data file at %s. Rename or remove that file after making a backup, then run the installation again.');
