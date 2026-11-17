<?php

namespace App\Http\Controllers;

use App\Http\Requests\DecisionRequest;
use App\Models\Evenement;

class DecisionController extends Controller
{
    public function __invoke(DecisionRequest $request, Evenement $evenement)
    {
        $evenement->update(['status' => $request->validated('decision')]);

        return back()->with('success', 'Décision enregistrée.');
    }
}