export function mountExpenseApprovalLab(root) {
    if (!root || root.dataset.featureExtension !== 'expense-approval') return;
    root.dataset.domainLabReady = 'true';
}
