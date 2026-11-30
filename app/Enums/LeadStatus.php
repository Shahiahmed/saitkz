<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

/**
 * Жизненный цикл заявки. Четыре состояния, а не воронка продаж: это не CRM,
 * а входящий ящик. Менеджеру нужно видеть, что ещё никто не трогал (new),
 * что в работе, и закрыть заявку с результатом.
 */
enum LeadStatus: string implements HasColor, HasLabel
{
    case New = 'new';
    case InProgress = 'in_progress';
    case Done = 'done';
    case Rejected = 'rejected';

    public function getLabel(): string
    {
        return match ($this) {
            self::New => 'Новая',
            self::InProgress => 'В работе',
            self::Done => 'Договорились',
            self::Rejected => 'Отказ / спам',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::New => 'warning',
            self::InProgress => 'info',
            self::Done => 'success',
            self::Rejected => 'gray',
        };
    }
}
