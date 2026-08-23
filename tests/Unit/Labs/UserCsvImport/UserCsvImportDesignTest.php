<?php

namespace Tests\Unit\Labs\UserCsvImport;

use App\Labs\UserCsvImport\UserCsvImportDesign;
use PHPUnit\Framework\TestCase;

final class UserCsvImportDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new UserCsvImportDesign();
        $decision = $design->execute(['value' => 1000, 'actor_id' => 42]);
        $this->assertTrue($decision->allowed);
        $this->assertSame('row-pipeline', $decision->reason);
        $this->assertNotSame('', $design->invariant());
    }
}
