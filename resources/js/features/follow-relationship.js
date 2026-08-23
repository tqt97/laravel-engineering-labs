export function mountFollowRelationshipLab(root) {
    if (!root || root.dataset.featureExtension !== 'follow-relationship') return;
    root.dataset.domainLabReady = 'true';
}
