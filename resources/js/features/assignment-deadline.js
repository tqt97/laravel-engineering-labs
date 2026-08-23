export function mountAssignmentDeadlineLab(root) {
    if (!root || root.dataset.featureExtension !== 'assignment-deadline') return;
    root.dataset.domainLabReady = 'true';
}
