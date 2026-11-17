<?php

namespace App\Http\Controllers;

use App\Enums\EvenementStatus;
use App\Http\Requests\AvisRequest;
use App\Models\Etape;

class AvisController extends Controller
{
    public function __invoke(AvisRequest $request, Etape $etape)
    {
        $etape->update($request->validated());

        // Premier avis : le dossier passe "en cours d'examen"
        if ($etape->evenement->status === EvenementStatus::Deposee) {
            $etape->evenement->update(['status' => EvenementStatus::EnExamen]);
        }

        return back()->with('success', 'Avis enregistré.');
    }
}