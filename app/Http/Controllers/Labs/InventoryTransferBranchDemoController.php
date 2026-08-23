<?php

namespace App\Http\Controllers\Labs;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

final class InventoryTransferBranchDemoController extends Controller
{
    public function __invoke(): View
    {
        return view('inventory-transfer.index', ['title' => 'Inventory Transfer', 'branch' => 'feat/inventory-transfer/invariant-safe', 'phase' => 'invariant-safe', 'feature' => config('lab-inventory-transfer')]);
    }
}
