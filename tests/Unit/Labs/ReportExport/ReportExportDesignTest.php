<?php

namespace Tests\Unit\Labs\ReportExport;

use App\Labs\ReportExport\ReportExportDesign;
use PHPUnit\Framework\TestCase;

final class ReportExportDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new ReportExportDesign();
        $result = $design->execute(['value' => 1000, 'query' => 'laravel']);
        $this->assertSame('exporter-factory', $result['phase']);
        $this->assertNotSame('', $design->invariant());
    }
}
