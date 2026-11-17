<?php

namespace App\Http\Controllers;

use App\Http\Requests\EtapeRequest;
use App\Models\Etape;
use App\Models\Evenement;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class EtapeController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:update,evenement', only: ['create', 'store']),
            new Middleware('can:update,etape', only: ['edit', 'update', 'destroy']),
        ];
    }

    public function create(Evenement $evenement)
    {
        return view('etapes.create', compact('evenement'));
    }

    public function store(EtapeRequest $request, Evenement $evenement)
    {
        $evenement->etapes()->create($request->validated());

        return to_route('evenements.show', $evenement)->with('success', 'Étape ajoutée.');
    }

    public function edit(Etape $etape)
    {
        return view('etapes.edit', compact('etape'));
    }

    public function update(EtapeRequest $request, Etape $etape)
    {
        $etape->update($request->validated());

        return to_route('evenements.show', $etape->evenement)->with('success', 'Étape modifiée.');
    }

    public function destroy(Etape $etape)
    {
        $evenement = $etape->evenement;
        $etape->delete();

        return to_route('evenements.show', $evenement)->with('success', 'Étape supprimée.');
    }
}