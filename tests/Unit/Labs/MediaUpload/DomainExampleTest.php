<?php
namespace Tests\Unit\Labs\MediaUpload;
use App\Labs\MediaUpload\MediaStorage;
use App\Labs\MediaUpload\InMemoryStorage;
use App\Labs\MediaUpload\MediaStep;
use App\Labs\MediaUpload\MediaFile;
use App\Labs\MediaUpload\MimeGuard;
use App\Labs\MediaUpload\MediaPipeline;
use PHPUnit\Framework\TestCase;
final class DomainExampleTest extends TestCase {
 public function test_domain_invariant(): void { $storage=new InMemoryStorage(); $uri=(new MediaPipeline([new MimeGuard()],$storage))->upload(new MediaFile('a.png','image/png','x')); $this->assertSame('memory://uploads/a.png',$uri); }
}
