<?php

namespace Tests\Feature\Intermediate;

use App\Labs\Intermediate\BulkDeleteUndoLab;
use Tests\TestCase;

final class BulkDeleteUndoLabTest extends TestCase
{
    public function test_lab_returns_structured_evidence(): void
    {
        $result = $this->app->make(BulkDeleteUndoLab::class)->run([]);
        $this->assertNotSame('baseline', $result['outcome']);
        $this->assertArrayHasKey('metrics', $result);
        $this->assertArrayHasKey('evidence', $result);
    }
}
