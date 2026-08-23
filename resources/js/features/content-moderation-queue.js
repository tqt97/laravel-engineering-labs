export function mountContentModerationQueueLab(root) {
    if (!root || root.dataset.featureExtension !== 'content-moderation-queue') return;
    root.dataset.domainLabReady = 'true';
}
