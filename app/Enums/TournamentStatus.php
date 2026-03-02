<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum TournamentStatus: string implements HasLabel
{
    case Draft = 'draft';
    case RegistrationOpen = 'registration_open';
    case PoolsCreated = 'pools_created';
    case ScheduleSet = 'schedule_set';
    case InProgress = 'in_progress';
    case Completed = 'completed';

    public function getLabel(): string
    {
        return match ($this) {
            self::Draft => __('tournament.status.draft'),
            self::RegistrationOpen => __('tournament.status.registration_open'),
            self::PoolsCreated => __('tournament.status.pools_created'),
            self::ScheduleSet => __('tournament.status.schedule_set'),
            self::InProgress => __('tournament.status.in_progress'),
            self::Completed => __('tournament.status.completed'),
        };
    }
}
