export function mountMedicalRecordAccessAuditLab(root) {
    if (!root || root.dataset.featureExtension !== 'medical-record-access-audit') return;
    root.dataset.domainLabReady = 'true';
}
