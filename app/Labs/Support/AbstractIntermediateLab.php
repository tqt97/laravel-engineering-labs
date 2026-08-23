<?php

namespace App\Labs\Support;

use App\Labs\Contracts\ExecutableLab;

abstract class AbstractIntermediateLab implements ExecutableLab
{
    protected string $key;
    protected string $title;
    protected string $category = 'Intermediate';
    protected string $summary;
    protected string $problem;
    protected string $invariant;

    public function __construct(protected readonly LabStateStore $state)
    {
    }

    public function key(): string { return $this->key; }
    public function title(): string { return $this->title; }
    public function category(): string { return $this->category; }
    public function summary(): string { return $this->summary; }
    public function problem(): string { return $this->problem; }
    public function invariant(): string { return $this->invariant; }

    /** @return array<int, array<string, mixed>> */
    public function controls(): array { return []; }

    /** @return array<string, mixed> */
    public function reset(): array
    {
        $this->state->forget($this->key);

        return LabEvidence::result('reset', ['state' => 'reset'], [
            LabEvidence::row('reset', 'info', 'Đã xóa state mô phỏng của lab.'),
        ]);
    }

    protected function int(array $input, string $key, int $default, int $min = PHP_INT_MIN, int $max = PHP_INT_MAX): int
    {
        $value = filter_var($input[$key] ?? $default, FILTER_VALIDATE_INT);
        if ($value === false) {
            return $default;
        }

        return max($min, min($max, $value));
    }

    protected function str(array $input, string $key, string $default = ''): string
    {
        $value = trim((string) ($input[$key] ?? $default));

        return $value === '' ? $default : $value;
    }
}
