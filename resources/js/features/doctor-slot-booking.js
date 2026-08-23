export function mountDoctorSlotBookingLab(root) {
    if (!root || root.dataset.featureExtension !== 'doctor-slot-booking') return;
    root.dataset.domainLabReady = 'true';
}
