<?php

namespace Tests\Feature\Levels\Level2;

use App\Labs\Level2\ApiTokenScopesLab;
use Tests\TestCase;

final class ApiTokenScopesLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(ApiTokenScopesLab::class);
        $this->assertSame('api-token-scopes', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
