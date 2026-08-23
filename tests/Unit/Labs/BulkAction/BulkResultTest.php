<?php
namespace Tests\Unit\Labs\BulkAction; use App\Labs\BulkAction\BulkResult; use PHPUnit\Framework\TestCase;
final class BulkResultTest extends TestCase { public function test_partial_failure_is_preserved(): void { $r=new BulkResult(); $r->record('1',true); $r->record('2',false,'invalid'); self::assertSame(['total'=>2,'success'=>1,'failed'=>1],$r->summary()); } }
