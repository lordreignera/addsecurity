<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SecurityInquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SecurityInquiryController extends Controller
{
    public function index(): View
    {
        $inquiries = SecurityInquiry::query()->latest()->paginate(30);

        return view('admin.security-inquiries.index', compact('inquiries'));
    }

    public function update(Request $request, SecurityInquiry $securityInquiry): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:new,contacted,assessing,closed']]);
        $securityInquiry->status = $data['status'];
        $securityInquiry->save();

        return back()->with('status', 'Security request status updated.');
    }
}
