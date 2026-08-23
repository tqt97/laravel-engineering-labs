<?php

namespace Tests\Unit\Labs\BulkAction;

use App\Labs\BulkAction\ChunkedJobsExample;
use PHPUnit\Framework\TestCase;

final class ChunkedJobsExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new ChunkedJobsExample())->dispatch(['batch_id' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Chunked jobs', $result['phase']);
    }
}
