<?php
declare(strict_types=1);

function bcn_json_ld(array $data): string
{
    return '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
}

function bcn_place_schema(): array
{
    $venue = bcn_venue();
    return [
        '@type' => 'Place',
        '@id' => BCN_SITE_URL . '/backstage-muenchen-comedy/#venue',
        'name' => $venue['name'],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $venue['streetAddress'],
            'addressLocality' => $venue['addressLocality'],
            'postalCode' => $venue['postalCode'],
            'addressCountry' => $venue['addressCountry'],
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => $venue['latitude'],
            'longitude' => $venue['longitude'],
        ],
    ];
}

function bcn_organization_schema(): array
{
    return [
        '@type' => 'Organization',
        '@id' => BCN_SITE_URL . '/#organization',
        'name' => BCN_ORG_NAME,
        'alternateName' => BCN_SITE_NAME,
        'url' => BCN_SITE_URL . '/',
        'email' => BCN_EMAIL,
        'logo' => BCN_SITE_URL . '/assets/logo.png',
        'image' => BCN_SITE_URL . '/assets/og-image.jpg',
        'sameAs' => [BCN_INSTAGRAM],
        'founder' => array_map(static function (array $person): array {
            return [
                '@type' => 'Person',
                'name' => $person['name'],
                'jobTitle' => $person['role'],
                'sameAs' => $person['instagram'],
            ];
        }, bcn_organizers()),
    ];
}

function bcn_website_schema(): array
{
    return [
        '@type' => 'WebSite',
        '@id' => BCN_SITE_URL . '/#website',
        'name' => BCN_SITE_NAME,
        'url' => BCN_SITE_URL . '/',
        'inLanguage' => 'de',
        'publisher' => ['@id' => BCN_SITE_URL . '/#organization'],
        'description' => 'Monatliche Stand-up Comedy Show im Backstage München',
    ];
}

function bcn_event_series_schema(): array
{
    return [
        '@type' => 'EventSeries',
        '@id' => BCN_SITE_URL . '/#eventseries',
        'name' => 'Backstage Comedy Night München',
        'description' => 'Monatliche Stand-up Comedy Show im Backstage München mit mehreren Comedians und wechselndem Line-up.',
        'url' => BCN_SITE_URL . '/',
        'location' => bcn_place_schema(),
        'organizer' => ['@id' => BCN_SITE_URL . '/#organization'],
        'typicalAgeRange' => '18-',
        'inLanguage' => 'de',
        'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
    ];
}

function bcn_event_schema(array $event): array
{
    $image = bcn_show_image();
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Event',
        'additionalType' => 'https://schema.org/ComedyEvent',
        'name' => $event['name'],
        'description' => $event['summary'] . ' Einlass ' . bcn_format_time($event['doorsAt']) . ' Uhr, Beginn ' . bcn_format_time($event['startAt']) . ' Uhr.',
        'startDate' => $event['startIso'],
        'doorTime' => $event['doorsIso'],
        'endDate' => $event['endIso'],
        'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
        'eventStatus' => bcn_event_status_schema($event),
        'inLanguage' => 'de',
        'image' => BCN_SITE_URL . $image['src'],
        'location' => bcn_place_schema(),
        'organizer' => [
            '@type' => 'Organization',
            'name' => BCN_ORG_NAME,
            'url' => BCN_SITE_URL . '/',
        ],
        'url' => $event['url'],
        'superEvent' => ['@id' => BCN_SITE_URL . '/#eventseries'],
    ];

    if (!empty($event['lineupConfirmed']) && !empty($event['lineup'])) {
        $schema['performer'] = array_map(static function (array $artist): array {
            $person = ['@type' => 'Person', 'name' => $artist['name']];
            if (!empty($artist['url'])) {
                $person['url'] = $artist['url'];
            }
            return $person;
        }, $event['lineup']);
    }

    if (!empty($event['ticketUrl']) && isset($event['minPrice']) && empty($event['isPast']) && ($event['status'] ?? '') !== 'cancelled') {
        $schema['offers'] = [
            '@type' => 'Offer',
            'url' => $event['ticketUrl'],
            'price' => number_format((float) $event['minPrice'], 2, '.', ''),
            'priceCurrency' => $event['priceCurrency'] ?? 'EUR',
            'availability' => bcn_offer_availability($event),
            'validFrom' => $event['doorsIso'],
        ];
    }

    return $schema;
}

function bcn_item_list_schema(array $events, string $name): array
{
    $items = [];
    $position = 1;
    foreach ($events as $event) {
        $items[] = [
            '@type' => 'ListItem',
            'position' => $position++,
            'url' => $event['url'],
            'name' => $event['name'],
        ];
    }
    return [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => $name,
        'itemListOrder' => 'https://schema.org/ItemListOrderAscending',
        'numberOfItems' => count($items),
        'itemListElement' => $items,
    ];
}

function bcn_breadcrumb_schema(array $crumbs): array
{
    $items = [];
    $position = 1;
    foreach ($crumbs as $crumb) {
        $item = [
            '@type' => 'ListItem',
            'position' => $position++,
            'name' => $crumb['name'],
        ];
        if (!empty($crumb['url'])) {
            $item['item'] = $crumb['url'];
        }
        $items[] = $item;
    }
    return [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $items,
    ];
}
