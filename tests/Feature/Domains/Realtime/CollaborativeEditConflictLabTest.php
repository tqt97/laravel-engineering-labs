<?php

namespace Tests\Feature\Domains\Realtime;

use App\Labs\Domains\Realtime\CollaborativeEditConflictLab;
use Tests\TestCase;

final class CollaborativeEditConflictLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(CollaborativeEditConflictLab::class);
        $this->assertSame('collaborative-edit-conflict', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
