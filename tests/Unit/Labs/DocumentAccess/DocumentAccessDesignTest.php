<?php

namespace Tests\Unit\Labs\DocumentAccess;

use App\Labs\DocumentAccess\DocumentAccessDesign;
use PHPUnit\Framework\TestCase;

final class DocumentAccessDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new DocumentAccessDesign();
        $result = $design->execute(['value' => 1000, 'query' => 'laravel']);
        $this->assertSame('access-specifications', $result['phase']);
        $this->assertNotSame('', $design->invariant());
    }
}
