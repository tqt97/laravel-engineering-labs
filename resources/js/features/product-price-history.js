export function mountProductPriceHistoryLab(root) {
    if (!root || root.dataset.featureExtension !== 'product-price-history') return;
    root.dataset.domainLabReady = 'true';
}
