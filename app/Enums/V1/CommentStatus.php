<?php

namespace App\Enums\V1;

enum CommentStatus : string
{
    case PENDING  = 'pending';
    case APPROVED = 'approved';
    case REGECTED = 'regected';

    // public static function values(): array
    // {
    //     return array_column(self::cases(), 'value');
    // }
}
