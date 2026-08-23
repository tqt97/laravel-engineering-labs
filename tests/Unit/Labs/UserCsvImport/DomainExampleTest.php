<?php
namespace Tests\Unit\Labs\UserCsvImport;
use App\Labs\UserCsvImport\ImportResult;
use App\Labs\UserCsvImport\RowStage;
use App\Labs\UserCsvImport\NormalizeEmailStage;
use App\Labs\UserCsvImport\RequireEmailStage;
use App\Labs\UserCsvImport\UserImportPipeline;
use PHPUnit\Framework\TestCase;
final class DomainExampleTest extends TestCase {
 public function test_domain_invariant(): void { $p=new UserImportPipeline([new NormalizeEmailStage(),new RequireEmailStage()]); $r=$p->import([['email'=>' A@EXAMPLE.COM '],['email'=>'bad']]); $this->assertTrue($r[0]->ok); $this->assertFalse($r[1]->ok); }
}
