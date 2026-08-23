<?php

namespace Tests\Unit\Labs\ValidationPipeline;

use App\Labs\ValidationPipeline\ValidationPipelineDesign;
use PHPUnit\Framework\TestCase;

final class ValidationPipelineDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new ValidationPipelineDesign();
        $result = $design->execute(['value' => 1000, 'query' => 'laravel']);
        $this->assertSame('validator-baseline', $result['phase']);
        $this->assertNotSame('', $design->invariant());
    }
}
