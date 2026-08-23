import { postJson } from '../core/http.js';
import { renderEvidence, renderMetrics } from '../core/evidence.js';

export function bootIntermediateLab() {
    const workbench = document.querySelector('[data-intermediate-lab]');
    if (!workbench) return;

    const key = workbench.dataset.intermediateLab;
    const form = workbench.querySelector('[data-lab-form]');
    const metrics = workbench.querySelector('[data-lab-metrics]');
    const evidence = workbench.querySelector('[data-lab-evidence]');
    const controls = () => form?.querySelectorAll('button,input,select') ?? [];
    const setBusy = busy => controls().forEach(element => { element.disabled = busy; });

    form?.addEventListener('submit', async event => {
        event.preventDefault();
        setBusy(true);
        try {
            const body = Object.fromEntries(new FormData(form).entries());
            const result = await postJson(`/labs/intermediate/${key}/run`, body);
            renderMetrics(metrics, result.metrics || { outcome: result.outcome });
            renderEvidence(evidence, result.evidence || []);
            document.dispatchEvent(new CustomEvent('lab:result', { detail: { key, result } }));
        } catch (error) {
            renderEvidence(evidence, [{ step: 'request', status: 'failure', message: error.message, context: {} }]);
        } finally {
            setBusy(false);
        }
    });

    workbench.querySelector('[data-lab-reset]')?.addEventListener('click', async () => {
        setBusy(true);
        try {
            const result = await postJson(`/labs/intermediate/${key}/reset`);
            renderMetrics(metrics, result.metrics || { state: result.outcome || 'reset' });
            renderEvidence(evidence, result.evidence || []);
            document.dispatchEvent(new CustomEvent('lab:reset', { detail: { key, result } }));
        } finally {
            setBusy(false);
        }
    });
}
