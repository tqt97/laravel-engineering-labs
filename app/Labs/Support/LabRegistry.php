<?php

namespace App\Labs\Support;

use App\Labs\Contracts\ExecutableLab;
use Illuminate\Contracts\Container\Container;
use ReflectionClass;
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
        foreach ($this->labFiles() as $file) {
            $relative = str_replace([app_path().DIRECTORY_SEPARATOR, '.php'], '', $file);
            $class = 'App\\'.str_replace(DIRECTORY_SEPARATOR, '\\', $relative);
            if (! class_exists($class) || ! is_subclass_of($class, ExecutableLab::class)) {
                continue;
            }
            $reflection = new ReflectionClass($class);

            if (! $reflection->isInstantiable()) {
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

    /** @return array<int, string> */
    private function labFiles(): array
    {
        $files = [];
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(app_path('Labs')));
        foreach ($iterator as $file) {
            if (! $file->isFile() || ! str_ends_with($file->getFilename(), 'Lab.php')) { continue; }
            if (str_contains($file->getPathname(), DIRECTORY_SEPARATOR.'Support'.DIRECTORY_SEPARATOR)) { continue; }
            $files[] = $file->getPathname();
        }
        sort($files);
        return $files;
    }
}
