<?php
/**
 * Dark/Light Switch Module - Uninstallation
 * 
 * @category        modules
 * @package         dark_light
 * @author          WBCE Developer
 * @license         http://www.gnu.org/licenses/gpl.html
 * @platform        WBCE CMS 1.4.x and higher
 * @version         1.0.0
 */

// Prevent direct file access
if(count(get_included_files()) == 1) {
    header("Location: ../index.php", true, 301);
    exit;
}

// Uninstallation message
$uninstall_message = 'Dark/Light Switch module uninstalled successfully!';

// Remove output filter
if (function_exists('opf_register_filter')) {
    $sql = "DELETE FROM `" . TABLE_PREFIX . "mod_outputfilter_dashboard` 
            WHERE `name` = 'Dark/Light Switch'";
    if (!$database->query($sql)) {
        $uninstall_message = 'Error removing output filter: ' . $database->get_error();
    }
}

// Drop settings table
$sql = "DROP TABLE IF EXISTS `" . TABLE_PREFIX . "mod_dark_light_settings`";

if (!$database->query($sql)) {
    $uninstall_message = 'Error removing settings table: ' . $database->get_error();
}
