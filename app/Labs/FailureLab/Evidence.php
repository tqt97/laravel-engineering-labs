<?php

namespace App\Labs\FailureLab;

final readonly class Evidence
{
    public function __construct(
        public string $step,
        public string $status,
        public string $message,
        public array $context = [],
    ) {}

    public function toArray(): array
    {
        return [
            'step' => $this->step,
            'status' => $this->status,
            'message' => $this->message,
            'context' => $this->context,
        ];
    }
}
