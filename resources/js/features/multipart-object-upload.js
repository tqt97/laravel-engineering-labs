export function boot() {
    const root = document.querySelector('[data-feature-extension="multipart-object-upload"]');
    if (root) root.dataset.ready = 'true';
}
