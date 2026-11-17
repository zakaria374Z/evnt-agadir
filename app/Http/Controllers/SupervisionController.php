<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use Illuminate\Http\Request;

class SupervisionController extends Controller
{
    public function index(Request $request)
    {
        $evenements = Evenement::query()
            ->withTrashed()                 // archivées comprises
            ->with('user:id,name')          // évite le N+1
            ->withCount('etapes')
            ->filter($request->only('status', 'priority', 'type'))
            ->latest('start_date')
            ->paginate(10)
            ->withQueryString();

        return view('supervision.index', compact('evenements'));
    }
}