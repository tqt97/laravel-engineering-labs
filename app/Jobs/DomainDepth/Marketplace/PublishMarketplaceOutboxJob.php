<?php
namespace App\Jobs\DomainDepth\Marketplace;
use App\DomainDepth\Marketplace\MarketplaceOutboxProcessor;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
final class PublishMarketplaceOutboxJob implements ShouldQueue
{
    use Queueable;
    public int $tries = 3;
    public int $timeout = 10;
    public function __construct(public readonly int $outboxId) {}
    public function handle(MarketplaceOutboxProcessor $processor): void { $processor->process($this->outboxId); }
}
