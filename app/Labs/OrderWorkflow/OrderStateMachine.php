<?php
declare(strict_types=1);
namespace App\Labs\OrderWorkflow;
final class OrderStateMachine {
 public function transition(OrderStatus $from, OrderStatus $to): OrderStatus {
  $allowed=match($from){
   OrderStatus::DRAFT=>[OrderStatus::CONFIRMED,OrderStatus::CANCELLED],
   OrderStatus::CONFIRMED=>[OrderStatus::FULFILLING,OrderStatus::CANCELLED],
   OrderStatus::FULFILLING=>[OrderStatus::COMPLETED],
   default=>[],
  };
  if(!in_array($to,$allowed,true)) throw new \DomainException("Invalid order transition {$from->value} -> {$to->value}");
  return $to;
 }
}
