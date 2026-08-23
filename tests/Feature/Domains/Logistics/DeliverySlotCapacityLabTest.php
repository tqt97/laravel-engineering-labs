<?php

namespace Tests\Feature\Domains\Logistics;

use App\Labs\Domains\Logistics\DeliverySlotCapacityLab;
use Tests\TestCase;

final class DeliverySlotCapacityLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(DeliverySlotCapacityLab::class);
        $this->assertSame('delivery-slot-capacity', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
