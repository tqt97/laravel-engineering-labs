export function boot() {
    const root = document.querySelector('[data-feature-extension="uuidv7-snowflake-ids"]');
    if (root) root.dataset.ready = 'true';
}
