const THEME_KEY = 'theme';

function applyTheme(isDark) {
    const root = document.documentElement;
    if (isDark) {
        root.classList.add('dark');
    } else {
        root.classList.remove('dark');
    }
    try {
        localStorage.setItem(THEME_KEY, isDark ? 'dark' : 'light');
    } catch (_) {}
}

function bindToggle() {
    const btn = document.getElementById('theme-toggle');
    if (!btn) {
        return;
    }
    btn.addEventListener('click', () => {
        const nextDark = !document.documentElement.classList.contains('dark');
        applyTheme(nextDark);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    bindToggle();
});
