@props([
    'alt' => 'AddSecurity Systems',
    'class' => 'h-12 w-12 object-contain',
])

<img
    src="{{ asset('images/log.jpeg') }}"
    alt="{{ $alt }}"
    {{ $attributes->merge(['class' => $class]) }}
>
