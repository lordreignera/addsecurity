@extends('website.layout')

@section('title', 'Partner with us | AddSecurity Systems')

@section('content')
    <section class="mx-auto max-w-3xl px-4 py-20 text-center sm:px-6">
        <p class="text-xs font-extrabold uppercase tracking-[.18em] text-red-700">AddSecurity Systems</p>
        <h1 class="mt-3 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl">Partner with us</h1>
        <p class="mx-auto mt-4 max-w-xl leading-7 text-slate-600">Interested in supplying products or supporting deliveries across Uganda? Contact our team to discuss working together.</p>
        <div class="mt-7 flex flex-wrap justify-center gap-3"><a href="{{ route('website.home') }}#contact" class="inline-flex min-h-11 items-center rounded-lg bg-red-700 px-5 text-sm font-bold text-white hover:bg-red-800">Contact our team</a><a href="{{ route('login') }}" class="inline-flex min-h-11 items-center rounded-lg border border-slate-300 px-5 text-sm font-bold text-slate-800 hover:bg-slate-50">Sign in</a></div>
    </section>
@endsection
