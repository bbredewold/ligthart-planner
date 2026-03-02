<?php

return [

    // Resource
    'resource.navigation_label' => 'Tournaments',
    'resource.model_label' => 'Tournament',
    'resource.plural_model_label' => 'Tournaments',

    // Sections
    'section.info' => 'Tournament Information',
    'section.match_settings' => 'Match Settings',

    // Fields
    'field.name' => 'Name',
    'field.date' => 'Date',
    'field.start_time' => 'Start Time',
    'field.max_teams' => 'Max. Teams',
    'field.description' => 'Description',
    'field.notes' => 'Notes',
    'field.match_duration' => 'Match Duration (min)',
    'field.match_duration_short' => 'Match Duration',
    'field.break_duration' => 'Break Duration (min)',
    'field.break_duration_short' => 'Break Duration',
    'field.teams_advancing' => 'Teams Advancing per Pool',
    'field.status' => 'Status',
    'field.teams_count' => 'Registered Teams',
    'field.team_name' => 'Team Name',
    'field.level' => 'Level',
    'field.contact_name' => 'Contact Person',
    'field.email' => 'Email',
    'field.phone' => 'Phone',
    'field.members' => 'Team Members',
    'field.member_name' => 'Name',
    'field.contact' => 'Contact',
    'field.member_count' => 'Members',
    'field.teams' => 'Teams',
    'field.matches' => 'Matches',
    'field.team_assignment' => 'Team Assignment',
    'field.number_of_pools' => 'Number of Pools',
    'field.source_tournament' => 'Source Tournament',
    'field.match_number' => 'No.',
    'field.pool' => 'Pool',
    'field.home_team' => 'Home',
    'field.away_team' => 'Away',
    'field.court' => 'Court',
    'field.scheduled_at' => 'Time',

    // Pages
    'page.overview' => 'Overview',
    'page.edit' => 'Edit',
    'page.levels' => 'Levels',
    'page.courts' => 'Courts',
    'page.teams' => 'Teams',
    'page.pools' => 'Pools',
    'page.schedule' => 'Schedule',

    // Actions
    'action.add_level' => 'Add Level',
    'action.add_court' => 'Add Court',
    'action.add_team' => 'Add Team',
    'action.add_pool' => 'Add Pool',
    'action.copy_from_tournament' => 'Copy from Tournament',
    'action.generate_pools' => 'Generate Pools',
    'action.assign_teams' => 'Assign Teams',
    'action.generate_matches' => 'Generate Matches',
    'action.generate_schedule' => 'Generate Schedule',
    'action.clear_schedule' => 'Clear Schedule',

    // Modal descriptions
    'modal.generate_pools' => 'This will remove existing pools and their matches.',
    'modal.assign_teams' => 'Teams will be distributed across pools via snake-draft, balanced by level.',
    'modal.generate_matches' => 'This will generate round-robin matches for all pools. Existing pool matches will be removed.',
    'modal.generate_schedule' => 'This will schedule all matches across available courts and time slots. Existing scheduling will be overwritten.',
    'modal.clear_schedule' => 'This will clear the schedule of all scheduled matches (time and court). Matches that are in progress or completed will not be affected.',

    // Notifications
    'notification.pools_created' => ':count pools created',
    'notification.teams_assigned' => 'Teams assigned to pools',
    'notification.matches_created' => ':count matches created',
    'notification.max_teams_reached' => 'Maximum number of teams reached',
    'notification.max_teams_body' => 'This tournament has a maximum of :max teams.',
    'notification.schedule_created' => ':count matches scheduled',
    'notification.schedule_cleared' => 'Schedule cleared',
    'notification.no_courts' => 'No courts configured',
    'notification.no_matches' => 'No matches to schedule',

    // Auto-generated name
    'auto_name_prefix' => 'Tournament of ',

    // Pool name prefix
    'pool_name_prefix' => 'Pool',

    // Enum: TournamentStatus
    'status.draft' => 'Draft',
    'status.registration_open' => 'Registration Open',
    'status.pools_created' => 'Pools Created',
    'status.schedule_set' => 'Schedule Set',
    'status.in_progress' => 'In Progress',
    'status.completed' => 'Completed',

    // Enum: MatchStatus
    'match_status.scheduled' => 'Scheduled',
    'match_status.in_progress' => 'In Progress',
    'match_status.completed' => 'Completed',

    // Enum: MatchRound
    'match_round.pool' => 'Pool',
    'match_round.quarter_final' => 'Quarter Final',
    'match_round.semi_final' => 'Semi Final',
    'match_round.third_place' => 'Third Place',
    'match_round.grand_final' => 'Final',

    // Validation (schedule)
    'validation.unscheduled_matches' => ':count matches are not scheduled',
    'validation.double_booking' => 'Double booking on :court at :time',
    'validation.back_to_back' => ':team plays back-to-back at :time',
    'validation.invalid_court' => 'Court :court does not belong to this tournament',
];
