<?php

namespace App\Labs\UserCsvImport;

interface UserCsvImportStep
{
    public function name(): string;
    public function process(array $context): array;
}

final class NormalizeUserCsvImportStep implements UserCsvImportStep
{
    public function name(): string { return 'normalize'; }
    public function process(array $context): array
    {
        $context['normalized'] = true;
        return $context;
    }
}

final class UserCsvImportDesign
{
    /** @param list<UserCsvImportStep> $steps */
    public function __construct(private array $steps = [new NormalizeUserCsvImportStep()]) {}

    public function execute(array $input): array
    {
        foreach ($this->steps as $step) {
            $input = $step->process($input);
        }
        $input['phase'] = 'parser-strategy';
        return $input;
    }

    public function invariant(): string
    {
        return 'Một row invalid không được âm thầm biến thành user sai; mỗi row phải có result/error xác định.';
    }
}
