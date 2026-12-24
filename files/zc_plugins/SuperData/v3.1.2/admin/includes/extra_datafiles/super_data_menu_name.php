<?php

declare(strict_types=1);

if (!defined('IS_ADMIN_FLAG') || IS_ADMIN_FLAG !== true) {
    die('Illegal Access');
}

/**
 * @author: torvista
 * @link: https://github.com/torvista/Zen_Cart-Structured_Data
 * @license GNU General Public License v2.0 (see LICENSE)
 * @version super_data_menu_name.php torvista 08 Feb 2025
 */
// The admin observer supplies the fallback after language files load.
