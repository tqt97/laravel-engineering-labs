export function mountQuizAttemptLab(root) {
    if (!root || root.dataset.featureExtension !== 'quiz-attempt') return;
    root.dataset.domainLabReady = 'true';
}
