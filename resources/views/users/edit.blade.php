<x-app-layout title="Gérer le compte" :subtitle="$user->name.' · '.$user->email" :back="route('users.index')" back-label="Retour aux utilisateurs">
    <x-slot name="meta">
        <div class="mt-3 flex flex-wrap items-center gap-2">
            <x-badge :value="$user->role" />
            @if ($user->isBlocked())
                <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">
                    Bloqué depuis le {{ $user->blocked_at->format('d/m/Y') }}
                </span>
            @else
                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">Compte actif</span>
            @endif
        </div>
    </x-slot>

    <x-container size="md">

        {{-- Informations et remarque --}}
        <x-card class="p-6 sm:p-8">
            <h3 class="text-base font-semibold text-slate-900">Informations et remarque</h3>
            <p class="mt-1 text-sm text-slate-500">Modifiez l'identité et le rôle, et laissez une remarque visible par l'utilisateur dans son compte.</p>

            <form method="POST" action="{{ route('users.update', $user) }}" class="mt-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <x-input-label for="name" value="Nom ou structure" />
                        <x-text-input id="name" name="name" type="text" class="mt-1" :value="old('name', $user->name)" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="email" value="Adresse email" />
                        <x-text-input id="email" name="email" type="email" class="mt-1" :value="old('email', $user->email)" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="sm:col-span-2">
                        <x-input-label for="role" value="Rôle" />
                        <x-select id="role" name="role" class="mt-1">
                            @foreach (\App\Enums\UserRole::cases() as $r)
                                <option value="{{ $r->value }}" @selected(old('role', $user->role->value) === $r->value)>{{ $r->label() }}</option>
                            @endforeach
                        </x-select>
                        <x-input-error :messages="$errors->get('role')" class="mt-2" />
                    </div>

                    <div class="sm:col-span-2">
                        <x-input-label for="admin_note" value="Remarque affichée dans le compte de l'utilisateur" />
                        <x-textarea id="admin_note" name="admin_note" rows="4" maxlength="1000" class="mt-1"
                            placeholder="Ex : merci de compléter votre dossier avant le 20.">{{ old('admin_note', $user->admin_note) }}</x-textarea>
                        <p class="mt-1 text-xs text-slate-500">L'utilisateur voit cette remarque en haut de chaque page. Laissez vide pour la retirer.</p>
                        <x-input-error :messages="$errors->get('admin_note')" class="mt-2" />
                    </div>
                </div>

                <div class="mt-8 flex justify-end border-t border-slate-100 pt-6">
                    <x-btn>Enregistrer</x-btn>
                </div>
            </form>
        </x-card>

        {{-- Mot de passe --}}
        <x-card class="p-6 sm:p-8">
            <h3 class="text-base font-semibold text-slate-900">Mot de passe</h3>
            <p class="mt-1 text-sm text-slate-500">Définit un nouveau mot de passe. L'utilisateur est déconnecté et devra se reconnecter.</p>

            <form method="POST" action="{{ route('users.password', $user) }}" class="mt-6"
                  onsubmit="return confirm('Changer le mot de passe de ce compte ?')">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <x-input-label for="password" value="Nouveau mot de passe" />
                        <x-text-input id="password" name="password" type="password" class="mt-1" autocomplete="new-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="password_confirmation" value="Confirmer le mot de passe" />
                        <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1" autocomplete="new-password" />
                    </div>
                </div>

                <div class="mt-8 flex justify-end border-t border-slate-100 pt-6">
                    <x-btn variant="secondary">Changer le mot de passe</x-btn>
                </div>
            </form>
        </x-card>

        {{-- Blocage --}}
        <x-card class="p-6 sm:p-8">
            <h3 class="text-base font-semibold text-slate-900">Accès au compte</h3>

            @if ($user->isBlocked())
                <p class="mt-1 text-sm text-slate-500">Ce compte est bloqué : l'utilisateur ne peut plus se connecter.</p>
                <form method="POST" action="{{ route('users.block', $user) }}" class="mt-4"
                      onsubmit="return confirm('Débloquer ce compte ?')">
                    @csrf
                    @method('PATCH')
                    <x-btn>Débloquer le compte</x-btn>
                </form>
            @else
                <p class="mt-1 text-sm text-slate-500">
                    Bloquer un compte déconnecte immédiatement l'utilisateur et l'empêche de se reconnecter. Ses demandes sont conservées.
                </p>
                <form method="POST" action="{{ route('users.block', $user) }}" class="mt-4"
                      onsubmit="return confirm('Bloquer ce compte ?')">
                    @csrf
                    @method('PATCH')
                    <x-btn variant="danger">Bloquer le compte</x-btn>
                </form>
            @endif
        </x-card>
    </x-container>
</x-app-layout>