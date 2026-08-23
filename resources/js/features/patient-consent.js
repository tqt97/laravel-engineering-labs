export function mountPatientConsentLab(root) {
    if (!root || root.dataset.featureExtension !== 'patient-consent') return;
    root.dataset.domainLabReady = 'true';
}
