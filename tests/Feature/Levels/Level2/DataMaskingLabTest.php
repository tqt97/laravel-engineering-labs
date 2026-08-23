<?php

namespace Tests\Feature\Levels\Level2;

use App\Labs\Level2\DataMaskingLab;
use Tests\TestCase;

final class DataMaskingLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(DataMaskingLab::class);
        $this->assertSame('data-masking', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
