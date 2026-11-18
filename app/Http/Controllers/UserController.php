<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Http\Requests\UpdateUserPasswordRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index()
    {
        $users = User::query()
            ->withCount('evenements') // évite le N+1
            ->orderBy('name')
            ->paginate(15);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(StoreUserRequest $request)
    {
        $user = new User($request->safe()->only('name', 'email', 'password'));
        $user->role = $request->validated('role'); // "role" n'est pas fillable : affectation directe
        $user->save();

        return to_route('users.index')
            ->with('success', "Compte créé pour {$user->name} avec le rôle {$user->role->label()}.");
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /** Nom, email, rôle et remarque visible par l'utilisateur */
    public function update(UpdateUserRequest $request, User $user)
    {
        $user->fill($request->safe()->only('name', 'email'));
        $user->role = $request->validated('role');
        $user->admin_note = $request->validated('admin_note');
        $user->save();

        return back()->with('success', 'Compte mis à jour.');
    }

    /** Changement rapide de rôle depuis la liste */
    public function updateRole(UpdateRoleRequest $request, User $user)
    {
        $user->role = $request->validated('role');
        $user->save();

        return back()->with('success', 'Rôle mis à jour.');
    }

    public function updatePassword(UpdateUserPasswordRequest $request, User $user)
    {
        $user->password = $request->validated('password'); // haché automatiquement (cast "hashed")
        $user->setRememberToken(Str::random(60));
        $user->save();

        $this->closeSessions($user);

        return back()->with('success', 'Mot de passe modifié. L\'utilisateur devra se reconnecter.');
    }

    public function toggleBlock(User $user)
    {
        $user->blocked_at = $user->isBlocked() ? null : now();
        $user->save();

        if ($user->isBlocked()) {
            $this->closeSessions($user); // déconnexion immédiate
        }

        return back()->with('success', $user->isBlocked() ? 'Compte bloqué.' : 'Compte débloqué.');
    }

    /** Supprime les sessions ouvertes de l'utilisateur (sessions stockées en base) */
    private function closeSessions(User $user): void
    {
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
        }
    }
}