<?php
declare(strict_types=1);
namespace App\Labs\OrderWorkflow;
enum OrderStatus: string { case DRAFT='draft'; case CONFIRMED='confirmed'; case FULFILLING='fulfilling'; case COMPLETED='completed'; case CANCELLED='cancelled'; }
