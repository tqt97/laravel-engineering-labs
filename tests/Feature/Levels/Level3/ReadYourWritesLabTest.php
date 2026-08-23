<?php

namespace Tests\Feature\Levels\Level3;

use App\Labs\Level3\ReadYourWritesLab;
use Tests\TestCase;

final class ReadYourWritesLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(ReadYourWritesLab::class);
        $this->assertSame('read-your-writes', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
