export function mountSellerProductApprovalLab(root) {
    if (!root || root.dataset.featureExtension !== 'seller-product-approval') return;
    root.dataset.domainLabReady = 'true';
}
