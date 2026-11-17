<?php

namespace App\Http\Requests;

use App\Enums\EtapeType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EtapeRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'type'         => ['required', Rule::enum(EtapeType::class)],
            'scheduled_at' => ['required', 'date'],
            'notes'        => ['nullable', 'string'],
        ];
    }
}