<?php

namespace Tests\Feature\Domains\Sportsbook;

use App\Labs\Domains\Sportsbook\OddsSnapshotLab;
use Tests\TestCase;

final class OddsSnapshotLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(OddsSnapshotLab::class);
        $this->assertSame('odds-snapshot', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
