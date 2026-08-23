<?php
namespace App\Labs\PlanRateLimit;
final readonly class Limit { public function __construct(public int $maxAttempts,public int $windowSeconds) {} }
final class PlanLimitPolicy { public function for(string $plan): Limit { return match($plan){'free'=>new Limit(60,60),'pro'=>new Limit(600,60),'enterprise'=>new Limit(3000,60),default=>new Limit(30,60)}; } }
final class MemoryWindowLimiter { private array $hits=[]; public function allow(string $key,Limit $limit,int $now): bool { $floor=$now-$limit->windowSeconds; $this->hits[$key]=array_values(array_filter($this->hits[$key]??[],fn($t)=>$t>$floor)); if(count($this->hits[$key]) >= $limit->maxAttempts)return false; $this->hits[$key][]=$now;return true; } }
