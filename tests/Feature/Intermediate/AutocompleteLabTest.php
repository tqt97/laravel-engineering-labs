<?php

namespace Tests\Feature\Intermediate;

use App\Labs\Intermediate\AutocompleteLab;
use Tests\TestCase;

final class AutocompleteLabTest extends TestCase
{
    public function test_lab_returns_structured_evidence(): void
    {
        $result = $this->app->make(AutocompleteLab::class)->run([]);
        $this->assertNotSame('baseline', $result['outcome']);
        $this->assertArrayHasKey('metrics', $result);
        $this->assertArrayHasKey('evidence', $result);
    }
}
