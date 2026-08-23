<?php

namespace Tests\Feature\Levels\Level2;

use App\Labs\Level2\SplitShipmentLab;
use Tests\TestCase;

final class SplitShipmentLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(SplitShipmentLab::class);
        $this->assertSame('split-shipment', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
