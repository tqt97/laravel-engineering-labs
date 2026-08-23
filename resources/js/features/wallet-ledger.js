export function mountWalletLedgerLab(root) {
    if (!root || root.dataset.featureExtension !== 'wallet-ledger') return;
    root.dataset.domainLabReady = 'true';
}
