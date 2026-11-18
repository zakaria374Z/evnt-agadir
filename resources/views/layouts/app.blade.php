@php
    $title = $attributes->get('title');
    $subtitle = $attributes->get('subtitle');
    $back = $attributes->get('back');
    $backLabel = $attributes->get('back-label', 'Retour');
@endphp
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ? $title.' · ' : '' }}{{ config('app.name', 'AgadirEvents') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
        @include('layouts.navigation')

        {{-- Bandeau d'en-tête (compact) --}}
        @if ($title)
            <header class="relative overflow-hidden bg-slate-900 pb-14 pt-6">
                <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-blue-500/20 blur-3xl"></div>
                <div class="absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-amber-400/10 blur-3xl"></div>

                <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    @if ($back)
                        <a href="{{ $back }}" class="mb-2 inline-flex items-center gap-1 text-sm font-medium text-slate-300 transition-colors hover:text-white">
                            ← {{ $backLabel }}
                        </a>
                    @endif

                    <div class="flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <h1 class="text-2xl font-bold tracking-tight text-white">{{ $title }}</h1>
                            @if ($subtitle)
                                <p class="mt-1 text-sm text-slate-300">{{ $subtitle }}</p>
                            @endif
                            {{ $meta ?? '' }}
                        </div>
                        <div class="flex flex-wrap items-center gap-2">{{ $actions ?? '' }}</div>
                    </div>
                </div>
            </header>
        @elseif (isset($header))
            {{-- Pages Breeze (profil) qui fournissent leur propre en-tête --}}
            <header class="border-b border-slate-200 bg-white">
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endif

        {{-- "relative z-10" : le contenu passe DEVANT le bandeau --}}
        <main class="relative z-10 {{ $title ? '-mt-10' : '' }}">

            {{-- Remarque de l'administrateur, visible dans le compte de l'utilisateur --}}
            @if (auth()->user()?->admin_note)
                <div class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
                    <div class="flex gap-3 rounded-xl bg-amber-50 p-4 text-sm text-amber-900 shadow-sm ring-1 ring-amber-500/30">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-amber-400 text-xs font-bold text-slate-900">!</span>
                        <div>
                            <p class="font-semibold">Remarque de l'administrateur</p>
                            <p class="mt-1 whitespace-pre-line">{{ auth()->user()->admin_note }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition.opacity
                     class="mx-auto max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3 rounded-xl bg-emerald-50 p-4 text-sm font-medium text-emerald-800 shadow-sm ring-1 ring-emerald-600/20">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-emerald-600 text-xs text-white">✓</span>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            {{ $slot }}
        </main>

        <footer class="pb-10 pt-4 text-center text-xs text-slate-400">
            © {{ date('Y') }} AgadirEvents · Gestion des autorisations d'événements
        </footer>
    </body>
</html>