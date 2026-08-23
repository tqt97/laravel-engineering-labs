<?php

namespace Tests\Feature\Domains\Saas;

use App\Labs\Domains\Saas\TenantInvitationLab;
use Tests\TestCase;

final class TenantInvitationLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(TenantInvitationLab::class);
        $this->assertSame('tenant-invitation', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
