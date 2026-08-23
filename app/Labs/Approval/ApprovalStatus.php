<?php
declare(strict_types=1);
namespace App\Labs\Approval;
enum ApprovalStatus: string { case PENDING='pending'; case ESCALATED='escalated'; case APPROVED='approved'; case REJECTED='rejected'; }
