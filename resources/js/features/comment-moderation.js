export function boot() {
    const root = document.querySelector('[data-feature-extension="comment-moderation"]');
    if (root) root.dataset.ready = 'true';
}
