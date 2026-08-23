<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

final class DomainCaseSeeder extends Seeder
{
    public function run(): void
    {
        $seeders = [];
        $root = database_path('seeders/Domains');
        if (! is_dir($root)) {
            return;
        }
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root));
        foreach ($iterator as $file) {
            if (! $file->isFile() || ! str_ends_with($file->getFilename(), 'Seeder.php')) {
                continue;
            }
            $relative = str_replace([$root.DIRECTORY_SEPARATOR, '.php'], '', $file->getPathname());
            $seeders[] = 'Database\\Seeders\\Domains\\'.str_replace(DIRECTORY_SEPARATOR, '\\', $relative);
        }
        sort($seeders);
        $this->call($seeders);
    }
}
