@props(['value'])

@php
    $slate   = ['bg-slate-50 text-slate-600 ring-slate-500/20', 'bg-slate-400'];
    $sky     = ['bg-sky-50 text-sky-700 ring-sky-600/20', 'bg-sky-500'];
    $amber   = ['bg-amber-50 text-amber-700 ring-amber-600/20', 'bg-amber-500'];
    $orange  = ['bg-orange-50 text-orange-700 ring-orange-600/20', 'bg-orange-500'];
    $emerald = ['bg-emerald-50 text-emerald-700 ring-emerald-600/20', 'bg-emerald-500'];
    $rose    = ['bg-rose-50 text-rose-700 ring-rose-600/20', 'bg-rose-500'];
    $violet  = ['bg-violet-50 text-violet-700 ring-violet-600/20', 'bg-violet-500'];

    $styles = [
        // statuts
        'brouillon' => $slate, 'deposee' => $sky, 'en_examen' => $amber,
        'autorisee' => $emerald, 'refusee' => $rose,
        // priorités
        'basse' => $slate, 'moyenne' => $orange, 'haute' => $rose,
        // avis des étapes
        'en_attente' => $slate, 'favorable' => $emerald,
        'favorable_reserves' => $amber, 'defavorable' => $rose,
        // rôles
        'organisateur' => $slate, 'agent' => $sky, 'admin' => $violet,
    ];

    [$classes, $dot] = $styles[$value->value] ?? $slate;
@endphp

<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $classes }}">
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
    {{ $value->label() }}
</span>