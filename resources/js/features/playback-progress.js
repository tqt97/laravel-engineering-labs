export function mountPlaybackProgressLab(root) {
    if (!root || root.dataset.featureExtension !== 'playback-progress') return;
    root.dataset.domainLabReady = 'true';
}
