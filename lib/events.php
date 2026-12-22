<?php
declare(strict_types=1);

function bcn_tz(): DateTimeZone
{
    return new DateTimeZone(BCN_TIMEZONE);
}

function bcn_now(): DateTimeImmutable
{
    return new DateTimeImmutable('now', bcn_tz());
}

function bcn_load_store(): array
{
    static $store = null;
    if ($store !== null) {
        return $store;
    }
    $raw = file_get_contents(bcn_data_path());
    if ($raw === false) {
        throw new RuntimeException('Eventdaten konnten nicht geladen werden.');
    }
    $decoded = json_decode($raw, true);
    if (!is_array($decoded) || !isset($decoded['events']) || !is_array($decoded['events'])) {
        throw new RuntimeException('Eventdaten sind ungültig.');
    }
    $store = $decoded;
    return $store;
}

function bcn_venue(): array
{
    return bcn_load_store()['venue'];
}

function bcn_show_image(): array
{
    return bcn_load_store()['image'];
}

function bcn_organizers(): array
{
    return bcn_load_store()['organizers'] ?? [];
}

function bcn_parse_local(string $date, string $time): DateTimeImmutable
{
    $dt = DateTimeImmutable::createFromFormat('Y-m-d H:i', $date . ' ' . $time, bcn_tz());
    if (!$dt) {
        throw new RuntimeException('Ungültiges Datum: ' . $date . ' ' . $time);
    }
    return $dt;
}

function bcn_hydrate_event(array $event): array
{
    $start = bcn_parse_local($event['date'], $event['start']);
    $doors = bcn_parse_local($event['date'], $event['doors']);
    $end = bcn_parse_local($event['date'], $event['end']);
    $event['startAt'] = $start;
    $event['doorsAt'] = $doors;
    $event['endAt'] = $end;
    $event['startIso'] = $start->format('c');
    $event['doorsIso'] = $doors->format('c');
    $event['endIso'] = $end->format('c');
    $event['url'] = BCN_SITE_URL . '/termine/' . $event['slug'] . '/';
    $event['path'] = '/termine/' . $event['slug'] . '/';
    $status = $event['status'] ?? 'scheduled';
    $now = bcn_now();
    $event['isPast'] = $end <= $now || in_array($status, ['completed', 'cancelled'], true);
    $event['isUpcoming'] = !$event['isPast'] && $status !== 'cancelled';
    return $event;
}

function bcn_all_events(): array
{
    $events = array_map('bcn_hydrate_event', bcn_load_store()['events']);
    usort($events, static fn($a, $b) => $a['startAt'] <=> $b['startAt']);
    return $events;
}

function bcn_upcoming_events(): array
{
    return array_values(array_filter(bcn_all_events(), static fn($e) => $e['isUpcoming']));
}

function bcn_past_events(): array
{
    $past = array_values(array_filter(bcn_all_events(), static fn($e) => $e['isPast']));
    usort($past, static fn($a, $b) => $b['startAt'] <=> $a['startAt']);
    return $past;
}

function bcn_next_event(): ?array
{
    $upcoming = bcn_upcoming_events();
    return $upcoming[0] ?? null;
}

function bcn_event_by_slug(string $slug): ?array
{
    foreach (bcn_all_events() as $event) {
        if ($event['slug'] === $slug) {
            return $event;
        }
    }
    return null;
}

function bcn_event_status_schema(array $event): string
{
    return match ($event['status'] ?? 'scheduled') {
        'cancelled' => 'https://schema.org/EventCancelled',
        'postponed' => 'https://schema.org/EventPostponed',
        'rescheduled' => 'https://schema.org/EventRescheduled',
        default => 'https://schema.org/EventScheduled',
    };
}

function bcn_offer_availability(array $event): string
{
    if (($event['status'] ?? '') === 'cancelled' || !empty($event['isPast'])) {
        return 'https://schema.org/SoldOut';
    }
    if (!empty($event['soldOut'])) {
        return 'https://schema.org/SoldOut';
    }
    return 'https://schema.org/InStock';
}

function bcn_format_weekday_date(DateTimeImmutable $dt): string
{
    $days = ['Sonntag', 'Montag', 'Dienstag', 'Mittwoch', 'Donnerstag', 'Freitag', 'Samstag'];
    $months = [1 => 'Januar', 2 => 'Februar', 3 => 'März', 4 => 'April', 5 => 'Mai', 6 => 'Juni', 7 => 'Juli', 8 => 'August', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Dezember'];
    $weekday = $days[(int) $dt->format('w')];
    $month = $months[(int) $dt->format('n')];
    return $weekday . ', ' . $dt->format('d') . '. ' . $month . ' ' . $dt->format('Y');
}

function bcn_format_short_date(DateTimeImmutable $dt): string
{
    return $dt->format('d.m.Y');
}

function bcn_format_time(DateTimeImmutable $dt): string
{
    return $dt->format('H:i');
}

function bcn_price_label(?float $price): string
{
    if ($price === null) {
        return '';
    }
    $formatted = fmod($price, 1.0) === 0.0
        ? (string) (int) $price
        : number_format($price, 2, ',', '.');
    return 'ab ' . $formatted . ' €';
}

function bcn_min_upcoming_price(): ?float
{
    $prices = [];
    foreach (bcn_upcoming_events() as $event) {
        if (isset($event['minPrice'])) {
            $prices[] = (float) $event['minPrice'];
        }
    }
    return $prices ? min($prices) : null;
}

function bcn_event_intro(array $event): string
{
    $date = bcn_format_weekday_date($event['startAt']);
    $short = bcn_format_short_date($event['startAt']);
    if (!empty($event['isPast'])) {
        return 'Die Backstage Comedy Night am ' . $date . ' hat im Backstage München stattgefunden. Einlass war um ' . bcn_format_time($event['doorsAt']) . ' Uhr, Showbeginn um ' . bcn_format_time($event['startAt']) . ' Uhr.';
    }
    return 'Am ' . $date . ' spielt die Backstage Comedy Night im Backstage München. Die Show am ' . $short . ' ist eine kuratierte Mixed Night mit mehreren Stand-up-Comedians, Einlass um ' . bcn_format_time($event['doorsAt']) . ' Uhr und Beginn um ' . bcn_format_time($event['startAt']) . ' Uhr.';
}

function bcn_gallery_items(): array
{
    $path = dirname(__DIR__) . '/data/gallery.json';
    $raw = is_file($path) ? file_get_contents($path) : false;
    $items = $raw ? json_decode($raw, true) : null;
    return is_array($items) ? $items : [];
}

function bcn_public_event(array $event): array
{
    return [
        'id' => $event['id'],
        'name' => $event['name'],
        'start' => $event['startIso'],
        'doors' => $event['doorsIso'],
        'end' => $event['endIso'],
        'soldOut' => (bool) $event['soldOut'],
        'cancelled' => ($event['status'] ?? '') === 'cancelled',
        'status' => $event['status'] ?? 'scheduled',
        'minPrice' => $event['minPrice'] ?? null,
        'ticketUrl' => $event['ticketUrl'] ?? null,
        'image' => BCN_SITE_URL . bcn_show_image()['srcSmall'],
        'slug' => $event['slug'],
    ];
}
