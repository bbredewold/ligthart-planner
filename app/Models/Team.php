<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    /** @use HasFactory<\Database\Factories\TeamFactory> */
    use HasFactory;

    protected $fillable = [
        'tournament_id',
        'tournament_level_id',
        'name',
        'contact_name',
        'contact_email',
        'contact_phone',
    ];

    public function tournament(): BelongsTo
    {
        return $this->belongsTo(Tournament::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(TournamentLevel::class, 'tournament_level_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(TeamMember::class);
    }

    public function pools(): BelongsToMany
    {
        return $this->belongsToMany(Pool::class)->withTimestamps();
    }
}
