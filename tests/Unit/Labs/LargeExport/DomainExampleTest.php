<?php
namespace Tests\Unit\Labs\LargeExport;
use App\Labs\LargeExport\RecordStream;
use App\Labs\LargeExport\ExportManifest;
use PHPUnit\Framework\TestCase;
final class DomainExampleTest extends TestCase {
 public function test_domain_invariant(): void { $s=new RecordStream(); $chunks=iterator_to_array($s->chunks(range(1,5),2)); $this->assertSame([[1,2],[3,4],[5]],$chunks); }
}
