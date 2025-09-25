<?php
/**
 * Dark/Light Switch Module - Test Page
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

// Get current settings
$settings = dark_light_get_all_settings();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dark/Light Switch Module Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: var(--dl-bg-primary, #ffffff);
            color: var(--dl-text-primary, #000000);
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        .card {
            background-color: var(--dl-bg-secondary, #f8f9fa);
            border: 1px solid var(--dl-border-color, #dee2e6);
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            box-shadow: 0 2px 4px var(--dl-shadow, rgba(0,0,0,0.1));
        }
        .settings {
            background-color: var(--dl-bg-primary, #ffffff);
            border: 1px solid var(--dl-border-color, #dee2e6);
            border-radius: 4px;
            padding: 15px;
            margin: 10px 0;
        }
        .status {
            padding: 10px;
            border-radius: 4px;
            margin: 10px 0;
        }
        .status.enabled {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        .status.disabled {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Dark/Light Switch Module Test</h1>
        
        <div class="card">
            <h2>Module Status</h2>
            <div class="status <?php echo dark_light_is_enabled() ? 'enabled' : 'disabled'; ?>">
                Module is <?php echo dark_light_is_enabled() ? 'ENABLED' : 'DISABLED'; ?>
            </div>
        </div>
        
        <div class="card">
            <h2>Current Settings</h2>
            <div class="settings">
                <p><strong>Enabled:</strong> <?php echo $settings['enabled'] ?? 'Not set'; ?></p>
                <p><strong>Default Theme:</strong> <?php echo $settings['default_theme'] ?? 'Not set'; ?></p>
                <p><strong>Button Position:</strong> <?php echo $settings['button_position'] ?? 'Not set'; ?></p>
                <p><strong>Button Size:</strong> <?php echo $settings['button_size'] ?? 'Not set'; ?></p>
                <p><strong>Show Icon:</strong> <?php echo $settings['show_icon'] ?? 'Not set'; ?></p>
                <p><strong>Show Text:</strong> <?php echo $settings['show_text'] ?? 'Not set'; ?></p>
            </div>
        </div>
        
        <div class="card">
            <h2>Test Content</h2>
            <p>This is a test page to verify the Dark/Light Switch module functionality.</p>
            <p>If the module is enabled, you should see a theme switcher button on this page.</p>
            <p>Try clicking the button to toggle between light and dark themes.</p>
            
            <h3>Sample Elements</h3>
            <div class="card">
                <h4>Card Title</h4>
                <p>This is a card with some content to test theme switching.</p>
                <button type="button">Sample Button</button>
            </div>
        </div>
    </div>
    
    <?php if (dark_light_is_enabled()): ?>
    <!-- Include module assets -->
    <link rel="stylesheet" href="<?php echo WB_URL; ?>/modules/dark_light_dev/assets/darklight.css">
    <script>
        // Inline script for immediate theme application
        (function() {
            try {
                var theme = localStorage.getItem("dl-theme-preference") || "<?php echo $settings['default_theme']; ?>";
                if (theme === "system") {
                    theme = window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
                }
                document.documentElement.setAttribute("data-theme", theme);
            } catch(e) {
                document.documentElement.setAttribute("data-theme", "<?php echo $settings['default_theme']; ?>");
            }
        })();
        
        // Module settings
        window.dlModuleSettings = {
            enabled: true,
            defaultTheme: "<?php echo $settings['default_theme']; ?>",
            buttonPosition: "<?php echo $settings['button_position']; ?>",
            buttonSize: "<?php echo $settings['button_size']; ?>",
            showIcon: <?php echo $settings['show_icon'] === '1' ? 'true' : 'false'; ?>,
            showText: <?php echo $settings['show_text'] === '1' ? 'true' : 'false'; ?>
        };
    </script>
    <script src="<?php echo WB_URL; ?>/modules/dark_light_dev/assets/darklight.js" defer></script>
    <?php endif; ?>
</body>
</html>