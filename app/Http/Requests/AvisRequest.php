<?php

namespace App\Http\Requests;

use App\Enums\EtapeResult;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AvisRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'result'     => ['required', Rule::enum(EtapeResult::class)->only(EtapeResult::avis())],
            'avis_notes' => ['nullable', 'string'],
        ];
    }
}