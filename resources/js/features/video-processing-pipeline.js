export function mountVideoProcessingPipelineLab(root) {
    if (!root || root.dataset.featureExtension !== 'video-processing-pipeline') return;
    root.dataset.domainLabReady = 'true';
}
