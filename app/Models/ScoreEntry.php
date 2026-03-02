<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScoreEntry extends Model
{
    /** @use HasFactory<\Database\Factories\ScoreEntryFactory> */
    use HasFactory;

    protected $fillable = [
        'tournament_match_id',
        'set_number',
        'home_score',
        'away_score',
        'entered_by_ip',
        'entered_at',
    ];

    protected function casts(): array
    {
        return [
            'set_number' => 'integer',
            'home_score' => 'integer',
            'away_score' => 'integer',
            'entered_at' => 'datetime',
        ];
    }

    public function match(): BelongsTo
    {
        return $this->belongsTo(TournamentMatch::class, 'tournament_match_id');
    }
}
