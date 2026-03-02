<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum MatchStatus: string implements HasLabel
{
    case Scheduled = 'scheduled';
    case InProgress = 'in_progress';
    case Completed = 'completed';

    public function getLabel(): string
    {
        return match ($this) {
            self::Scheduled => __('tournament.match_status.scheduled'),
            self::InProgress => __('tournament.match_status.in_progress'),
            self::Completed => __('tournament.match_status.completed'),
        };
    }
}
