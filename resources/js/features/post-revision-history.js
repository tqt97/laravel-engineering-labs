export function mountPostRevisionHistoryLab(root) {
    if (!root || root.dataset.featureExtension !== 'post-revision-history') return;
    root.dataset.domainLabReady = 'true';
}
