<?php

namespace Tests\Feature\Levels\Level1;

use App\Labs\Level1\HoSoPlusAvatarLab;
use Tests\TestCase;

final class HoSoPlusAvatarLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(HoSoPlusAvatarLab::class);
        $this->assertSame('ho-so-plus-avatar', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
