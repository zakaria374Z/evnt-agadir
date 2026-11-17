<x-app-layout title="Modifier l'étape" :back="route('evenements.show', $etape->evenement)" :back-label="'Retour à '.$etape->evenement->title">
    <x-container size="md">
        <x-card class="p-6 sm:p-8">
            <form method="POST" action="{{ route('etapes.update', $etape) }}">
                @csrf
                @method('PUT')
                @include('etapes._form')

                <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                    <x-btn variant="secondary" :href="route('evenements.show', $etape->evenement)">Annuler</x-btn>
                    <x-btn>Mettre à jour</x-btn>
                </div>
            </form>
        </x-card>
    </x-container>
</x-app-layout>