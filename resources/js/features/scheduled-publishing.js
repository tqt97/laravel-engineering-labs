export function mountScheduledPublishingLab(root) {
    if (!root || root.dataset.featureExtension !== 'scheduled-publishing') return;
    root.dataset.domainLabReady = 'true';
}
