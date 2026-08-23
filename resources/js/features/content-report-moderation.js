export function mountContentReportModerationLab(root) {
    if (!root || root.dataset.featureExtension !== 'content-report-moderation') return;
    root.dataset.domainLabReady = 'true';
}
