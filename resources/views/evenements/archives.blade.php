<x-app-layout title="Demandes archivées" :subtitle="$evenements->total().' demande(s) archivée(s)'">
    <x-container>
        @include('evenements._table', ['mode' => 'archives'])

        {{ $evenements->links() }}
    </x-container>
</x-app-layout>