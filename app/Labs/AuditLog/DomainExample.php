<?php
namespace App\Labs\AuditLog;
final readonly class AuditEvent { public function __construct(public string $actor,public string $action,public string $subject,public string $correlationId,public array $metadata=[]) {} }
interface AuditSink { public function append(AuditEvent $event): void; }
final class MemoryAuditSink implements AuditSink { public array $events=[]; public function append(AuditEvent $event): void {$this->events[]=$event;} }
final class AuditedCommand { public function __construct(private AuditSink $sink) {} public function execute(string $actor,string $subject,string $correlationId): string { $result='updated'; $this->sink->append(new AuditEvent($actor,'document.updated',$subject,$correlationId)); return $result; } }
