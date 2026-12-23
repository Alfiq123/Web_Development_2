const THEME_STORAGE_KEY = 'setupspace-theme';

function getCurrentTheme() {
    return document.documentElement.classList.contains('dark') ? 'dark' : 'light';
}

function getStoredTheme() {
    try {
        return localStorage.getItem(THEME_STORAGE_KEY);
    } catch {
        return null;
    }
}

function setStoredTheme(theme) {
    try {
        localStorage.setItem(THEME_STORAGE_KEY, theme);
    } catch {
        // Abaikan jika browser memblokir storage (mis. mode privat ketat)
    }
}

function syncThemeToggleButtons() {
    const isDark = getCurrentTheme() === 'dark';
    const label = isDark ? 'Beralih ke Light Mode' : 'Beralih ke Dark Mode';

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.setAttribute('aria-pressed', String(isDark));
        button.setAttribute('aria-label', label);
        button.setAttribute('title', label);
    });
}

function applyTheme(theme, { persist = false } = {}) {
    const isDark = theme === 'dark';
    document.documentElement.classList.toggle('dark', isDark);

    if (persist) {
        setStoredTheme(isDark ? 'dark' : 'light');
    }

    syncThemeToggleButtons();
    window.dispatchEvent(
        new CustomEvent('theme-changed', {
            detail: { theme: isDark ? 'dark' : 'light' },
        }),
    );
}

document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-theme-toggle]');
    if (!toggle) {
        return;
    }

    applyTheme(getCurrentTheme() === 'dark' ? 'light' : 'dark', { persist: true });
});

// Sinkronisasi tema jika user membuka beberapa tab
window.addEventListener('storage', (event) => {
    if (event.key !== THEME_STORAGE_KEY || (event.newValue !== 'light' && event.newValue !== 'dark')) {
        return;
    }

    applyTheme(event.newValue, { persist: false });
});

// Ikuti perubahan tema sistem jika user belum memilih secara manual
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (event) => {
    if (!getStoredTheme()) {
        applyTheme(event.matches ? 'dark' : 'light', { persist: false });
    }
});

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', syncThemeToggleButtons);
} else {
    syncThemeToggleButtons();
}