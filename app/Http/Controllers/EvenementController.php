<?php

namespace App\Http\Controllers;

use App\Http\Requests\EvenementRequest;
use App\Models\Evenement;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class EvenementController extends Controller implements HasMiddleware
{
    /** Les Policies sont branchées ici, une fois pour toutes les méthodes */
    public static function middleware(): array
    {
        return [
            new Middleware('can:view,evenement', only: ['show']),
            new Middleware('can:update,evenement', only: ['edit', 'update']),
            new Middleware('can:archive,evenement', only: ['archive']),
            new Middleware('can:restore,evenement', only: ['restore']),
        ];
    }

    public function index(Request $request)
    {
        $evenements = $request->user()->evenements()
            ->withCount('etapes')
            ->filter($request->only('status', 'priority', 'type'))
            ->latest('start_date')
            ->paginate(10)
            ->withQueryString();

        // Compteurs des cartes du haut : une seule requête groupée
        $counts = $request->user()->evenements()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('evenements.index', compact('evenements', 'counts'));
    }

    public function create()
    {
        return view('evenements.create');
    }

    public function store(EvenementRequest $request)
    {
        $evenement = $request->user()->evenements()->create($request->validated());

        return to_route('evenements.show', $evenement)->with('success', 'Demande créée.');
    }

    public function show(Evenement $evenement)
    {
        $evenement->load(['user', 'etapes']); // évite le N+1

        return view('evenements.show', compact('evenement'));
    }

    public function edit(Evenement $evenement)
    {
        return view('evenements.edit', compact('evenement'));
    }

    public function update(EvenementRequest $request, Evenement $evenement)
    {
        // Une fois la demande en examen ou décidée, l'organisateur ne change plus le statut
        $data = $evenement->status->organizerCanSetStatus()
            ? $request->validated()
            : $request->safe()->except('status');

        $evenement->update($data);

        return to_route('evenements.show', $evenement)->with('success', 'Demande modifiée.');
    }

    public function archive(Evenement $evenement)
    {
        $evenement->delete(); // Soft Delete

        return to_route('evenements.index')->with('success', 'Demande archivée.');
    }

    public function archives(Request $request)
    {
        $evenements = $request->user()->evenements()
            ->onlyTrashed()
            ->withCount('etapes')
            ->latest('deleted_at')
            ->paginate(10);

        return view('evenements.archives', compact('evenements'));
    }

    public function restore(Evenement $evenement)
    {
        $evenement->restore();

        return to_route('evenements.index')->with('success', 'Demande restaurée.');
    }
}