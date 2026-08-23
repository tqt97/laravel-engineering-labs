<?php

namespace Tests\Unit\Labs\LargeExport;

use App\Labs\LargeExport\LargeExportDesign;
use PHPUnit\Framework\TestCase;

final class LargeExportDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new LargeExportDesign();
        $result = $design->execute(['value' => 1000, 'query' => 'laravel']);
        $this->assertSame('generator-stream', $result['phase']);
        $this->assertNotSame('', $design->invariant());
    }
}
