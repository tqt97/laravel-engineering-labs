<?php
namespace App\Labs\MoneyValueObject;
final readonly class Money
{
    public function __construct(public int $minor, public string $currency)
    {
        if ($currency === '') throw new \InvalidArgumentException('Currency is required.');
    }
    public function add(self $other): self
    {
        if ($this->currency !== $other->currency) throw new \DomainException('Currency mismatch.');
        return new self($this->minor + $other->minor, $this->currency);
    }
    public function percentage(int $basisPoints): self
    {
        return new self(intdiv($this->minor * $basisPoints + 5000, 10000), $this->currency);
    }
}
