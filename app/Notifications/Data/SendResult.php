<?php
namespace App\Notifications\Data;
final readonly class SendResult
{
    public function __construct(public bool $successful, public ?string $externalId = null) {}
    public static function success(?string $externalId = null): self { return new self(true, $externalId); }
}
