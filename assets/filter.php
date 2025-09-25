<?php
/**
 * Dark/Light Switch Module - Output Filter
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

// Include required files
require_once __DIR__ . '/../functions.php';

/**
 * Output filter function for Dark/Light Switch
 */
function opff_dark_light_switch(&$content, $page_id, $section_id, $module, $wb) {
    // Check if module is enabled
    if (!dark_light_is_enabled()) {
        return true;
    }

    // Get module settings
    $settings = dark_light_get_all_settings();

    // Generate CSS and JS URLs
    $css_url = WB_URL . '/modules/dark_light/assets/darklight.css';
    $js_url = WB_URL . '/modules/dark_light/assets/darklight.js';

    // Inline script for immediate theme application (prevents flash)
    $inline_script = '
<script>
(function() {
    try {
        var theme = localStorage.getItem("dl-theme-preference") || "' . $settings['default_theme'] . '";
        if (theme === "system") {
            theme = window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
        }
        document.documentElement.setAttribute("data-theme", theme);
    } catch(e) {
        document.documentElement.setAttribute("data-theme", "' . $settings['default_theme'] . '");
    }
})();
</script>';

    // JavaScript settings
    $js_settings = json_encode([
        'enabled' => true,
        'defaultTheme' => $settings['default_theme'],
        'buttonPosition' => $settings['button_position'],
        'buttonSize' => $settings['button_size'],
        'showIcon' => $settings['show_icon'] === '1',
        'showText' => $settings['show_text'] === '1'
    ]);

    $js_settings_script = '
<script>
window.dlModuleSettings = ' . $js_settings . ';
</script>';

    // Register files using OPF system
    if (function_exists('opf_register_frontend_files')) {
        // Register inline script for immediate theme application
        opf_register_frontend_files($inline_script, 'js', 'head');
        
        // Register CSS file
        opf_register_frontend_files($css_url, 'css', 'head');
        
        // Register JavaScript settings
        opf_register_frontend_files($js_settings_script, 'js', 'head');
        
        // Register main JavaScript file
        opf_register_frontend_files($js_url, 'js', 'head');
    }

    return true;
}
