<?php
namespace Tests\Unit\Labs\ValidationPipeline;
use App\Labs\ValidationPipeline\Violation;
use App\Labs\ValidationPipeline\Specification;
use App\Labs\ValidationPipeline\EmailRequiredSpec;
use App\Labs\ValidationPipeline\ValidationPipeline;
use PHPUnit\Framework\TestCase;
final class DomainExampleTest extends TestCase {
 public function test_domain_invariant(): void { $v=(new ValidationPipeline([new EmailRequiredSpec()]))->validate(['email'=>'bad']); $this->assertCount(1,$v); $this->assertSame('invalid_email',$v[0]->reason); }
}
