<?php

namespace App\Labs\DomainDepth;

final class SaasJourneyLab extends AbstractDomainJourneyLab
{
    protected string $key = 'domain-depth-saas';
    protected string $title = 'SaaS Journey';
    protected string $summary = 'Tenant, entitlement, plan và usage phải cùng billing identity.';
    protected string $invariant = 'Tenant isolation; seat atomic; usage dedupe; proration deterministic.';
    protected array $stages = [
        'Subscription Seat Limit',
        'Tenant Invitation',
        'Plan Change Proration',
        'Usage Metering'
    ];
}
