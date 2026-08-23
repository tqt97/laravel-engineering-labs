export function boot() {
    const root = document.querySelector('[data-feature-extension="anti-corruption-layer"]');
    if (root) root.dataset.ready = 'true';
}
