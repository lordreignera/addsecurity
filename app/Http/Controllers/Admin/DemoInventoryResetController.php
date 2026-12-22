<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DemoInventoryResetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemoInventoryResetController extends Controller
{
    public function index(): View
    {
        $enabled = DemoInventoryResetService::enabled();

        return view('admin.inventory.demo-reset', compact('enabled'));
    }

    public function store(Request $request, DemoInventoryResetService $reset): RedirectResponse
    {
        abort_unless(DemoInventoryResetService::enabled(), 404);
        $request->validate([
            'confirm_demo_reset' => ['required', 'accepted'],
            'confirmation_phrase' => ['required', 'in:RESET DEMO INVENTORY'],
            'current_password' => ['required', 'current_password'],
        ]);

        $summary = $reset->reset();

        return to_route('admin.inventory.index')->with('status', sprintf(
            'Demo inventory restored: %d priced products, %d display units and %d warehouse units.',
            $summary['priced_products'],
            $summary['display_units'],
            $summary['warehouse_units'],
        ));
    }
}
