<?php

namespace App\Models;

use App\Enums\EtapeResult;
use App\Enums\EtapeType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Etape extends Model
{
    protected $fillable = ['type', 'scheduled_at', 'notes', 'result', 'avis_notes'];

    protected $attributes = [
        'result' => 'en_attente',
    ];

    protected function casts(): array
    {
        return [
            'type'         => EtapeType::class,
            'result'       => EtapeResult::class,
            'scheduled_at' => 'datetime',
        ];
    }

    public function evenement(): BelongsTo
    {
        return $this->belongsTo(Evenement::class)->withTrashed();
    }
}