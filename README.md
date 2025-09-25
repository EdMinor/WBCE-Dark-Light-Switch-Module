# Dark/Light Switch Module for WBCE CMS

A professional dark/light theme switcher module for WBCE CMS that works without template modifications. This module provides a global theme switching functionality with a customizable button that appears on all pages.

## Features

- **Global Theme Switching** - Works on all pages without template modifications
- **Automatic Installation** - Installs via ZIP package with automatic output filter registration
- **Customizable Button** - Multiple positions, sizes, and display options
- **User Preferences** - Remembers user's theme choice in browser localStorage
- **Responsive Design** - Works perfectly on desktop, tablet, and mobile devices
- **Accessibility** - Full keyboard navigation and screen reader support
- **Multi-language** - English and German language support
- **Admin Interface** - Easy configuration through WBCE admin panel
- **No Flash** - Instant theme application prevents visual flashing

## Installation

1. Download the latest release ZIP file
2. Go to WBCE Admin Panel → Add-ons → Modules
3. Click "Install" and upload the ZIP file
4. The module will automatically register its output filter
5. Go to Admin Tools → Dark/Light Switch Settings
6. Enable the module and configure your preferences
7. Save settings

## Configuration

### Admin Settings

Access the configuration through **Admin Tools → Dark/Light Switch Settings**:

#### General Settings
- **Enable Theme Switcher** - Turn the module on/off
- **Default Theme** - Choose between Light, Dark, or System preference

#### Button Appearance
- **Button Position** - Top Left, Top Right, Bottom Left, Bottom Right
- **Button Size** - Small, Medium, Large
- **Show Icon** - Display sun/moon icon in button
- **Show Text** - Display "LIGHT"/"DARK" text in button

### Button Behavior

- **Light Theme** - Shows moon icon (🌙) and "DARK" text
- **Dark Theme** - Shows sun icon (☀️) and "LIGHT" text
- **User Choice** - Automatically saved in browser localStorage
- **System Preference** - Option to follow OS dark/light mode

## Technical Details

### Requirements

- WBCE CMS 1.4.x or higher
- PHP 7.0 or higher
- Output Filter Dashboard module (for automatic registration)

### File Structure

```
dark_light/
├── info.php                    # Module metadata
├── install.php                 # Installation script with OPF registration
├── uninstall.php               # Uninstallation script with cleanup
├── tool.php                    # Admin interface
├── functions.php               # Core functionality functions
├── index.php                   # Security protection
├── assets/
│   ├── darklight.css           # Theme switching styles
│   ├── darklight.js            # Client-side logic
│   └── icons/
│       ├── sun.svg             # Light mode icon
│       └── moon.svg            # Dark mode icon
├── languages/
│   ├── EN.php                  # English language strings
│   └── DE.php                  # German language strings
└── templates/
    └── admin_form.htt          # Admin form template
```

### How It Works

1. **Output Filter Integration** - Uses WBCE's Output Filter system for global CSS/JS injection
2. **Database Storage** - Settings stored in `mod_dark_light_settings` table
3. **Client-side Logic** - JavaScript handles theme switching and localStorage
4. **CSS Custom Properties** - Uses CSS variables for seamless theme transitions
5. **No Template Changes** - Works with any WBCE template without modifications

## Browser Support

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+
- Mobile browsers (iOS Safari, Chrome Mobile)

## Customization

### CSS Variables

The module uses CSS custom properties that can be overridden:

```css
:root {
    --dl-bg-primary: #ffffff;
    --dl-bg-secondary: #f8f9fa;
    --dl-text-primary: #212529;
    --dl-text-secondary: #6c757d;
    --dl-border-color: #dee2e6;
    --dl-shadow: rgba(0, 0, 0, 0.1);
}

[data-theme="dark"] {
    --dl-bg-primary: #1a1a1a;
    --dl-bg-secondary: #2d2d2d;
    --dl-text-primary: #ffffff;
    --dl-text-secondary: #adb5bd;
    --dl-border-color: #495057;
    --dl-shadow: rgba(0, 0, 0, 0.3);
}
```

### JavaScript Events

Listen for theme change events:

```javascript
document.addEventListener('dl-theme-change', function(event) {
    console.log('Theme changed to:', event.detail.theme);
});
```

## Troubleshooting

### Button Not Appearing

1. Check if module is enabled in Admin Tools
2. Verify Output Filter Dashboard is installed and active
3. Check browser console for JavaScript errors
4. Ensure CSS/JS files are loading correctly

### Theme Not Switching

1. Check browser localStorage for `dl-theme-preference`
2. Verify CSS custom properties are supported
3. Check for CSS conflicts with your template
4. Test with browser developer tools

### Installation Issues

1. Ensure WBCE version compatibility (1.4.x+)
2. Check PHP version (7.0+)
3. Verify file permissions
4. Check WBCE error logs

## Development

### Building from Source

1. Clone the repository
2. Make your changes
3. Test thoroughly
4. Create ZIP package for installation

### Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test with multiple WBCE templates
5. Submit a pull request

## Changelog

### Version 1.0.0
- Initial release
- Global theme switching functionality
- Admin interface with full configuration
- Automatic output filter registration
- Multi-language support (EN/DE)
- Responsive design
- Accessibility features

## License

This module is licensed under the GNU General Public License v2.0 or later.

## Credits

**Author:** EdMin  
**Website:** [www.edmin.dev](https://www.edmin.dev)  
**WBCE CMS:** [wbce.org](https://wbce.org)

## Support

For support, bug reports, or feature requests, please visit:
- [GitHub Issues](https://github.com/edmin-dev/wbce-dark-light-switch/issues)
- [WBCE Community](https://forum.wbce.org)

---

**Note:** This module requires the Output Filter Dashboard module to be installed for automatic registration. If you don't have it installed, you can manually register the output filter through the Output Filter Dashboard interface.
