<x-app-layout title="Modifier la demande" :back="route('evenements.show', $evenement)" back-label="Retour au détail">
    <x-container size="md">
        <x-card class="p-6 sm:p-8">
            <form method="POST" action="{{ route('evenements.update', $evenement) }}">
                @csrf
                @method('PUT')
                @include('evenements._form')

                <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                    <x-btn variant="secondary" :href="route('evenements.show', $evenement)">Annuler</x-btn>
                    <x-btn>Mettre à jour</x-btn>
                </div>
            </form>
        </x-card>
    </x-container>
</x-app-layout>