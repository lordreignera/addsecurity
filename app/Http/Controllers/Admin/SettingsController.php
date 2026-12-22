<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PricingSettings;
use App\Services\DemoInventoryResetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(PricingSettings $pricing): View
    {
        return view('admin.settings.index', [
            'markupPercentage' => $pricing->markupPercentage(),
            'demoInventoryResetEnabled' => DemoInventoryResetService::enabled(),
        ]);
    }

    public function updatePricing(Request $request, PricingSettings $pricing): RedirectResponse
    {
        $data = $request->validate([
            'customer_markup_percentage' => ['required', 'numeric', 'gt:0', 'max:500'],
        ]);

        $summary = $pricing->updateMarkupAndReprice((float) $data['customer_markup_percentage']);

        return back()->with('status', sprintf(
            'Markup saved at %s%%. Updated customer prices for %d catalogue products and %d supplier offers.',
            rtrim(rtrim(number_format((float) $data['customer_markup_percentage'], 2, '.', ''), '0'), '.'),
            $summary['products'],
            $summary['supplier_offers'],
        ));
    }
}
