<?php

namespace Tests\Unit\Labs\MediaUpload;

use App\Labs\MediaUpload\MediaUploadDesign;
use PHPUnit\Framework\TestCase;

final class MediaUploadDesignTest extends TestCase
{
    public function test_phase_contract_and_invariant_are_explicit(): void
    {
        $design = new MediaUploadDesign();
        $decision = $design->execute(['value' => 1000, 'actor_id' => 42]);
        $this->assertTrue($decision->allowed);
        $this->assertSame('cloud-adapter', $decision->reason);
        $this->assertNotSame('', $design->invariant());
    }
}
