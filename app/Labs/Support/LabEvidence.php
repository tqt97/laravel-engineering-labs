<?php

namespace App\Labs\Support;

final class LabEvidence
{
    /** @return array{step:string,status:string,message:string,context:array<string,mixed>} */
    public static function row(string $step, string $status, string $message, array $context = []): array
    {
        return compact('step', 'status', 'message', 'context');
    }

    /** @return array{outcome:string,metrics:array<string,mixed>,evidence:array<int,array<string,mixed>>,state:array<string,mixed>} */
    public static function result(string $outcome, array $metrics, array $evidence, array $state = []): array
    {
        return compact('outcome', 'metrics', 'evidence', 'state');
    }
}
