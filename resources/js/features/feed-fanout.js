export function mountFeedFanoutLab(root) {
    if (!root || root.dataset.featureExtension !== 'feed-fanout') return;
    root.dataset.domainLabReady = 'true';
}
