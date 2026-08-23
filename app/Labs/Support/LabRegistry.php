<?php

namespace App\Labs\Support;

use App\Labs\Contracts\ExecutableLab;
use Illuminate\Contracts\Container\Container;
use RuntimeException;

final class LabRegistry
{
    /** @var array<string, class-string<ExecutableLab>>|null */
    private ?array $classes = null;

    public function __construct(private readonly Container $container)
    {
    }

    /** @return array<int, ExecutableLab> */
    public function all(): array
    {
        $labs = array_map(fn (string $class): ExecutableLab => $this->container->make($class), array_values($this->discover()));
        usort($labs, fn (ExecutableLab $a, ExecutableLab $b): int => [$a->category(), $a->title()] <=> [$b->category(), $b->title()]);

        return $labs;
    }

    public function find(string $key): ExecutableLab
    {
        $class = $this->discover()[$key] ?? null;
        if ($class === null) {
            throw new RuntimeException("Lab [$key] không tồn tại.");
        }

        return $this->container->make($class);
    }

    /** @return array<string, class-string<ExecutableLab>> */
    private function discover(): array
    {
        if ($this->classes !== null) {
            return $this->classes;
        }

        $classes = [];
        foreach (glob(app_path('Labs/Intermediate/*Lab.php')) ?: [] as $file) {
            $class = 'App\\Labs\\Intermediate\\'.pathinfo($file, PATHINFO_FILENAME);
            if (! class_exists($class) || ! is_subclass_of($class, ExecutableLab::class)) {
                continue;
            }
            /** @var ExecutableLab $lab */
            $lab = $this->container->make($class);
            if (! config("lab-{$lab->key()}.enabled", true)) {
                continue;
            }
            $classes[$lab->key()] = $class;
        }

        return $this->classes = $classes;
    }
}
