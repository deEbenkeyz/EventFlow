<?php

namespace App\Models;

use App\Enums\ActivityStatus;
use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'session_id',
        'title',
        'description',
        'expected_outcomes',
        'duration_minutes',
        'start_time',
        'end_time',
        'sort_order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => ActivityStatus::class,
        ];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(EventSession::class, 'session_id');
    }

    public function facilitators(): HasMany
    {
        return $this->hasMany(ActivityFacilitator::class)->orderBy('created_at');
    }
}
