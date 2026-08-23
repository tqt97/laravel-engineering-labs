<?php

namespace App\Labs\Support;

use Illuminate\Support\Facades\Cache;

final class LabStateStore
{
    private const PREFIX = 'engineering-lab:';

    /** @return array<string, mixed> */
    public function get(string $lab, array $default = []): array
    {
        $state = Cache::get(self::PREFIX.$lab, $default);

        return is_array($state) ? $state : $default;
    }

    /** @param array<string, mixed> $state */
    public function put(string $lab, array $state, int $seconds = 3600): void
    {
        Cache::put(self::PREFIX.$lab, $state, $seconds);
    }

    public function forget(string $lab): void
    {
        Cache::forget(self::PREFIX.$lab);
    }
}
