<?php

namespace App\Http\Controllers;

use App\Enums\EvenementStatus;
use App\Models\Evenement;
use Illuminate\Http\Request;

class DossierController extends Controller
{
    public function index(Request $request)
    {
        $evenements = Evenement::query()
            ->where('status', '!=', EvenementStatus::Brouillon->value) // hors brouillons
            ->with('user:id,name')                                      // évite le N+1
            ->withCount('etapes')
            ->filter($request->only('status', 'priority', 'type'))
            ->latest('start_date')
            ->paginate(10)
            ->withQueryString();

        return view('dossiers.index', compact('evenements'));
    }
}