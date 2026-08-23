<?php
declare(strict_types=1);
namespace App\Labs\Approval;
final readonly class ApprovalDecision { public function __construct(public string $requestId, public string $decidedBy, public bool $approved, public ?string $reason=null) {} }
