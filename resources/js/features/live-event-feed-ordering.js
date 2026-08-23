export function mountLiveEventFeedOrderingLab(root) {
    if (!root || root.dataset.featureExtension !== 'live-event-feed-ordering') return;
    root.dataset.domainLabReady = 'true';
}
