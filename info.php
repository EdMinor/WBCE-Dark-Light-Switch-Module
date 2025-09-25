<?php
/**
 * Dark/Light Switch Module for WBCE CMS
 * 
 * @category        modules
 * @package         dark_light
 * @author          WBCE Developer
 * @license         http://www.gnu.org/licenses/gpl.html
 * @platform        WBCE CMS 1.4.x and higher
 * @requirements    PHP 7.0 and higher
 * @version         1.0.0
 * @lastmodified    September 25, 2025
 * 
 * A global dark/light theme switcher that works without template modifications.
 * Provides a toggle button in the frontend and admin interface for configuration.
 */

$module_directory = 'dark_light';
$module_name = 'Dark/Light Switch';
$module_function = 'tool';
$module_version = '1.0.0';
$module_platform = '1.4.x';
$module_author = 'EdMin (www.edmin.dev)';
$module_license = 'GNU General Public License';
$module_description = 'A global dark/light theme switcher that works without template modifications. Provides a toggle button in the frontend and admin interface for configuration.';

// Admin Tool configuration for WBCE CMS
if(defined('WBCE_VERSION')){
    $tool_name = 'Dark/Light Switch Settings';
    $tool_description = 'Configure global dark/light theme switching for your website.';
}
