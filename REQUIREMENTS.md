# Volleybal Toernooi Planner — Requirements

## Doel

Digitaliseren van het handmatige proces voor het plannen van volleybaltoernooien. Data bijhouden en het proces stroomlijnen.

## Kernfunctionaliteit

### Toernooi Beheer
- Beheerder maakt toernooi aan via Filament admin panel (`/beheer`) met top navigatie
- Nieuw toernooi: datum is het primaire veld, naam wordt automatisch ingevuld als "Toernooi van [dd-mm-jjjj]"
- Toernooi heeft: naam, datum, tijdstip, max aantal teams, notitieveld
- Wedstrijdinstellingen: wedstrijdduur, pauzetijd, aantal teams door per poule (standaard: 1)

### Niveaus
- Vrij in te stellen per toernooi (bijv. A/B/C, Recreant/Competitie)
- Teams worden gekoppeld aan een niveau

### Teams & Inschrijving
- Beheerder kan teams toevoegen via admin panel
- Teams kunnen zich aanmelden via een openbaar formulier (geen login nodig)
- Team bestaat uit: teamnaam, niveau, optioneel leden
- Max aantal teams wordt gehandhaafd

### Velden
- Velden aanmaken per toernooi
- Optioneel overnemen van een vorig toernooi

### Poules (Round-Robin)
- Poules aanmaken per toernooi
- Automatisch teams indelen in poules, gebalanceerd op basis van niveau (snake-draft)
- Handmatig schuiven mogelijk voordat de indeling definitief is
- Elk team speelt tegen elk ander team in de poule

### Automatische Wedstrijdplanning
- Systeem plant wedstrijden automatisch op tijdslots en velden
- Beheerder stelt wedstrijdduur + pauzetijd in
- Team speelt niet twee keer achter elkaar (rustmoment)
- Handmatig aanpassen mogelijk voordat het schema definitief is

### Score-invoer
- Invoer via unieke link per wedstrijd (QR-code)
- Iedereen met de link kan scores invoeren, geen authenticatie nodig
- Beheerder kan scores achteraf corrigeren/overschrijven
- Invoergeschiedenis (audit trail) wordt bijgehouden

### Puntentelling
- 3 punten voor winst, 0 voor verlies
- Bij gelijkstand: setverhouding, daarna puntverschil

### Finales
- Flexibel per toernooi: beheerder kiest hoeveel teams doorgaan uit elke poule
- Knock-out bracket wordt gegenereerd

### Toernooi Workflow
- Status: Concept → Inschrijving Open → Poules Ingedeeld → Schema Vastgesteld → Bezig → Afgerond
- Per status zijn specifieke acties beschikbaar

## Beheer
- Voorlopig één beheerder (alle users in Filament panel)
- Later eventueel meerdere rollen

## Toekomstig
- Dashboarding voor externe displays (scoreborden, schema's)

## Technische Keuzes
- Admin: Filament 5 panel (`/beheer`)
- Publieke pagina's: Livewire + Flux UI (geen auth)
- Database: SQLite
- Testing: Pest 4
