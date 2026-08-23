export function mountCourseEnrollmentLab(root) {
    if (!root || root.dataset.featureExtension !== 'course-enrollment') return;
    root.dataset.domainLabReady = 'true';
}
