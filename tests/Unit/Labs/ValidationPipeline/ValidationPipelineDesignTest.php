<?php

namespace Tests\Unit\Labs\ValidationPipeline;

use App\Labs\ValidationPipeline\ValidationPipelineDesign;
use PHPUnit\Framework\TestCase;

final class ValidationPipelineDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new ValidationPipelineDesign();
        $decision = $design->execute(['value' => 1000, 'actor_id' => 42]);
        $this->assertTrue($decision->allowed);
        $this->assertSame('error-aggregation', $decision->reason);
        $this->assertNotSame('', $design->invariant());
    }
}
