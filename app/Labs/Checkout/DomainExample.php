<?php
namespace App\Labs\Checkout;
final readonly class CartSnapshot { public function __construct(public string $cartId,public int $total,public array $items) {} }
final readonly class CheckoutResult { public function __construct(public string $orderId,public int $chargedAmount) {} }
interface PaymentPort { public function charge(string $orderId,int $amount): void; }
final class CheckoutService { private array $orders=[]; public function __construct(private PaymentPort $payment) {} public function checkout(CartSnapshot $cart): CheckoutResult { if(isset($this->orders[$cart->cartId]))return $this->orders[$cart->cartId]; $orderId='ord-'.$cart->cartId; $result=new CheckoutResult($orderId,$cart->total); $this->orders[$cart->cartId]=$result; $this->payment->charge($orderId,$cart->total); return $result; } }
