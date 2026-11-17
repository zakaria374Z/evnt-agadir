<?php

namespace App\Http\Requests;

use App\Enums\EvenementStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DecisionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'decision' => ['required', Rule::enum(EvenementStatus::class)
                ->only([EvenementStatus::Autorisee, EvenementStatus::Refusee])],
        ];
    }
}