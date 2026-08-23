<?php
namespace App\Jobs\DomainDepth\Realtime;
use App\DomainDepth\Realtime\RealtimeOutboxProcessor;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
final class PublishRealtimeOutboxJob implements ShouldQueue
{
    use Queueable;
    public int $tries = 3;
    public int $timeout = 10;
    public function __construct(public readonly int $outboxId) {}
    public function handle(RealtimeOutboxProcessor $processor): void { $processor->process($this->outboxId); }
}
