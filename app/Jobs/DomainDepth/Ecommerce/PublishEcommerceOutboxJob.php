<?php
namespace App\Jobs\DomainDepth\Ecommerce;
use App\DomainDepth\Ecommerce\EcommerceOutboxProcessor;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
final class PublishEcommerceOutboxJob implements ShouldQueue
{
    use Queueable;
    public int $tries = 3;
    public int $timeout = 10;
    public function __construct(public readonly int $outboxId) {}
    public function handle(EcommerceOutboxProcessor $processor): void { $processor->process($this->outboxId); }
}
