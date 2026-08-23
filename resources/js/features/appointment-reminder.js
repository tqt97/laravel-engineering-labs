export function mountAppointmentReminderLab(root) {
    if (!root || root.dataset.featureExtension !== 'appointment-reminder') return;
    root.dataset.domainLabReady = 'true';
}
