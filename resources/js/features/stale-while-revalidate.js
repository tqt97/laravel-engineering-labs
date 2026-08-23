export function boot() {
    const root = document.querySelector('[data-feature-extension="stale-while-revalidate"]');
    if (root) root.dataset.ready = 'true';
}
