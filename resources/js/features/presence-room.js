export function mountPresenceRoomLab(root) {
    if (!root || root.dataset.featureExtension !== 'presence-room') return;
    root.dataset.domainLabReady = 'true';
}
