<?php
namespace App\DomainDepth\Finance;
final class FakeBankProvider
{
    /** @return array{status:string,reference:?string,error:?string} */
    public function send(string $idempotencyKey, bool $timeout): array
    {
        if ($timeout) { return ['status' => 'unknown', 'reference' => null, 'error' => 'provider_timeout']; }
        return ['status' => 'confirmed', 'reference' => 'finance-'.substr(hash('sha256', $idempotencyKey), 0, 16), 'error' => null];
    }
    /** @return array{status:string,reference:string} */
    public function reconcile(string $idempotencyKey): array
    { return ['status' => 'confirmed', 'reference' => 'finance-'.substr(hash('sha256', $idempotencyKey), 0, 16)]; }
}
