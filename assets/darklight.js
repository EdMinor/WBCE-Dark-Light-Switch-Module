/**
 * Dark/Light Switch Module - JavaScript
 * 
 * @category        modules
 * @package         dark_light
 * @author          WBCE Developer
 * @license         http://www.gnu.org/licenses/gpl.html
 * @platform        WBCE CMS 1.4.x and higher
 * @version         1.0.0
 */

(function() {
    'use strict';
    
    // Module configuration
    const CONFIG = {
        storageKey: 'dl-theme-preference',
        defaultTheme: 'light',
        buttonClass: 'dl-theme-switcher',
        iconClass: 'dl-icon',
        textClass: 'dl-text',
        themeAttribute: 'data-theme',
        animationDuration: 300
    };
    
    // Theme switcher class
    class ThemeSwitcher {
        constructor() {
            this.currentTheme = this.getStoredTheme();
            this.button = null;
            this.isInitialized = false;
            
            // Initialize when DOM is ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', () => this.init());
            } else {
                this.init();
            }
        }
        
        /**
         * Initialize the theme switcher
         */
        init() {
            if (this.isInitialized) return;
            
            // Apply theme immediately to prevent flash
            this.applyTheme(this.currentTheme);
            
            // Create and inject button
            this.createButton();
            
            // Set up event listeners
            this.setupEventListeners();
            
            this.isInitialized = true;
        }
        
        /**
         * Get stored theme preference
         */
        getStoredTheme() {
            try {
                const stored = localStorage.getItem(CONFIG.storageKey);
                return stored || CONFIG.defaultTheme;
            } catch (e) {
                console.warn('Dark/Light Switch: Could not access localStorage', e);
                return CONFIG.defaultTheme;
            }
        }
        
        /**
         * Store theme preference
         */
        storeTheme(theme) {
            try {
                localStorage.setItem(CONFIG.storageKey, theme);
            } catch (e) {
                console.warn('Dark/Light Switch: Could not save to localStorage', e);
            }
        }
        
        /**
         * Apply theme to document
         */
        applyTheme(theme) {
            document.documentElement.setAttribute(CONFIG.themeAttribute, theme);
            this.currentTheme = theme;
        }
        
        /**
         * Toggle between light and dark themes
         */
        toggleTheme() {
            const newTheme = this.currentTheme === 'light' ? 'dark' : 'light';
            this.setTheme(newTheme);
        }
        
        /**
         * Set specific theme
         */
        setTheme(theme) {
            if (theme === this.currentTheme) return;
            
            this.applyTheme(theme);
            this.storeTheme(theme);
            this.updateButton();
            
            // Dispatch custom event
            this.dispatchThemeChangeEvent(theme);
        }
        
        /**
         * Create theme switcher button
         */
        createButton() {
            // Check if button already exists
            if (document.querySelector('.' + CONFIG.buttonClass)) return;
            
            const button = document.createElement('button');
            button.className = CONFIG.buttonClass;
            button.setAttribute('aria-label', this.getAriaLabel());
            button.setAttribute('title', this.getAriaLabel());
            button.setAttribute('type', 'button');
            
            // Add icon
            const icon = document.createElement('span');
            icon.className = CONFIG.iconClass;
            icon.innerHTML = this.getIcon();
            button.appendChild(icon);
            
            // Add text if enabled
            if (this.shouldShowText()) {
                const text = document.createElement('span');
                text.className = CONFIG.textClass;
                text.textContent = this.getText();
                button.appendChild(text);
            }
            
            // Add position and size classes
            this.addButtonClasses(button);
            
            // Append to body
            document.body.appendChild(button);
            this.button = button;
        }
        
        /**
         * Update button appearance
         */
        updateButton() {
            if (!this.button) return;
            
            const icon = this.button.querySelector('.' + CONFIG.iconClass);
            const text = this.button.querySelector('.' + CONFIG.textClass);
            
            if (icon) {
                icon.innerHTML = this.getIcon();
            }
            
            if (text) {
                text.textContent = this.getText();
            }
            
            this.button.setAttribute('aria-label', this.getAriaLabel());
            this.button.setAttribute('title', this.getAriaLabel());
        }
        
        /**
         * Get appropriate icon for current theme
         */
        getIcon() {
            return this.currentTheme === 'light' ? '🌙' : '☀️';
        }
        
        /**
         * Get appropriate text for current theme
         */
        getText() {
            return this.currentTheme === 'light' ? 'DARK' : 'LIGHT';
        }
        
        /**
         * Get aria label for accessibility
         */
        getAriaLabel() {
            return this.currentTheme === 'light' ? 'Switch to dark theme' : 'Switch to light theme';
        }
        
        /**
         * Check if text should be shown
         */
        shouldShowText() {
            return window.dlModuleSettings && window.dlModuleSettings.showText;
        }
        
        /**
         * Add position and size classes to button
         */
        addButtonClasses(button) {
            if (window.dlModuleSettings) {
                button.classList.add('position-' + window.dlModuleSettings.buttonPosition);
                button.classList.add('size-' + window.dlModuleSettings.buttonSize);
            } else {
                // Fallback to defaults
                button.classList.add('position-top-right');
                button.classList.add('size-medium');
            }
        }
        
        /**
         * Set up event listeners
         */
        setupEventListeners() {
            if (this.button) {
                this.button.addEventListener('click', () => this.toggleTheme());
                this.button.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        this.toggleTheme();
                    }
                });
            }
            
            // Listen for system theme changes
            if (window.matchMedia) {
                const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
                mediaQuery.addListener((e) => {
                    if (this.currentTheme === 'system') {
                        this.setTheme(e.matches ? 'dark' : 'light');
                    }
                });
            }
        }
        
        /**
         * Dispatch theme change event
         */
        dispatchThemeChangeEvent(theme) {
            const event = new CustomEvent('dl-theme-change', {
                detail: { theme: theme }
            });
            document.dispatchEvent(event);
        }
        
        /**
         * Get current theme
         */
        getCurrentTheme() {
            return this.currentTheme;
        }
        
        /**
         * Check if module is enabled
         */
        isEnabled() {
            return this.button !== null;
        }
    }
    
    // Initialize theme switcher
    const themeSwitcher = new ThemeSwitcher();
    
    // Expose to global scope for debugging
    if (typeof window !== 'undefined') {
        window.dlThemeSwitcher = themeSwitcher;
    }
    
})();
