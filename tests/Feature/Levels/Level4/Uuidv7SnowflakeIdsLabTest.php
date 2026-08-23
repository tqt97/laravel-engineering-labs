<?php

namespace Tests\Feature\Levels\Level4;

use App\Labs\Level4\Uuidv7SnowflakeIdsLab;
use Tests\TestCase;

final class Uuidv7SnowflakeIdsLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(Uuidv7SnowflakeIdsLab::class);
        $this->assertSame('uuidv7-snowflake-ids', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
