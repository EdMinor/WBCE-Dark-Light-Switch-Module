<?php
/**
 * Dark/Light Switch Module - Functions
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

/**
 * Get module setting value
 * 
 * @param string $name Setting name
 * @param mixed $default Default value if setting not found
 * @return mixed Setting value or default
 */
function dark_light_get_setting($name, $default = null) {
    global $database;
    
    $sql = "SELECT `setting_value` FROM `" . TABLE_PREFIX . "mod_dark_light_settings` 
            WHERE `setting_name` = '" . $database->escapeString($name) . "'";
    
    $result = $database->query($sql);
    if ($result && $result->numRows() > 0) {
        $row = $result->fetchRow();
        return $row['setting_value'];
    }
    
    return $default;
}

/**
 * Set module setting value
 * 
 * @param string $name Setting name
 * @param mixed $value Setting value
 * @return bool Success status
 */
function dark_light_set_setting($name, $value) {
    global $database;
    
    $sql = "INSERT INTO `" . TABLE_PREFIX . "mod_dark_light_settings` 
            (`setting_name`, `setting_value`) 
            VALUES ('" . $database->escapeString($name) . "', '" . $database->escapeString($value) . "')
            ON DUPLICATE KEY UPDATE `setting_value` = '" . $database->escapeString($value) . "'";
    
    return $database->query($sql);
}

/**
 * Check if module is enabled
 * 
 * @return bool Enabled status
 */
function dark_light_is_enabled() {
    return dark_light_get_setting('enabled', '0') === '1';
}

/**
 * Get all module settings
 * 
 * @return array Settings array
 */
function dark_light_get_all_settings() {
    global $database;
    
    $settings = array();
    $sql = "SELECT `setting_name`, `setting_value` FROM `" . TABLE_PREFIX . "mod_dark_light_settings`";
    
    $result = $database->query($sql);
    if ($result && $result->numRows() > 0) {
        while ($row = $result->fetchRow()) {
            $settings[$row['setting_name']] = $row['setting_value'];
        }
    }
    
    return $settings;
}

/**
 * Load module language strings
 * 
 * @param string $lang Language code (EN, DE, etc.)
 * @return array Language strings
 */
function dark_light_load_language($lang = 'EN') {
    $lang_file = __DIR__ . '/languages/' . $lang . '.php';
    
    if (file_exists($lang_file)) {
        include $lang_file;
        return isset($MOD_DARK_LIGHT) ? $MOD_DARK_LIGHT : array();
    }
    
    // Fallback to English
    if ($lang !== 'EN') {
        return dark_light_load_language('EN');
    }
    
    return array();
}

/**
 * Get current language code
 * 
 * @return string Language code
 */
function dark_light_get_language() {
    return defined('LANGUAGE') ? LANGUAGE : 'EN';
}

/**
 * Get language string
 * 
 * @param string $key Language key
 * @param string $lang Language code
 * @return string Language string
 */
function dark_light_lang($key, $lang = null) {
    if ($lang === null) {
        $lang = dark_light_get_language();
    }
    
    $strings = dark_light_load_language($lang);
    return isset($strings[$key]) ? $strings[$key] : $key;
}