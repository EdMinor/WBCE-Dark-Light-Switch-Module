<?php
/**
 * Dark/Light Switch Module - English Language File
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

// Module language strings
$MOD_DARK_LIGHT = array(
    // Module info
    'MODULE_TITLE' => 'Dark/Light Switch',
    'MODULE_DESCRIPTION' => 'A global dark/light theme switcher that works without template modifications.',
    
    // Admin interface
    'ADMIN_TITLE' => 'Dark/Light Switch Settings',
    'ADMIN_DESCRIPTION' => 'Configure global dark/light theme switching for your website.',
    
    // Settings
    'SETTING_ENABLED' => 'Enable Theme Switcher',
    'SETTING_ENABLED_DESC' => 'Show the theme switcher button on the frontend',
    'DEFAULT_THEME' => 'Default Theme',
    'DEFAULT_THEME_DESC' => 'The default theme when no user preference is set',
    'BUTTON_POSITION' => 'Button Position',
    'BUTTON_POSITION_DESC' => 'Position of the theme switcher button',
    'BUTTON_SIZE' => 'Button Size',
    'BUTTON_SIZE_DESC' => 'Size of the theme switcher button',
    'SHOW_ICON' => 'Show Icon',
    'SHOW_ICON_DESC' => 'Display icon in the theme switcher button',
    'SHOW_TEXT' => 'Show Text',
    'SHOW_TEXT_DESC' => 'Display text in the theme switcher button',
    
    // Theme options
    'THEME_LIGHT' => 'Light',
    'THEME_DARK' => 'Dark',
    'THEME_SYSTEM' => 'System',
    
    // Position options
    'POSITION_TOP_LEFT' => 'Top Left',
    'POSITION_TOP_RIGHT' => 'Top Right',
    'POSITION_BOTTOM_LEFT' => 'Bottom Left',
    'POSITION_BOTTOM_RIGHT' => 'Bottom Right',
    
    // Size options
    'SIZE_SMALL' => 'Small',
    'SIZE_MEDIUM' => 'Medium',
    'SIZE_LARGE' => 'Large',
    
    // Frontend
    'BUTTON_LABEL' => 'Toggle theme',
    'BUTTON_ARIA_LIGHT' => 'Switch to light theme',
    'BUTTON_ARIA_DARK' => 'Switch to dark theme',
    
    // Messages
    'SETTINGS_SAVED' => 'Settings saved successfully!',
    'SETTINGS_ERROR' => 'Error saving settings. Please try again.',
    'INSTALL_SUCCESS' => 'Dark/Light Switch module installed successfully!',
    'UNINSTALL_SUCCESS' => 'Dark/Light Switch module uninstalled successfully!',
    
    // Help
    'HELP_TITLE' => 'Help',
    'HELP_DESCRIPTION' => 'This module adds a theme switcher button to your website that allows visitors to toggle between light and dark themes.',
    'HELP_USAGE' => 'Usage: Enable the module and configure the button appearance. The switcher will appear on all pages automatically.',
    'HELP_CUSTOMIZATION' => 'Customization: You can customize the button position, size, and appearance in the settings above.',
    'HELP_COMPATIBILITY' => 'Compatibility: This module works with most WBCE templates without requiring modifications.'
);