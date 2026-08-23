<?php

namespace Tests\Feature\Domains\Logistics;

use App\Labs\Domains\Logistics\RouteStopSequencingLab;
use Tests\TestCase;

final class RouteStopSequencingLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(RouteStopSequencingLab::class);
        $this->assertSame('route-stop-sequencing', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
