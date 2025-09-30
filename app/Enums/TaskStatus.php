<?php

declare(strict_types=1);

namespace App\Enums;

enum TaskStatus: string
{
    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Done = 'done';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Чернетка',
            self::InProgress => 'В роботі',
            self::Done => 'Готово',
        };
    }

    public function twBadge(): string
    {
        return match ($this) {
            self::Pending => 'bg-gray-100 text-gray-800 border border-gray-200',
            self::InProgress => 'bg-blue-100 text-blue-800 border border-blue-200',
            self::Done => 'bg-green-100 text-green-800 border border-green-200',
        };
    }
}
