export const escapeHtml = value => String(value).replace(/[&<>'"]/g, character => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;',
}[character]));

export function renderEvidence(element, rows = []) {
    if (!element) return;
    element.innerHTML = rows.map(row => `
        <div class="evidence-row ${escapeHtml(row.status || 'info')}">
            <strong>${escapeHtml(row.step || 'step')}</strong>
            <span>${escapeHtml(row.status || 'info')}</span>
            <span>${escapeHtml(row.message || '')}<br><small>${escapeHtml(JSON.stringify(row.context || {}))}</small></span>
        </div>
    `).join('');
}

export function renderMetrics(element, items = {}) {
    if (!element) return;
    element.innerHTML = Object.entries(items).map(([label, value]) => `
        <div class="metric"><span>${escapeHtml(label)}</span><strong>${escapeHtml(value)}</strong></div>
    `).join('');
}
