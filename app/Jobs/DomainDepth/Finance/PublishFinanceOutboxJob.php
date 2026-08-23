<?php
namespace App\Jobs\DomainDepth\Finance;
use App\DomainDepth\Finance\FinanceOutboxProcessor;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
final class PublishFinanceOutboxJob implements ShouldQueue
{
    use Queueable;
    public int $tries = 3;
    public int $timeout = 10;
    public function __construct(public readonly int $outboxId) {}
    public function handle(FinanceOutboxProcessor $processor): void { $processor->process($this->outboxId); }
}
