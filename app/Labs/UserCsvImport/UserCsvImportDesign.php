<?php

namespace App\Labs\UserCsvImport;

interface UserCsvImportRule
{
    public function supports(array $context): bool;
    public function apply(array $context): array;
}

final class DefaultUserCsvImportRule implements UserCsvImportRule
{
    public function supports(array $context): bool
    {
        return true;
    }

    public function apply(array $context): array
    {
        $context['handled_by'] = self::class;
        $context['phase'] = 'template-method';
        return $context;
    }
}

final class UserCsvImportDesign
{
    public function __construct(private UserCsvImportRule $rule = new DefaultUserCsvImportRule()) {}

    public function execute(array $input): array
    {
        if (!$this->rule->supports($input)) {
            throw new \DomainException('Context is not supported by the selected rule.');
        }
        return $this->rule->apply($input);
    }

    public function invariant(): string
    {
        return 'Một row invalid không được âm thầm biến thành user sai; mỗi row phải có result/error xác định.';
    }
}
