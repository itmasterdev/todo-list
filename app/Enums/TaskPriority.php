<?php

declare(strict_types=1);

namespace App\Enums;

enum TaskPriority: string
{
    case Low = 'low';
    case Medium = 'medium';
    case High = 'high';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match ($this) {
            self::Low => 'Низький',
            self::Medium => 'Середній',
            self::High => 'Високий',
        };
    }

    public function twBadge(): string
    {
        return match ($this) {
            self::Low => 'bg-gray-100 text-gray-800 border border-gray-200',
            self::Medium => 'bg-amber-100 text-amber-800 border border-amber-200',
            self::High => 'bg-red-100 text-red-800 border border-red-200',
        };
    }
}
