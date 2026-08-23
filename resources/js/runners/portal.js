export function bootPortalSearch() {
    document.querySelector('[data-lab-search]')?.addEventListener('input', event => {
        const query = event.target.value.toLowerCase().trim();
        document.querySelectorAll('[data-lab-card]').forEach(card => {
            card.hidden = query !== '' && !card.dataset.search.includes(query);
        });
        document.querySelectorAll('[data-lab-group]').forEach(group => {
            group.hidden = !group.querySelector('[data-lab-card]:not([hidden])');
        });
    });

    document.querySelector('[data-sidebar-search]')?.addEventListener('input', event => {
        const query = event.target.value.toLowerCase().trim();
        document.querySelectorAll('[data-sidebar-item]').forEach(item => {
            item.hidden = query !== '' && !item.textContent.toLowerCase().includes(query);
        });
    });
}
