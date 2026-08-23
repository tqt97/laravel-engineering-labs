export function mountGradePublicationLab(root) {
    if (!root || root.dataset.featureExtension !== 'grade-publication') return;
    root.dataset.domainLabReady = 'true';
}
