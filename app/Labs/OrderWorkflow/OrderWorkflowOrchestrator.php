<?php
declare(strict_types=1);
namespace App\Labs\OrderWorkflow;
final class OrderWorkflowOrchestrator {
 public function __construct(private OrderStateMachine $states) {}
 public function confirm(string $orderId, OrderStatus $current): array {
  $next=$this->states->transition($current,OrderStatus::CONFIRMED);
  return [$next,new OrderEvent($orderId,'order.confirmed')];
 }
}
