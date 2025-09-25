<?php
/**
 * Dark/Light Switch Module - Installation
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

// Installation message
$install_message = 'Dark/Light Switch module installed successfully!';

// Create settings table
$sql = "CREATE TABLE IF NOT EXISTS `" . TABLE_PREFIX . "mod_dark_light_settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `setting_name` VARCHAR(50) NOT NULL UNIQUE,
    `setting_value` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci";

if (!$database->query($sql)) {
    $install_message = 'Error creating settings table: ' . $database->get_error();
} else {
    // Insert default settings
    $default_settings = [
        'enabled' => '0',
        'default_theme' => 'light',
        'button_position' => 'top-right',
        'button_size' => 'medium',
        'show_icon' => '1',
        'show_text' => '0'
    ];
    
    foreach ($default_settings as $name => $value) {
        $sql = "INSERT INTO `" . TABLE_PREFIX . "mod_dark_light_settings` 
                (`setting_name`, `setting_value`) 
                VALUES ('" . $database->escapeString($name) . "', '" . $database->escapeString($value) . "')
                ON DUPLICATE KEY UPDATE `setting_value` = '" . $database->escapeString($value) . "'";
        
        if (!$database->query($sql)) {
            $install_message = 'Error inserting default settings: ' . $database->get_error();
            break;
        }
    }
    
    // Include OPF functions to ensure constants are defined
    $opf_functions = WB_PATH . '/modules/outputfilter_dashboard/functions.php';
    if (file_exists($opf_functions)) {
        include_once $opf_functions;
    }
    
    // Register output filter as inline filter
    if (function_exists('opf_register_filter') && defined('OPF_TYPE_PAGE_FINAL')) {
        // Generate the filter function code
        $filter_code = '<?php
function opff_dark_light_switch(&$content, $page_id, $section_id, $module, $wb) {
    // Include required files
    require_once WB_PATH . \'/modules/dark_light/functions.php\';
    
    // Check if module is enabled
    if (!dark_light_is_enabled()) {
        return true;
    }

    // Get module settings
    $settings = dark_light_get_all_settings();

    // Generate CSS and JS URLs
    $css_url = WB_URL . \'/modules/dark_light/assets/darklight.css\';
    $js_url = WB_URL . \'/modules/dark_light/assets/darklight.js\';

    // Inline script for immediate theme application (prevents flash)
    $inline_script = \'
<script>
(function() {
    try {
        var theme = localStorage.getItem("dl-theme-preference") || "\' . $settings[\'default_theme\'] . \'";
        if (theme === "system") {
            theme = window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
        }
        document.documentElement.setAttribute("data-theme", theme);
    } catch(e) {
        document.documentElement.setAttribute("data-theme", "\' . $settings[\'default_theme\'] . \'");
    }
})();
</script>\';

    // JavaScript settings
    $js_settings = json_encode([
        \'enabled\' => true,
        \'defaultTheme\' => $settings[\'default_theme\'],
        \'buttonPosition\' => $settings[\'button_position\'],
        \'buttonSize\' => $settings[\'button_size\'],
        \'showIcon\' => $settings[\'show_icon\'] === \'1\',
        \'showText\' => $settings[\'show_text\'] === \'1\'
    ]);

    $js_settings_script = \'
<script>
window.dlModuleSettings = \' . $js_settings . \';
</script>\';

    // Register files using OPF system
    if (function_exists(\'opf_register_frontend_files\')) {
        // Register inline script for immediate theme application
        opf_register_frontend_files($inline_script, \'js\', \'head\');
        
        // Register CSS file
        opf_register_frontend_files($css_url, \'css\', \'head\');
        
        // Register JavaScript settings
        opf_register_frontend_files($js_settings_script, \'js\', \'head\');
        
        // Register main JavaScript file
        opf_register_frontend_files($js_url, \'js\', \'head\');
    }

    return true;
}
?>';
        
        $filter = array(
            'name' => 'Dark/Light Switch',
            'type' => OPF_TYPE_PAGE_FINAL,
            'func' => $filter_code,
            'funcname' => 'opff_dark_light_switch',
            'desc' => 'Global dark/light theme switcher',
            'active' => 1,
            'allowedit' => 0,
            'allowedittarget' => 1,
            'modules' => 'all',
            'pages' => 'all'
        );
        
        if (!opf_register_filter($filter)) {
            $install_message = 'Error registering output filter: ' . $database->get_error();
        }
    }
}
