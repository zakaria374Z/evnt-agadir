<?php

namespace App\Models;

use App\Enums\EtapeResult;
use App\Enums\EvenementPriority;
use App\Enums\EvenementStatus;
use App\Enums\EvenementType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Evenement extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title', 'type', 'neighborhood', 'address', 'description',
        'expected_participants', 'start_date', 'end_date', 'status', 'priority',
    ];

    protected $attributes = [
        'status'   => 'brouillon',
        'priority' => 'moyenne',
    ];

    protected function casts(): array
    {
        return [
            'type'       => EvenementType::class,
            'status'     => EvenementStatus::class,
            'priority'   => EvenementPriority::class,
            'start_date' => 'date',
            'end_date'   => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function etapes(): HasMany
    {
        return $this->hasMany(Etape::class)->orderBy('scheduled_at');
    }

    /** Filtres communs : statut, priorité, type */
    public function scopeFilter(Builder $query, array $filters): void
    {
        $query
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($filters['priority'] ?? null, fn ($q, $v) => $q->where('priority', $v))
            ->when($filters['type'] ?? null, fn ($q, $v) => $q->where('type', $v));
    }

    public function isSubmitted(): bool
    {
        return $this->status !== EvenementStatus::Brouillon;
    }

    public function isAwaitingDecision(): bool
    {
        return in_array($this->status, [EvenementStatus::Deposee, EvenementStatus::EnExamen], true);
    }

    /** Archivable : autorisée, refusée, ou événement passé */
    public function isArchivable(): bool
    {
        return in_array($this->status, [EvenementStatus::Autorisee, EvenementStatus::Refusee], true)
            || $this->end_date->lt(today());
    }

    /** Au moins une étape a reçu un avis */
    public function hasAvis(): bool
    {
        return $this->etapes->contains(fn (Etape $etape) => $etape->result !== EtapeResult::EnAttente);
    }
}