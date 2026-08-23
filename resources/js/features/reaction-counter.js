export function mountReactionCounterLab(root) {
    if (!root || root.dataset.featureExtension !== 'reaction-counter') return;
    root.dataset.domainLabReady = 'true';
}
