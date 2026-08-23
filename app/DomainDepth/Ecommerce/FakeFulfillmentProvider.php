<?php
namespace App\DomainDepth\Ecommerce;
final class FakeFulfillmentProvider
{
    /** @return array{status:string,reference:?string,error:?string} */
    public function send(string $idempotencyKey, bool $timeout): array
    {
        if ($timeout) { return ['status' => 'unknown', 'reference' => null, 'error' => 'provider_timeout']; }
        return ['status' => 'confirmed', 'reference' => 'ecommerce-'.substr(hash('sha256', $idempotencyKey), 0, 16), 'error' => null];
    }
    /** @return array{status:string,reference:string} */
    public function reconcile(string $idempotencyKey): array
    { return ['status' => 'confirmed', 'reference' => 'ecommerce-'.substr(hash('sha256', $idempotencyKey), 0, 16)]; }
}
