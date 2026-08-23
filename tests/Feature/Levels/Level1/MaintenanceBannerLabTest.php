<?php

namespace Tests\Feature\Levels\Level1;

use App\Labs\Level1\MaintenanceBannerLab;
use Tests\TestCase;

final class MaintenanceBannerLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(MaintenanceBannerLab::class);
        $this->assertSame('maintenance-banner', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
