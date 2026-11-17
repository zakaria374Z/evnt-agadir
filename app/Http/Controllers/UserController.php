<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Models\User;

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

    public function updateRole(UpdateRoleRequest $request, User $user)
    {
        $user->role = $request->validated('role');
        $user->save();

        return back()->with('success', 'Rôle mis à jour.');
    }
}