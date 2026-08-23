<?php

namespace Tests\Unit\Labs\FormDraft;

use App\Labs\FormDraft\VersionColumnExample;
use PHPUnit\Framework\TestCase;

final class VersionColumnExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new VersionColumnExample())->save(['version' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Version column', $result['phase']);
    }
}
