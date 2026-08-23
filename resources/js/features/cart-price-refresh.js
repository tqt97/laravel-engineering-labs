export function mountCartPriceRefreshLab(root) {
    if (!root || root.dataset.featureExtension !== 'cart-price-refresh') return;
    root.dataset.domainLabReady = 'true';
}
