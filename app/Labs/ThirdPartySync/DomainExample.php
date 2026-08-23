<?php
namespace App\Labs\ThirdPartySync;
final readonly class CustomerProfile { public function __construct(public string $externalId,public string $name,public string $status) {} }
interface VendorClient { public function fetch(string $id): array; }
final class VendorCustomerMapper { public function map(array $payload): CustomerProfile { $status=match($payload['state']??'unknown'){'A'=>'active','D'=>'disabled',default=>'unknown'}; return new CustomerProfile((string)$payload['customer_code'],trim((string)$payload['display_name']),$status); } }
final class CustomerSyncGateway { public function __construct(private VendorClient $client,private VendorCustomerMapper $mapper) {} public function sync(string $id): CustomerProfile { return $this->mapper->map($this->client->fetch($id)); } }
