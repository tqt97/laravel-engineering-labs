export function mountPlanChangeProrationLab(root) {
    if (!root || root.dataset.featureExtension !== 'plan-change-proration') return;
    root.dataset.domainLabReady = 'true';
}
