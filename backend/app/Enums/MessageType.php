<?php

namespace App\Enums;

enum MessageType: string
{
    case Text = 'text';
    case Announcement = 'announcement';
    case System = 'system';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
