@extends('website.layout')

@section('title', 'Staff access | AddSecurity Systems')

@section('content')
    <section class="mx-auto max-w-3xl px-4 py-20 text-center sm:px-6">
        <p class="text-xs font-extrabold uppercase tracking-[.18em] text-teal-700">AddSecurity Systems</p>
        <h1 class="mt-3 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">Staff workspace</h1>
        <p class="mx-auto mt-4 max-w-xl leading-7 text-slate-600">Use your AddSecurity Systems staff account to access the workspace. For a security assessment or service enquiry, send a request from our home page.</p>
        <div class="mt-7 flex flex-wrap justify-center gap-3"><a href="{{ route('login') }}" class="inline-flex min-h-11 items-center rounded-lg bg-teal-700 px-5 text-sm font-bold text-white hover:bg-teal-800">Staff sign in</a><a href="{{ route('website.home') }}#contact" class="inline-flex min-h-11 items-center rounded-lg border border-slate-300 px-5 text-sm font-bold text-slate-800 hover:bg-slate-50">Request an assessment</a></div>
    </section>
@endsection
