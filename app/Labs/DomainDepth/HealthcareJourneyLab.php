<?php

namespace App\Labs\DomainDepth;

final class HealthcareJourneyLab extends AbstractDomainJourneyLab
{
    protected string $key = 'domain-depth-healthcare';
    protected string $title = 'Healthcare Journey';
    protected string $summary = 'Consent, booking, reminder và access audit có privacy/invariant khác nhau.';
    protected string $invariant = 'Consent đúng version; slot không overlap; access auditable.';
    protected array $stages = [
        'Appointment Reminder',
        'Doctor Slot Booking',
        'Patient Consent Version',
        'Medical Record Access Audit'
    ];
}
