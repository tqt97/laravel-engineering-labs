<?php

namespace Tests\Unit\Labs\FormDraft;

use App\Labs\FormDraft\AutosaveBaselineExample;
use PHPUnit\Framework\TestCase;

final class AutosaveBaselineExampleTest extends TestCase
{
    public function test_phase_contract_requires_domain_evidence(): void
    {
        $result = (new AutosaveBaselineExample())->save(['version' => 'evidence']);

        self::assertTrue($result['accepted']);
        self::assertSame('Autosave baseline', $result['phase']);
    }
}
