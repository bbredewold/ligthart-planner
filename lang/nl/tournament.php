<?php

return [

    // Resource
    'resource.navigation_label' => 'Toernooien',
    'resource.model_label' => 'Toernooi',
    'resource.plural_model_label' => 'Toernooien',

    // Sections
    'section.info' => 'Toernooi Informatie',
    'section.match_settings' => 'Wedstrijd Instellingen',

    // Fields
    'field.name' => 'Naam',
    'field.date' => 'Datum',
    'field.start_time' => 'Starttijd',
    'field.max_teams' => 'Max. Teams',
    'field.description' => 'Beschrijving',
    'field.notes' => 'Notities',
    'field.match_duration' => 'Wedstrijdduur (min)',
    'field.match_duration_short' => 'Wedstrijdduur',
    'field.break_duration' => 'Pauze (min)',
    'field.break_duration_short' => 'Pauze',
    'field.teams_advancing' => 'Teams door per poule',
    'field.status' => 'Status',
    'field.teams_count' => 'Ingeschreven Teams',
    'field.team_name' => 'Teamnaam',
    'field.level' => 'Niveau',
    'field.contact_name' => 'Contactpersoon',
    'field.email' => 'E-mail',
    'field.phone' => 'Telefoon',
    'field.members' => 'Teamleden',
    'field.member_name' => 'Naam',
    'field.contact' => 'Contact',
    'field.member_count' => 'Leden',
    'field.teams' => 'Teams',
    'field.matches' => 'Wedstrijden',
    'field.team_assignment' => 'Team Indeling',
    'field.number_of_pools' => 'Aantal Poules',
    'field.source_tournament' => 'Bron Toernooi',
    'field.match_number' => 'Nr.',
    'field.pool' => 'Poule',
    'field.home_team' => 'Thuis',
    'field.away_team' => 'Uit',
    'field.court' => 'Veld',
    'field.scheduled_at' => 'Tijdstip',

    // Pages
    'page.overview' => 'Overzicht',
    'page.edit' => 'Bewerken',
    'page.levels' => 'Niveaus',
    'page.courts' => 'Velden',
    'page.teams' => 'Teams',
    'page.pools' => 'Poules',
    'page.schedule' => 'Schema',

    // Actions
    'action.add_level' => 'Niveau Toevoegen',
    'action.add_court' => 'Veld Toevoegen',
    'action.add_team' => 'Team Toevoegen',
    'action.add_pool' => 'Poule Toevoegen',
    'action.copy_from_tournament' => 'Kopieer van Toernooi',
    'action.generate_pools' => 'Genereer Poules',
    'action.assign_teams' => 'Verdeel Teams',
    'action.generate_matches' => 'Genereer Wedstrijden',
    'action.generate_schedule' => 'Genereer Schema',
    'action.clear_schedule' => 'Wis Schema',

    // Modal descriptions
    'modal.generate_pools' => 'Dit verwijdert bestaande poules en hun wedstrijden.',
    'modal.assign_teams' => 'Teams worden via snake-draft verdeeld over de poules, gebalanceerd op niveau.',
    'modal.generate_matches' => 'Dit genereert round-robin wedstrijden voor alle poules. Bestaande poulewedstrijden worden verwijderd.',
    'modal.generate_schedule' => 'Dit plant alle wedstrijden in op beschikbare velden en tijdslots. Bestaande planning wordt overschreven.',
    'modal.clear_schedule' => 'Dit wist de planning van alle geplande wedstrijden (tijdstip en veld). Wedstrijden die al bezig of afgerond zijn worden niet gewijzigd.',

    // Notifications
    'notification.pools_created' => ':count poules aangemaakt',
    'notification.teams_assigned' => 'Teams verdeeld over poules',
    'notification.matches_created' => ':count wedstrijden aangemaakt',
    'notification.max_teams_reached' => 'Maximum aantal teams bereikt',
    'notification.max_teams_body' => 'Dit toernooi heeft een maximum van :max teams.',
    'notification.schedule_created' => ':count wedstrijden ingepland',
    'notification.schedule_cleared' => 'Schema gewist',
    'notification.no_courts' => 'Geen velden geconfigureerd',
    'notification.no_matches' => 'Geen wedstrijden om in te plannen',

    // Auto-generated name
    'auto_name_prefix' => 'Toernooi van ',

    // Pool name prefix
    'pool_name_prefix' => 'Poule',

    // Enum: TournamentStatus
    'status.draft' => 'Concept',
    'status.registration_open' => 'Inschrijving Open',
    'status.pools_created' => 'Poules Ingedeeld',
    'status.schedule_set' => 'Schema Vastgesteld',
    'status.in_progress' => 'Bezig',
    'status.completed' => 'Afgerond',

    // Enum: MatchStatus
    'match_status.scheduled' => 'Gepland',
    'match_status.in_progress' => 'Bezig',
    'match_status.completed' => 'Afgerond',

    // Enum: MatchRound
    'match_round.pool' => 'Poule',
    'match_round.quarter_final' => 'Kwartfinale',
    'match_round.semi_final' => 'Halve Finale',
    'match_round.third_place' => 'Troostfinale',
    'match_round.grand_final' => 'Finale',

    // Validation (schedule)
    'validation.unscheduled_matches' => ':count wedstrijden zijn niet ingepland',
    'validation.double_booking' => 'Dubbele boeking op :court om :time',
    'validation.back_to_back' => ':team speelt back-to-back om :time',
    'validation.invalid_court' => 'Veld :court hoort niet bij dit toernooi',
];
