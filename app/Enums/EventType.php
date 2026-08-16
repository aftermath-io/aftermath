<?php

namespace App\Enums;

enum EventType: string
{
    case Exception = 'exception';
    case Log = 'log';

    public static function values(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
