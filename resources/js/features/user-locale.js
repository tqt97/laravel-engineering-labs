export function boot() {
    const root = document.querySelector('[data-feature-extension="user-locale"]');
    if (root) root.dataset.ready = 'true';
}
