<x-app-layout title="Vue globale" :subtitle="$evenements->total().' demande(s), archivées comprises'">
    <x-container>
        @include('evenements._filters', ['action' => route('supervision.index')])
        @include('evenements._table', ['mode' => 'all'])

        {{ $evenements->links() }}
    </x-container>
</x-app-layout>