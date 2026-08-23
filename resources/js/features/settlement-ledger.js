export function mountSettlementLedgerLab(root) {
    if (!root || root.dataset.featureExtension !== 'settlement-ledger') return;
    root.dataset.domainLabReady = 'true';
}
