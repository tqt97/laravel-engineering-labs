export function mountLiveStreamSessionLab(root) {
    if (!root || root.dataset.featureExtension !== 'live-stream-session') return;
    root.dataset.domainLabReady = 'true';
}
