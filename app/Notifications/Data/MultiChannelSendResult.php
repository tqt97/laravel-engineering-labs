<?php
namespace App\Notifications\Data;
final readonly class MultiChannelSendResult
{
    /** @param list<SendResult> $results */
    public function __construct(public array $results) {}
    public function allSuccessful(): bool { return $this->results !== [] && array_reduce($this->results, fn (bool $ok, SendResult $r) => $ok && $r->successful, true); }
    public function anySuccessful(): bool { return array_reduce($this->results, fn (bool $ok, SendResult $r) => $ok || $r->successful, false); }
}
