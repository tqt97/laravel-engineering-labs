<?php
namespace Tests\Unit\Labs\FileDeduplication; use App\Labs\FileDeduplication\BlobReferenceCounter; use PHPUnit\Framework\TestCase;
final class BlobReferenceCounterTest extends TestCase { public function test_blob_is_deleted_only_after_last_reference(): void { self::assertSame(['references'=>0,'delete_blob'=>true],(new BlobReferenceCounter())->afterDetach(1)); } }
