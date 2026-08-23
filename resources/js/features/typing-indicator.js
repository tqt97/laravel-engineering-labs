export function mountTypingIndicatorLab(root) {
    if (!root || root.dataset.featureExtension !== 'typing-indicator') return;
    root.dataset.domainLabReady = 'true';
}
