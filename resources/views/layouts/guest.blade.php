<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'AgadirEvents') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-50 font-sans text-slate-900 antialiased">
        <div class="min-h-screen">

            <div class="relative overflow-hidden bg-slate-900 px-4 pb-32 pt-12 text-center">
                <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-blue-500/20 blur-3xl"></div>
                <div class="absolute -bottom-32 left-1/4 h-72 w-72 rounded-full bg-amber-400/10 blur-3xl"></div>

                <a href="/" class="relative inline-flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-lg font-bold text-slate-900 shadow-sm">A</span>
                    <span class="text-2xl font-bold tracking-tight text-white">Agadir<span class="text-amber-400">Events</span></span>
                </a>

                <p class="relative mx-auto mt-4 max-w-md text-sm text-slate-300">
                    Vos autorisations d'événements à Agadir, de la demande à la décision.
                </p>
            </div>

            <div class="relative -mt-20 px-4 pb-12">
                <div class="mx-auto w-full max-w-md rounded-2xl bg-white p-8 shadow-xl ring-1 ring-slate-900/5">
                    {{ $slot }}
                </div>

                <p class="mt-6 text-center text-xs text-slate-400">© {{ date('Y') }} AgadirEvents</p>
            </div>
        </div>
    </body>
</html>