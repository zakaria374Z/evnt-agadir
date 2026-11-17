@props(['label', 'value', 'tone' => 'slate'])

@php
    $bars = [
        'slate'   => 'bg-slate-400',
        'blue'    => 'bg-blue-600',
        'amber'   => 'bg-amber-400',
        'emerald' => 'bg-emerald-500',
    ];
@endphp

<x-card class="relative overflow-hidden p-5">
    <span class="absolute inset-y-0 left-0 w-1 {{ $bars[$tone] ?? $bars['slate'] }}"></span>
    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</p>
    <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ $value }}</p>
</x-card>