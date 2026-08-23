import { postJson } from '../core/http.js';
import { renderEvidence, renderMetrics } from '../core/evidence.js';

const evidence = (key, rows) => renderEvidence(document.querySelector(`[data-evidence="${key}"]`), rows);
const metrics = (key, items) => renderMetrics(document.querySelector(`[data-metrics="${key}"]`), items);

export function bootFailureLabs() {
    document.querySelectorAll('.tab').forEach((tab, index) => {
        if (index === 0) tab.classList.add('active');
        tab.addEventListener('click', () => {
            document.querySelectorAll('.tab').forEach(item => item.classList.toggle('active', item === tab));
            document.querySelectorAll('.lab-panel[data-panel]').forEach(panel => { panel.hidden = panel.dataset.panel !== tab.dataset.target; });
        });
    });

    const runConcurrent = async mode => {
        await postJson('/labs/failure/concurrency/reset');
        const started = performance.now();
        const results = await Promise.all(Array.from({ length: 8 }, () => postJson('/labs/failure/concurrency/run', { mode, delay_ms: 180 })));
        const reserved = results.filter(result => result.outcome === 'reserved').length;
        const final = results.at(-1)?.after || {};
        metrics('concurrency', { mode, reserved, 'final stock': final.available ?? '?', duration: `${Math.round(performance.now() - started)}ms` });
        evidence('concurrency', results.flatMap((result, index) => (result.evidence || []).map(row => ({ ...row, step: `req-${index + 1}/${row.step}` }))));
    };

    document.querySelector('[data-action="concurrency-reset"]')?.addEventListener('click', async () => {
        const result = await postJson('/labs/failure/concurrency/reset');
        metrics('concurrency', { stock: result.available, version: result.version }); evidence('concurrency', []);
    });
    document.querySelector('[data-action="concurrency-naive"]')?.addEventListener('click', () => runConcurrent('naive'));
    document.querySelector('[data-action="concurrency-atomic"]')?.addEventListener('click', () => runConcurrent('atomic'));
    document.querySelector('[data-action="retry-run"]')?.addEventListener('click', async () => {
        const scenario = document.querySelector('[data-input="retry-scenario"]').value;
        const result = await postJson('/labs/failure/retry/run', { scenario });
        metrics('retry', { outcome: result.outcome, attempts: result.attempts }); evidence('retry', result.evidence);
    });
    document.querySelector('[data-action="idempotency-reset"]')?.addEventListener('click', async () => {
        await postJson('/labs/failure/idempotency/reset'); metrics('idempotency', { state: 'reset' }); evidence('idempotency', []);
    });
    document.querySelector('[data-action="idempotency-run"]')?.addEventListener('click', async () => {
        const key = document.querySelector('[data-input="idempotency-key"]').value;
        const results = await Promise.all(Array.from({ length: 8 }, () => postJson('/labs/failure/idempotency/run', { key })));
        metrics('idempotency', { executed: results.filter(r => r.outcome === 'executed').length, replayed: results.filter(r => r.outcome === 'replayed').length, 'side effects': Math.max(...results.map(r => r.side_effect_count)), 'response ids': new Set(results.map(r => r.response_id)).size });
        evidence('idempotency', results.flatMap((result, index) => (result.evidence || []).map(row => ({ ...row, step: `req-${index + 1}/${row.step}` }))));
    });
    const runCircuit = async () => {
        const result = await postJson('/labs/failure/circuit/run', { scenario: 'server_error_then_success' });
        metrics('external-api', { outcome: result.outcome, state: result.state }); evidence('external-api', result.evidence);
    };
    document.querySelector('[data-action="circuit-run"]')?.addEventListener('click', async () => { for (let index = 0; index < 3; index += 1) await runCircuit(); });
    document.querySelector('[data-action="circuit-probe"]')?.addEventListener('click', runCircuit);
    document.querySelector('[data-action="circuit-reset"]')?.addEventListener('click', async () => {
        const result = await postJson('/labs/failure/circuit/reset'); metrics('external-api', { outcome: result.outcome, state: result.state }); evidence('external-api', []);
    });
}
