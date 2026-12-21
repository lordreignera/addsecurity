<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\SecurityInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SecurityInquiryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        SecurityInquiry::query()->create($data);

        return redirect()->route('website.home', ['#contact'])
            ->with('status', 'Thank you. Your security assessment request has been received.');
    }
}
