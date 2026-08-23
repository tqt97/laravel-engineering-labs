<?php

namespace App\Labs\UserCsvImport;

final readonly class UserCsvImportDecision
{
    public function __construct(
        public bool $allowed,
        public string $reason,
        public array $metadata = [],
    ) {}
}

interface UserCsvImportPolicy
{
    public function decide(array $context): UserCsvImportDecision;
}

final class SafeUserCsvImportPolicy implements UserCsvImportPolicy
{
    public function decide(array $context): UserCsvImportDecision
    {
        if ($context === []) {
            return new UserCsvImportDecision(false, 'empty_context');
        }

        return new UserCsvImportDecision(true, 'row-pipeline', [
            'pattern' => 'Template Method, Strategy, Pipeline',
            'feature' => 'user-csv-import',
        ]);
    }
}

final class UserCsvImportDesign
{
    public function __construct(private UserCsvImportPolicy $policy = new SafeUserCsvImportPolicy()) {}

    public function execute(array $input): UserCsvImportDecision
    {
        return $this->policy->decide($input);
    }

    public function invariant(): string
    {
        return 'Một row invalid không được âm thầm biến thành user sai; mỗi row phải có result/error xác định.';
    }
}
