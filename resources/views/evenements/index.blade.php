<x-app-layout title="Mes demandes" :subtitle="$evenements->total().' demande(s) active(s)'">
    <x-slot name="actions">
        <x-btn variant="accent" :href="route('evenements.create')">+ Nouvelle demande</x-btn>
    </x-slot>

    <x-container>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat label="Demandes actives" :value="$counts->sum()" tone="blue" />
            <x-stat label="Brouillons" :value="$counts['brouillon'] ?? 0" tone="slate" />
            <x-stat label="En cours de traitement" :value="($counts['deposee'] ?? 0) + ($counts['en_examen'] ?? 0)" tone="amber" />
            <x-stat label="Autorisées" :value="$counts['autorisee'] ?? 0" tone="emerald" />
        </div>

        @include('evenements._filters', ['action' => route('evenements.index')])
        @include('evenements._table', ['mode' => 'own'])

        {{ $evenements->links() }}
    </x-container>
</x-app-layout>