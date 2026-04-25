<?php

namespace App\Models;

use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventSession extends Model
{
    use HasFactory, HasUuid;

    protected $table = 'sessions';

    protected $fillable = [
        'event_day_id',
        'name',
        'start_time',
        'end_time',
        'sort_order',
    ];

    public function eventDay(): BelongsTo
    {
        return $this->belongsTo(EventDay::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class, 'session_id')->orderBy('sort_order');
    }
}
