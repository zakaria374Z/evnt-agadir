<x-app-layout title="Dossiers à examiner" :subtitle="$evenements->total().' dossier(s) déposé(s)'">
    <x-container>
        @include('evenements._filters', [
            'action'   => route('dossiers.index'),
            'statuses' => \App\Enums\EvenementStatus::submitted(),
        ])
        @include('evenements._table', ['mode' => 'review'])

        {{ $evenements->links() }}
    </x-container>
</x-app-layout>