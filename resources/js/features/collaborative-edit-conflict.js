export function mountCollaborativeEditConflictLab(root) {
    if (!root || root.dataset.featureExtension !== 'collaborative-edit-conflict') return;
    root.dataset.domainLabReady = 'true';
}
