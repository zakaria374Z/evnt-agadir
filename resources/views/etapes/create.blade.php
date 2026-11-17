<x-app-layout title="Nouvelle étape" :back="route('evenements.show', $evenement)" :back-label="'Retour à '.$evenement->title">
    <x-container size="md">
        <x-card class="p-6 sm:p-8">
            <form method="POST" action="{{ route('evenements.etapes.store', $evenement) }}">
                @csrf
                @include('etapes._form', ['etape' => null])

                <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                    <x-btn variant="secondary" :href="route('evenements.show', $evenement)">Annuler</x-btn>
                    <x-btn>Enregistrer</x-btn>
                </div>
            </form>
        </x-card>
    </x-container>
</x-app-layout>