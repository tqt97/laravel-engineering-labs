export function mountProductVariantStockLab(root) {
    if (!root || root.dataset.featureExtension !== 'product-variant-stock') return;
    root.dataset.domainLabReady = 'true';
}
