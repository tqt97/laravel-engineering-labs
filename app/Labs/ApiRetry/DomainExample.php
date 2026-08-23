<?php
namespace App\Labs\ApiRetry;
interface ExternalClient { public function call(): string; }
final class CircuitBreakerClient implements ExternalClient { private int $failures=0; private bool $open=false; public function __construct(private ExternalClient $inner,private int $threshold=3) {} public function call(): string { if($this->open) throw new \RuntimeException('circuit_open'); try{$r=$this->inner->call();$this->failures=0;return $r;}catch(\Throwable $e){$this->failures++;if($this->failures >= $this->threshold)$this->open=true;throw $e;} } public function isOpen(): bool{return $this->open;} }
