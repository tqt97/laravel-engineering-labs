<?php

namespace Tests\Feature\Levels\Level1;

use App\Labs\Level1\UserLocaleLab;
use Tests\TestCase;

final class UserLocaleLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(UserLocaleLab::class);
        $this->assertSame('user-locale', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
