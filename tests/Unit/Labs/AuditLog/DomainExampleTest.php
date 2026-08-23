<?php
namespace Tests\Unit\Labs\AuditLog;
use App\Labs\AuditLog\AuditEvent;
use App\Labs\AuditLog\AuditSink;
use App\Labs\AuditLog\MemoryAuditSink;
use App\Labs\AuditLog\AuditedCommand;
use PHPUnit\Framework\TestCase;
final class DomainExampleTest extends TestCase {
 public function test_domain_invariant(): void { $s=new MemoryAuditSink(); (new AuditedCommand($s))->execute('u1','doc1','corr-1'); $this->assertSame('corr-1',$s->events[0]->correlationId); }
}
