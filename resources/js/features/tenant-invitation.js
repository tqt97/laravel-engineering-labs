export function mountTenantInvitationLab(root) {
    if (!root || root.dataset.featureExtension !== 'tenant-invitation') return;
    root.dataset.domainLabReady = 'true';
}
