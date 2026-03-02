<?php

namespace App\Models;

use App\Enums\TournamentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Tournament extends Model
{
    /** @use HasFactory<\Database\Factories\TournamentFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'date',
        'start_time',
        'max_teams',
        'match_duration_minutes',
        'break_duration_minutes',
        'teams_advancing_per_pool',
        'status',
        'registration_token',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'max_teams' => 'integer',
            'match_duration_minutes' => 'integer',
            'break_duration_minutes' => 'integer',
            'teams_advancing_per_pool' => 'integer',
            'status' => TournamentStatus::class,
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Tournament $tournament) {
            if (empty($tournament->slug)) {
                $tournament->slug = Str::slug($tournament->name);
            }

            if (empty($tournament->registration_token)) {
                $tournament->registration_token = Str::uuid()->toString();
            }
        });
    }

    public function levels(): HasMany
    {
        return $this->hasMany(TournamentLevel::class)->orderBy('sort_order');
    }

    public function courts(): HasMany
    {
        return $this->hasMany(Court::class)->orderBy('sort_order');
    }

    public function teams(): HasMany
    {
        return $this->hasMany(Team::class);
    }

    public function pools(): HasMany
    {
        return $this->hasMany(Pool::class)->orderBy('sort_order');
    }

    public function matches(): HasMany
    {
        return $this->hasMany(TournamentMatch::class);
    }
}
