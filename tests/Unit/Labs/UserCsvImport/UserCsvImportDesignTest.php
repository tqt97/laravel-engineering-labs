<?php

namespace Tests\Unit\Labs\UserCsvImport;

use App\Labs\UserCsvImport\UserCsvImportDesign;
use PHPUnit\Framework\TestCase;

final class UserCsvImportDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new UserCsvImportDesign();
        $result = $design->execute(['value' => 1000, 'query' => 'laravel']);
        $this->assertSame('template-method', $result['phase']);
        $this->assertNotSame('', $design->invariant());
    }
}
