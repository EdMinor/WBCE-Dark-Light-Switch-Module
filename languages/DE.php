<?php
/**
 * Dark/Light Switch Module - German Language File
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
    'MODULE_TITLE' => 'Hell/Dunkel Umschalter',
    'MODULE_DESCRIPTION' => 'Ein globaler Hell/Dunkel-Theme-Umschalter, der ohne Template-Modifikationen funktioniert.',
    
    // Admin interface
    'ADMIN_TITLE' => 'Hell/Dunkel Umschalter Einstellungen',
    'ADMIN_DESCRIPTION' => 'Konfigurieren Sie das globale Hell/Dunkel-Theme-Switching für Ihre Website.',
    
    // Settings
    'SETTING_ENABLED' => 'Theme-Umschalter aktivieren',
    'SETTING_ENABLED_DESC' => 'Zeigen Sie den Theme-Umschalter-Button im Frontend an',
    'DEFAULT_THEME' => 'Standard-Theme',
    'DEFAULT_THEME_DESC' => 'Das Standard-Theme, wenn keine Benutzereinstellung festgelegt ist',
    'BUTTON_POSITION' => 'Button-Position',
    'BUTTON_POSITION_DESC' => 'Position des Theme-Umschalter-Buttons',
    'BUTTON_SIZE' => 'Button-Größe',
    'BUTTON_SIZE_DESC' => 'Größe des Theme-Umschalter-Buttons',
    'SHOW_ICON' => 'Icon anzeigen',
    'SHOW_ICON_DESC' => 'Icon im Theme-Umschalter-Button anzeigen',
    'SHOW_TEXT' => 'Text anzeigen',
    'SHOW_TEXT_DESC' => 'Text im Theme-Umschalter-Button anzeigen',
    
    // Theme options
    'THEME_LIGHT' => 'Hell',
    'THEME_DARK' => 'Dunkel',
    'THEME_SYSTEM' => 'System',
    
    // Position options
    'POSITION_TOP_LEFT' => 'Oben links',
    'POSITION_TOP_RIGHT' => 'Oben rechts',
    'POSITION_BOTTOM_LEFT' => 'Unten links',
    'POSITION_BOTTOM_RIGHT' => 'Unten rechts',
    
    // Size options
    'SIZE_SMALL' => 'Klein',
    'SIZE_MEDIUM' => 'Mittel',
    'SIZE_LARGE' => 'Groß',
    
    // Frontend
    'BUTTON_LABEL' => 'Theme umschalten',
    'BUTTON_ARIA_LIGHT' => 'Zu hellem Theme wechseln',
    'BUTTON_ARIA_DARK' => 'Zu dunklem Theme wechseln',
    
    // Messages
    'SETTINGS_SAVED' => 'Einstellungen erfolgreich gespeichert!',
    'SETTINGS_ERROR' => 'Fehler beim Speichern der Einstellungen. Bitte versuchen Sie es erneut.',
    'INSTALL_SUCCESS' => 'Hell/Dunkel Umschalter Modul erfolgreich installiert!',
    'UNINSTALL_SUCCESS' => 'Hell/Dunkel Umschalter Modul erfolgreich deinstalliert!',
    
    // Help
    'HELP_TITLE' => 'Hilfe',
    'HELP_DESCRIPTION' => 'Dieses Modul fügt Ihrer Website einen Theme-Umschalter-Button hinzu, der Besuchern ermöglicht, zwischen hellen und dunklen Themes zu wechseln.',
    'HELP_USAGE' => 'Verwendung: Aktivieren Sie das Modul und konfigurieren Sie das Button-Aussehen. Der Umschalter erscheint automatisch auf allen Seiten.',
    'HELP_CUSTOMIZATION' => 'Anpassung: Sie können die Button-Position, -Größe und -Aussehen in den obigen Einstellungen anpassen.',
    'HELP_COMPATIBILITY' => 'Kompatibilität: Dieses Modul funktioniert mit den meisten WBCE-Templates ohne Modifikationen.'
);