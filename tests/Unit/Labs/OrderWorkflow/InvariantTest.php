<?php
declare(strict_types=1);
namespace Tests\Unit\Labs\OrderWorkflow;
use App\Labs\OrderWorkflow\{OrderStateMachine,OrderStatus};
use PHPUnit\Framework\TestCase;
final class InvariantTest extends TestCase {
 public function test_completed_order_cannot_return_to_draft(): void { $this->expectException(\DomainException::class); (new OrderStateMachine())->transition(OrderStatus::COMPLETED,OrderStatus::DRAFT); }
}
