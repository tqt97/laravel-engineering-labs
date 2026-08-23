<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class InventoryBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('inventory.index', ['title' => 'Inventory', 'branch' => 'feat/inventory/reservation', 'phase' => 'reservation', 'feature' => config('inventory')]);
    }
}
