import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

const THEME_STORAGE_KEY = 'fpg:theme';

const detectInitialTheme = () => {
    if (typeof window === 'undefined') {
        return 'light';
    }

    const stored = window.localStorage.getItem(THEME_STORAGE_KEY);
    if (stored === 'light' || stored === 'dark') {
        return stored;
    }

    // Default to light theme
    return 'light';
};

const applyTheme = (theme) => {
    document.documentElement.setAttribute('data-theme', theme);
    
    // Toggle icon visibility
    const lightIcons = document.querySelectorAll('.theme-icon-light');
    const darkIcons = document.querySelectorAll('.theme-icon-dark');
    
    lightIcons.forEach(el => el.classList.toggle('hidden', theme === 'dark'));
    darkIcons.forEach(el => el.classList.toggle('hidden', theme === 'light'));
};

const toggleTheme = () => {
    const nextTheme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    applyTheme(nextTheme);
    window.localStorage.setItem(THEME_STORAGE_KEY, nextTheme);
    document.dispatchEvent(new CustomEvent('theme:changed', { detail: { theme: nextTheme } }));
};

const bootThemeToggle = () => {
    document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
        toggle.addEventListener('click', toggleTheme);
    });
};

const bootNavigation = () => {
    const sidebar = document.querySelector('[data-portal-sidebar]');
    const overlay = document.querySelector('[data-nav-overlay]');

    if (!sidebar) {
        return;
    }

    const setNavState = (isOpen) => {
        // Update sidebar
        sidebar.dataset.open = isOpen ? 'true' : 'false';
        
        // Toggle translate class
        if (isOpen) {
            sidebar.classList.remove('-translate-x-full');
            sidebar.classList.add('translate-x-0');
        } else {
            sidebar.classList.add('-translate-x-full');
            sidebar.classList.remove('translate-x-0');
        }
        
        // Toggle overlay
        if (overlay) {
            if (isOpen) {
                overlay.classList.remove('hidden');
                overlay.classList.add('block');
            } else {
                overlay.classList.add('hidden');
                overlay.classList.remove('block');
            }
        }
    };

    // Toggle button clicks
    document.querySelectorAll('[data-nav-toggle]').forEach((button) => {
        button.addEventListener('click', (e) => {
            e.preventDefault();
            const currentOpen = sidebar.dataset.open === 'true';
            setNavState(!currentOpen);
        });
    });

    // Close on overlay click
    if (overlay) {
        overlay.addEventListener('click', () => setNavState(false));
    }
    
    // Close on escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && sidebar.dataset.open === 'true') {
            setNavState(false);
        }
    });
};

// Apply theme immediately to prevent flash
if (typeof window !== 'undefined') {
    // Apply theme before DOM ready
    const initialTheme = detectInitialTheme();
    document.documentElement.setAttribute('data-theme', initialTheme);

    document.addEventListener('DOMContentLoaded', () => {
        bootThemeToggle();
        bootNavigation();
        // Ensure theme is applied after DOM ready
        applyTheme(initialTheme);
    });
}
