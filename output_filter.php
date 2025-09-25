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
require_once __DIR__ . '/functions.php';

// Check if module is enabled
if (!dark_light_is_enabled()) {
    return;
}

// Get module settings
$settings = dark_light_get_all_settings();

// Generate CSS and JS injection code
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

// CSS injection
$css_injection = '<link rel="stylesheet" href="' . $css_url . '" type="text/css" media="all">';

// JavaScript injection with settings
$js_settings = json_encode([
    'enabled' => true,
    'defaultTheme' => $settings['default_theme'],
    'buttonPosition' => $settings['button_position'],
    'buttonSize' => $settings['button_size'],
    'showIcon' => $settings['show_icon'] === '1',
    'showText' => $settings['show_text'] === '1'
]);

$js_injection = '
<script>
window.dlModuleSettings = ' . $js_settings . ';
</script>
<script src="' . $js_url . '" defer></script>';

// Register the injection code to be added to head
if (function_exists('register_frontend_modfiles')) {
    // Add CSS
    register_frontend_modfiles('css', $css_url);
    
    // Add inline script for immediate theme application
    register_frontend_modfiles('js', $inline_script);
    
    // Add JavaScript
    register_frontend_modfiles('js', $js_url);
} else {
    // Fallback: output directly
    echo $inline_script . "\n";
    echo $css_injection . "\n";
    echo $js_injection . "\n";
}
