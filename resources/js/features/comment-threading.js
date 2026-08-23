export function mountCommentThreadingLab(root) {
    if (!root || root.dataset.featureExtension !== 'comment-threading') return;
    root.dataset.domainLabReady = 'true';
}
