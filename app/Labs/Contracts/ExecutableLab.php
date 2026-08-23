<?php

namespace App\Labs\Contracts;

interface ExecutableLab
{
    public function key(): string;
    public function title(): string;
    public function category(): string;
    public function summary(): string;
    public function problem(): string;
    public function invariant(): string;

    /** @return array<int, array<string, mixed>> */
    public function controls(): array;

    /** @return array<string, mixed> */
    public function run(array $input): array;

    /** @return array<string, mixed> */
    public function reset(): array;
}
