<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum MatchRound: string implements HasLabel
{
    case Pool = 'pool';
    case QuarterFinal = 'quarter_final';
    case SemiFinal = 'semi_final';
    case ThirdPlace = 'third_place';
    case GrandFinal = 'grand_final';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pool => __('tournament.match_round.pool'),
            self::QuarterFinal => __('tournament.match_round.quarter_final'),
            self::SemiFinal => __('tournament.match_round.semi_final'),
            self::ThirdPlace => __('tournament.match_round.third_place'),
            self::GrandFinal => __('tournament.match_round.grand_final'),
        };
    }
}
