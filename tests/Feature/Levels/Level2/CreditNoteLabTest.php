<?php

namespace Tests\Feature\Levels\Level2;

use App\Labs\Level2\CreditNoteLab;
use Tests\TestCase;

final class CreditNoteLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(CreditNoteLab::class);
        $this->assertSame('credit-note', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
