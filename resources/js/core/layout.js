const THEME_KEY = 'laravel-engineering-lab-theme';
const THEMES = ['system', 'light', 'dark'];

function currentTheme() {
    return document.documentElement.dataset.theme || 'system';
}

function applyTheme(theme) {
    const normalized = THEMES.includes(theme) ? theme : 'system';
    document.documentElement.dataset.theme = normalized;
    localStorage.setItem(THEME_KEY, normalized);
    const icon = document.querySelector('[data-theme-icon]');
    if (icon) icon.textContent = normalized === 'dark' ? '☾' : normalized === 'light' ? '☀' : '◐';
}

export function bootLayout() {
    const stored = localStorage.getItem(THEME_KEY);
    applyTheme(stored || currentTheme());

    document.querySelector('[data-theme-toggle]')?.addEventListener('click', () => {
        const index = THEMES.indexOf(currentTheme());
        applyTheme(THEMES[(index + 1) % THEMES.length]);
    });

    const toggle = document.querySelector('[data-mobile-nav-toggle]');
    const nav = document.querySelector('[data-primary-nav]');
    toggle?.addEventListener('click', () => {
        const open = nav?.classList.toggle('is-open') ?? false;
        toggle.setAttribute('aria-expanded', String(open));
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && nav?.classList.contains('is-open')) {
            nav.classList.remove('is-open');
            toggle?.setAttribute('aria-expanded', 'false');
            toggle?.focus();
        }
    });
}
