@props(['href', 'active' => false, 'block' => false])

@php
    $base = $block
        ? 'flex items-center rounded-xl px-3 py-2.5 text-base font-medium transition-colors'
        : 'inline-flex items-center rounded-full px-4 py-2 text-sm font-medium transition-colors';

    $state = $active
        ? 'bg-slate-900 text-white'
        : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $base.' '.$state]) }}>{{ $slot }}</a>