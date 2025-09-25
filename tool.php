<?php
/**
 * Dark/Light Switch Module - Admin Tool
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

// Load language strings
$lang = dark_light_get_language();
$L = dark_light_load_language($lang);

// Initialize admin object
//$admin = new admin('admintools', 'admintools', true, true);

// Check permissions
if (!$admin->get_permission('admintools')) {
    $admin->print_error('Access denied');
}

// Process form submission
if ($admin->get_post('save_settings')) {
    if (!$admin->checkFTAN()) {
        $admin->print_error('Invalid security token');
    }
    
    // Get form data
    $enabled = $admin->get_post('enabled') ? '1' : '0';
    $default_theme = $admin->get_post('default_theme');
    $button_position = $admin->get_post('button_position');
    $button_size = $admin->get_post('button_size');
    $show_icon = $admin->get_post('show_icon') ? '1' : '0';
    $show_text = $admin->get_post('show_text') ? '1' : '0';
    
    // Validate data
    $valid_themes = array('light', 'dark', 'system');
    $valid_positions = array('top-left', 'top-right', 'bottom-left', 'bottom-right');
    $valid_sizes = array('small', 'medium', 'large');
    
    if (!in_array($default_theme, $valid_themes)) {
        $default_theme = 'light';
    }
    if (!in_array($button_position, $valid_positions)) {
        $button_position = 'top-right';
    }
    if (!in_array($button_size, $valid_sizes)) {
        $button_size = 'medium';
    }
    
    // Save settings
    $settings = array(
        'enabled' => $enabled,
        'default_theme' => $default_theme,
        'button_position' => $button_position,
        'button_size' => $button_size,
        'show_icon' => $show_icon,
        'show_text' => $show_text
    );
    
    $success = true;
    foreach ($settings as $name => $value) {
        if (!dark_light_set_setting($name, $value)) {
            $success = false;
            break;
        }
    }
    
    if ($success) {
        $admin->print_success($L['SETTINGS_SAVED']);
    } else {
        $admin->print_error($L['SETTINGS_ERROR']);
    }
}

// Get current settings
$current_settings = dark_light_get_all_settings();


// Print page description (title is handled by print_header)
echo '<p>' . $L['ADMIN_DESCRIPTION'] . '</p>';

// Print form
echo '<form method="post" action="' . $_SERVER['REQUEST_URI'] . '">';
echo $admin->getFTAN();
echo '<input type="hidden" name="save_settings" value="1">';

echo '<div class="admin-form">';
echo '<fieldset>';
echo '<legend>General Settings</legend>';

// Enable/Disable setting
echo '<div class="form-group">';
echo '<label for="enabled">';
echo '<input type="checkbox" id="enabled" name="enabled" value="1"';
echo (isset($current_settings['enabled']) && $current_settings['enabled'] === '1') ? ' checked' : '';
echo '> ' . $L['SETTING_ENABLED'];
echo '</label>';
echo '<p class="help-text">' . $L['SETTING_ENABLED_DESC'] . '</p>';
echo '</div>';

// Default theme
echo '<div class="form-group">';
echo '<label for="default_theme">' . $L['DEFAULT_THEME'] . '</label>';
echo '<select id="default_theme" name="default_theme">';
$themes = array('light' => $L['THEME_LIGHT'], 'dark' => $L['THEME_DARK'], 'system' => $L['THEME_SYSTEM']);
foreach ($themes as $value => $label) {
    echo '<option value="' . $value . '"';
    echo (isset($current_settings['default_theme']) && $current_settings['default_theme'] === $value) ? ' selected' : '';
    echo '>' . $label . '</option>';
}
echo '</select>';
echo '<p class="help-text">' . $L['DEFAULT_THEME_DESC'] . '</p>';
echo '</div>';

echo '</fieldset>';

echo '<fieldset>';
echo '<legend>Button Appearance</legend>';

// Button position
echo '<div class="form-group">';
echo '<label for="button_position">' . $L['BUTTON_POSITION'] . '</label>';
echo '<select id="button_position" name="button_position">';
$positions = array(
    'top-left' => $L['POSITION_TOP_LEFT'],
    'top-right' => $L['POSITION_TOP_RIGHT'],
    'bottom-left' => $L['POSITION_BOTTOM_LEFT'],
    'bottom-right' => $L['POSITION_BOTTOM_RIGHT']
);
foreach ($positions as $value => $label) {
    echo '<option value="' . $value . '"';
    echo (isset($current_settings['button_position']) && $current_settings['button_position'] === $value) ? ' selected' : '';
    echo '>' . $label . '</option>';
}
echo '</select>';
echo '<p class="help-text">' . $L['BUTTON_POSITION_DESC'] . '</p>';
echo '</div>';

// Button size
echo '<div class="form-group">';
echo '<label for="button_size">' . $L['BUTTON_SIZE'] . '</label>';
echo '<select id="button_size" name="button_size">';
$sizes = array(
    'small' => $L['SIZE_SMALL'],
    'medium' => $L['SIZE_MEDIUM'],
    'large' => $L['SIZE_LARGE']
);
foreach ($sizes as $value => $label) {
    echo '<option value="' . $value . '"';
    echo (isset($current_settings['button_size']) && $current_settings['button_size'] === $value) ? ' selected' : '';
    echo '>' . $label . '</option>';
}
echo '</select>';
echo '<p class="help-text">' . $L['BUTTON_SIZE_DESC'] . '</p>';
echo '</div>';

// Show icon
echo '<div class="form-group">';
echo '<label for="show_icon">';
echo '<input type="checkbox" id="show_icon" name="show_icon" value="1"';
echo (isset($current_settings['show_icon']) && $current_settings['show_icon'] === '1') ? ' checked' : '';
echo '> ' . $L['SHOW_ICON'];
echo '</label>';
echo '<p class="help-text">' . $L['SHOW_ICON_DESC'] . '</p>';
echo '</div>';

// Show text
echo '<div class="form-group">';
echo '<label for="show_text">';
echo '<input type="checkbox" id="show_text" name="show_text" value="1"';
echo (isset($current_settings['show_text']) && $current_settings['show_text'] === '1') ? ' checked' : '';
echo '> ' . $L['SHOW_TEXT'];
echo '</label>';
echo '<p class="help-text">' . $L['SHOW_TEXT_DESC'] . '</p>';
echo '</div>';

echo '</fieldset>';

// Submit button
echo '<div class="form-actions">';
echo '<button type="submit" class="btn btn-primary">Save Settings</button>';
echo '</div>';

echo '</div>';
echo '</form>';
