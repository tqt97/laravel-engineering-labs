export function mountBankStatementReconciliationLab(root) {
    if (!root || root.dataset.featureExtension !== 'bank-statement-reconciliation') return;
    root.dataset.domainLabReady = 'true';
}
