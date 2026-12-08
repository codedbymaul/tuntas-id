<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'title',
        'deadline',
        'energy_level',
        'is_completed',
        'notes',
        'reference_link',
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'is_completed' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function subtasks(): HasMany
    {
        return $this->hasMany(Subtask::class);
    }

    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('deadline', today());
    }

    public function scopeThisWeek(Builder $query): Builder
    {
        return $query->whereBetween('deadline', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopePanicMode(Builder $query): Builder
    {
        return $query->where('is_completed', false)
                     ->whereNotNull('deadline')
                     ->where('deadline', '<=', now()->addHours(48));
    }

    public function scopeByEnergy(Builder $query, ?string $energy): Builder
    {
        if (in_array($energy, ['ringan', 'sedang', 'berat'])) {
            return $query->where('energy_level', $energy);
        }
        return $query;
    }
}