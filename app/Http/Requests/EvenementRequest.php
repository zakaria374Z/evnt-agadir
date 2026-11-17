<?php

namespace App\Http\Requests;

use App\Enums\EvenementPriority;
use App\Enums\EvenementStatus;
use App\Enums\EvenementType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EvenementRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title'                 => ['required', 'string', 'max:255'],
            'type'                  => ['required', Rule::enum(EvenementType::class)],
            'neighborhood'          => ['required', 'string', 'max:100'],
            'address'               => ['nullable', 'string', 'max:255'],
            'description'           => ['required', 'string'],
            'expected_participants' => ['required', 'integer', 'min:1'],
            'start_date'            => ['required', 'date'],
            'end_date'              => ['required', 'date', 'after_or_equal:start_date'],
            'priority'              => ['required', Rule::enum(EvenementPriority::class)],
            // L'organisateur ne peut choisir que Brouillon ou Déposée
            'status'                => ['sometimes', Rule::enum(EvenementStatus::class)->only(EvenementStatus::organizerChoices())],
        ];
    }
}