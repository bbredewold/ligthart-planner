<?php

namespace App\Services;

use App\Enums\MatchRound;
use App\Enums\MatchStatus;
use App\Models\Pool;
use App\Models\Tournament;
use Illuminate\Support\Collection;

class PoolService
{
    /**
     * Generate pools for a tournament.
     *
     * @return Collection<int, Pool>
     */
    public function generatePools(Tournament $tournament, int $numberOfPools): Collection
    {
        $pools = collect();

        for ($i = 0; $i < $numberOfPools; $i++) {
            $pools->push($tournament->pools()->create([
                'name' => __('tournament.pool_name_prefix').' '.chr(65 + $i),
                'sort_order' => $i,
            ]));
        }

        return $pools;
    }

    /**
     * Auto-assign teams to pools using snake-draft, balanced by level.
     *
     * Teams are grouped by level, then distributed across pools in a
     * snake pattern: pool 1→2→3→...→N, then N→...→3→2→1, repeat.
     * This ensures balanced distribution of skill levels across pools.
     */
    public function autoAssignTeams(Tournament $tournament): void
    {
        $pools = $tournament->pools()->orderBy('sort_order')->get();

        if ($pools->isEmpty()) {
            return;
        }

        // Detach all current team assignments
        foreach ($pools as $pool) {
            $pool->teams()->detach();
        }

        // Group teams by level, with null-level teams at the end
        $teamsByLevel = $tournament->teams()
            ->orderBy('tournament_level_id')
            ->get()
            ->groupBy(fn ($team) => $team->tournament_level_id ?? 'none');

        // Flatten into a single ordered list: all teams from level 1, then level 2, etc.
        $orderedTeams = collect();
        foreach ($teamsByLevel as $teams) {
            $orderedTeams = $orderedTeams->merge($teams->shuffle());
        }

        // Snake-draft: assign teams to pools
        $poolCount = $pools->count();
        $poolIndex = 0;
        $direction = 1; // 1 = forward, -1 = backward

        foreach ($orderedTeams as $team) {
            $pools[$poolIndex]->teams()->attach($team->id);

            $nextIndex = $poolIndex + $direction;

            if ($nextIndex >= $poolCount || $nextIndex < 0) {
                // Reverse direction (snake)
                $direction *= -1;
            } else {
                $poolIndex = $nextIndex;
            }
        }
    }

    /**
     * Generate round-robin matches for a single pool.
     * Every team plays against every other team exactly once.
     */
    public function generateRoundRobinMatches(Pool $pool): void
    {
        $teams = $pool->teams()->orderBy('pool_team.id')->get();
        $tournament = $pool->tournament;
        $matchNumber = $tournament->matches()
            ->where('round', MatchRound::Pool)
            ->max('match_number') ?? 0;

        for ($i = 0; $i < $teams->count(); $i++) {
            for ($j = $i + 1; $j < $teams->count(); $j++) {
                $matchNumber++;

                $tournament->matches()->create([
                    'pool_id' => $pool->id,
                    'home_team_id' => $teams[$i]->id,
                    'away_team_id' => $teams[$j]->id,
                    'round' => MatchRound::Pool,
                    'match_number' => $matchNumber,
                    'status' => MatchStatus::Scheduled,
                ]);
            }
        }
    }

    /**
     * Generate round-robin matches for all pools in a tournament.
     */
    public function generateAllRoundRobinMatches(Tournament $tournament): void
    {
        // Remove existing pool matches
        $tournament->matches()->where('round', MatchRound::Pool)->delete();

        foreach ($tournament->pools as $pool) {
            $this->generateRoundRobinMatches($pool);
        }
    }
}
