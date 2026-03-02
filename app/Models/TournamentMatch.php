<?php

namespace App\Models;

use App\Enums\MatchRound;
use App\Enums\MatchStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class TournamentMatch extends Model
{
    /** @use HasFactory<\Database\Factories\TournamentMatchFactory> */
    use HasFactory;

    protected $fillable = [
        'tournament_id',
        'pool_id',
        'court_id',
        'home_team_id',
        'away_team_id',
        'scheduled_at',
        'round',
        'match_number',
        'status',
        'winner_team_id',
        'score_token',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'match_number' => 'integer',
            'round' => MatchRound::class,
            'status' => MatchStatus::class,
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (TournamentMatch $match) {
            if (empty($match->score_token)) {
                $match->score_token = Str::uuid()->toString();
            }
        });
    }

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function pool(): BelongsTo
    {
        return $this->belongsTo(Pool::class);
    }

    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }

    public function homeTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function awayTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }

    public function winner(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'winner_team_id');
    }

    public function sets(): HasMany
    {
        return $this->hasMany(MatchSet::class)->orderBy('set_number');
    }

    public function scoreEntries(): HasMany
    {
        return $this->hasMany(ScoreEntry::class);
    }
}
