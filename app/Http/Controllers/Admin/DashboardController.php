<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SecurityInquiry;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $counts = SecurityInquiry::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'new' => (int) ($counts['new'] ?? 0),
            'contacted' => (int) ($counts['contacted'] ?? 0),
            'assessing' => (int) ($counts['assessing'] ?? 0),
            'closed' => (int) ($counts['closed'] ?? 0),
        ];
        $recentInquiries = SecurityInquiry::query()->latest()->take(6)->get();

        return view('admin.dashboard', compact('stats', 'recentInquiries'));
    }
}
