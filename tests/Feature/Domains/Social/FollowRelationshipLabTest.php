<?php

namespace Tests\Feature\Domains\Social;

use App\Labs\Domains\Social\FollowRelationshipLab;
use Tests\TestCase;

final class FollowRelationshipLabTest extends TestCase
{
    public function test_safe_mode_exposes_invariant_evidence(): void
    {
        $lab = app(FollowRelationshipLab::class);
        $this->assertSame('follow-relationship', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
