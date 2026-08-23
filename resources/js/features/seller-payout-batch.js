export function mountSellerPayoutBatchLab(root) {
    if (!root || root.dataset.featureExtension !== 'seller-payout-batch') return;
    root.dataset.domainLabReady = 'true';
}
