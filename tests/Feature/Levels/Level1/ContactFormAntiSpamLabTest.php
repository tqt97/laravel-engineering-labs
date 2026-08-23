<?php

namespace Tests\Feature\Levels\Level1;

use App\Labs\Level1\ContactFormAntiSpamLab;
use Tests\TestCase;

final class ContactFormAntiSpamLabTest extends TestCase
{
    public function test_lab_exposes_invariant_and_safe_evidence(): void
    {
        $lab = app(ContactFormAntiSpamLab::class);
        $this->assertSame('contact-form-anti-spam', $lab->key());
        $result = $lab->run(['mode' => 'safe', 'load' => 25]);
        $this->assertSame('safe', $result['status']);
        $this->assertNotEmpty($result['evidence']);
    }
}
