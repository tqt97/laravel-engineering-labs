<?php

namespace Tests\Feature\Domains\Media;

use App\Labs\Domains\Media\MediaEntitlementLab;
use Tests\TestCase;

final class MediaEntitlementLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(MediaEntitlementLab::class);
        $this->assertSame('media-entitlement', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
