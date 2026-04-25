<?php

namespace App\Models;

use App\Enums\MessageType;
use App\Models\Concerns\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'chat_room_id',
        'sender_id',
        'body',
        'type',
        'read_by',
    ];

    protected function casts(): array
    {
        return [
            'type' => MessageType::class,
            'read_by' => 'array',
        ];
    }

    public function chatRoom(): BelongsTo
    {
        return $this->belongsTo(ChatRoom::class);
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
