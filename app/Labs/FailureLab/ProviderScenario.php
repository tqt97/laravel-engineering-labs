<?php

namespace App\Labs\FailureLab;

enum ProviderScenario: string
{
    case Success = 'success';
    case RateLimitedThenSuccess = 'rate_limit_then_success';
    case ServerErrorThenSuccess = 'server_error_then_success';
    case PermanentFailure = 'permanent_failure';
    case TimeoutThenSuccess = 'timeout_then_success';
}
