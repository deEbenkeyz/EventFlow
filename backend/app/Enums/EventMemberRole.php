<?php

namespace App\Enums;

enum EventMemberRole: string
{
    case Admin = 'admin';
    case Facilitator = 'facilitator';
    case SupportStaff = 'support_staff';
    case Viewer = 'viewer';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
