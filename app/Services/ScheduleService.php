<?php

namespace App\Services;

use App\Enums\MatchRound;
use App\Enums\MatchStatus;
use App\Models\Tournament;
use App\Models\TournamentMatch;
use Illuminate\Support\Collection;

class ScheduleService
{
    /**
     * Generate a schedule for all unscheduled pool matches.
     *
     * Uses a greedy slot-filling algorithm: for each time slot, fill all available
     * courts. Matches are interleaved by pool to spread pool games across slots.
     * A team cannot play in consecutive time slots (back-to-back prevention).
     */
    public function generateSchedule(Tournament $tournament): int
    {
        $courts = $tournament->courts()->orderBy('sort_order')->get();

        if ($courts->isEmpty()) {
            return 0;
        }

        $unscheduledMatches = $tournament->matches()
            ->where('round', MatchRound::Pool)
            ->where('status', MatchStatus::Scheduled)
            ->whereNull('scheduled_at')
            ->with(['homeTeam', 'awayTeam', 'pool'])
            ->get();

        if ($unscheduledMatches->isEmpty()) {
            return 0;
        }

        // Interleave matches by pool for balanced distribution
        $matchQueue = $this->interleaveByPool($unscheduledMatches);

        $courtCount = $courts->count();
        $slotIndex = 0;
        $teamLastSlot = []; // teamId => last slot index played
        $scheduledCount = 0;

        while ($matchQueue->isNotEmpty()) {
            $courtsFilledThisSlot = 0;
            $skippedMatches = collect();

            for ($courtIndex = 0; $courtIndex < $courtCount && $matchQueue->isNotEmpty(); $courtIndex++) {
                $placed = false;

                // Try to find an eligible match for this court in this slot
                $remaining = collect();

                while ($matchQueue->isNotEmpty()) {
                    $match = $matchQueue->shift();

                    if ($this->isTeamEligible($match, $slotIndex, $teamLastSlot)) {
                        // Place this match
                        $match->update([
                            'court_id' => $courts[$courtIndex]->id,
                            'scheduled_at' => $this->calculateSlotTime($tournament, $slotIndex),
                        ]);

                        $teamLastSlot[$match->home_team_id] = $slotIndex;
                        $teamLastSlot[$match->away_team_id] = $slotIndex;
                        $scheduledCount++;
                        $courtsFilledThisSlot++;
                        $placed = true;

                        // Put back any remaining matches we skipped over
                        $matchQueue = $remaining->merge($matchQueue);

                        break;
                    }

                    $remaining->push($match);
                }

                if (! $placed) {
                    // No eligible match found for this court; restore queue
                    $matchQueue = $remaining->merge($matchQueue);

                    break;
                }
            }

            if ($courtsFilledThisSlot === 0) {
                // No matches could be placed in this slot - advance to next slot
                // This can happen when all remaining matches involve teams that just played
                $slotIndex++;

                // Safety valve: prevent infinite loops
                if ($slotIndex > $unscheduledMatches->count() * 2) {
                    break;
                }
            } else {
                $slotIndex++;
            }
        }

        // Renumber all pool matches chronologically
        $this->renumberMatches($tournament);

        return $scheduledCount;
    }

    /**
     * Clear the schedule for all Scheduled pool matches.
     * Does not affect InProgress or Completed matches.
     */
    public function clearSchedule(Tournament $tournament): int
    {
        return $tournament->matches()
            ->where('round', MatchRound::Pool)
            ->where('status', MatchStatus::Scheduled)
            ->whereNotNull('scheduled_at')
            ->update([
                'scheduled_at' => null,
                'court_id' => null,
            ]);
    }

    /**
     * Validate the current schedule.
     *
     * @return array{valid: bool, errors: list<string>}
     */
    public function validateSchedule(Tournament $tournament): array
    {
        $errors = [];

        $matches = $tournament->matches()
            ->where('round', MatchRound::Pool)
            ->with(['court', 'homeTeam', 'awayTeam'])
            ->get();

        if ($matches->isEmpty()) {
            return ['valid' => true, 'errors' => []];
        }

        // Check 1: All matches should be scheduled
        $unscheduled = $matches->filter(fn (TournamentMatch $m) => $m->scheduled_at === null);
        if ($unscheduled->isNotEmpty()) {
            $errors[] = __('tournament.validation.unscheduled_matches', ['count' => $unscheduled->count()]);
        }

        $scheduledMatches = $matches->filter(fn (TournamentMatch $m) => $m->scheduled_at !== null && $m->court_id !== null);

        // Check 2: No double bookings (same court + same time)
        $courtTimeSlots = [];
        foreach ($scheduledMatches as $match) {
            $key = $match->court_id.'-'.$match->scheduled_at->format('Y-m-d H:i');
            if (isset($courtTimeSlots[$key])) {
                $errors[] = __('tournament.validation.double_booking', [
                    'court' => $match->court->name ?? $match->court_id,
                    'time' => $match->scheduled_at->format('H:i'),
                ]);
            }
            $courtTimeSlots[$key] = true;
        }

        // Check 3: No back-to-back for teams
        $slotDuration = $tournament->match_duration_minutes + $tournament->break_duration_minutes;
        $teamSchedule = [];

        foreach ($scheduledMatches->sortBy('scheduled_at') as $match) {
            foreach ([$match->home_team_id, $match->away_team_id] as $teamId) {
                if (isset($teamSchedule[$teamId])) {
                    $gap = abs($match->scheduled_at->diffInMinutes($teamSchedule[$teamId]));
                    if ($gap < $slotDuration * 2) {
                        $teamName = $teamId === $match->home_team_id
                            ? ($match->homeTeam->name ?? $teamId)
                            : ($match->awayTeam->name ?? $teamId);
                        $errors[] = __('tournament.validation.back_to_back', [
                            'team' => $teamName,
                            'time' => $match->scheduled_at->format('H:i'),
                        ]);
                    }
                }
                $teamSchedule[$teamId] = $match->scheduled_at;
            }
        }

        // Check 4: Courts belong to this tournament
        $tournamentCourtIds = $tournament->courts()->pluck('id')->toArray();
        foreach ($scheduledMatches as $match) {
            if (! in_array($match->court_id, $tournamentCourtIds)) {
                $errors[] = __('tournament.validation.invalid_court', [
                    'court' => $match->court_id,
                ]);
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }

    /**
     * Interleave matches by pool for balanced distribution across time slots.
     * Picks one match from each pool in round-robin order.
     *
     * @return Collection<int, TournamentMatch>
     */
    private function interleaveByPool(Collection $matches): Collection
    {
        $byPool = $matches->groupBy('pool_id');
        $result = collect();
        $queues = $byPool->map(fn (Collection $poolMatches) => $poolMatches->values());

        $maxLength = $queues->max(fn (Collection $q) => $q->count());

        for ($i = 0; $i < $maxLength; $i++) {
            foreach ($queues as $poolMatches) {
                if (isset($poolMatches[$i])) {
                    $result->push($poolMatches[$i]);
                }
            }
        }

        return $result;
    }

    /**
     * Check if both teams in a match are eligible for a given slot.
     * A team is eligible if it did not play in the immediately preceding slot.
     *
     * @param  array<int, int>  $teamLastSlot
     */
    private function isTeamEligible(TournamentMatch $match, int $slotIndex, array $teamLastSlot): bool
    {
        foreach ([$match->home_team_id, $match->away_team_id] as $teamId) {
            if (isset($teamLastSlot[$teamId]) && $teamLastSlot[$teamId] === $slotIndex - 1) {
                return false;
            }
        }

        return true;
    }

    /**
     * Calculate the scheduled datetime for a given slot index.
     */
    private function calculateSlotTime(Tournament $tournament, int $slotIndex): \Carbon\CarbonInterface
    {
        $slotDuration = $tournament->match_duration_minutes + $tournament->break_duration_minutes;

        return $tournament->date
            ->copy()
            ->setTimeFromTimeString($tournament->start_time)
            ->addMinutes($slotIndex * $slotDuration);
    }

    /**
     * Renumber all pool matches chronologically by scheduled_at, then court.
     */
    private function renumberMatches(Tournament $tournament): void
    {
        $matches = $tournament->matches()
            ->where('round', MatchRound::Pool)
            ->orderBy('scheduled_at')
            ->orderBy('court_id')
            ->get();

        $number = 1;
        foreach ($matches as $match) {
            if ($match->match_number !== $number) {
                $match->update(['match_number' => $number]);
            }
            $number++;
        }
    }
}
