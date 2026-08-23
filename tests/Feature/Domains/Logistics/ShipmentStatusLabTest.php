<?php

namespace Tests\Feature\Domains\Logistics;

use App\Labs\Domains\Logistics\ShipmentStatusLab;
use Tests\TestCase;

final class ShipmentStatusLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(ShipmentStatusLab::class);
        $this->assertSame('shipment-status', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
