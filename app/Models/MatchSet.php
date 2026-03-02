<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchSet extends Model
{
    /** @use HasFactory<\Database\Factories\MatchSetFactory> */
    use HasFactory;

    protected $fillable = [
        'tournament_match_id',
        'set_number',
        'home_score',
        'away_score',
    ];

    protected function casts(): array
    {
        return [
            'set_number' => 'integer',
            'home_score' => 'integer',
            'away_score' => 'integer',
        ];
    }

    public function match(): BelongsTo
    {
        return $this->belongsTo(TournamentMatch::class, 'tournament_match_id');
    }
}
