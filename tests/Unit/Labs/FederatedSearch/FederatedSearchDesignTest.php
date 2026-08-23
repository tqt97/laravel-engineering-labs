<?php

namespace Tests\Unit\Labs\FederatedSearch;

use App\Labs\FederatedSearch\FederatedSearchDesign;
use PHPUnit\Framework\TestCase;

final class FederatedSearchDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new FederatedSearchDesign();
        $result = $design->execute(['value' => 1000, 'query' => 'laravel']);
        $this->assertSame('composite-search', $result['phase']);
        $this->assertNotSame('', $design->invariant());
    }
}
