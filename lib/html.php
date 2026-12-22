<?php
declare(strict_types=1);

function bcn_h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function bcn_ticket_attrs(array $event): string
{
    return 'data-event-id="' . bcn_h($event['id']) . '" data-event-name="' . bcn_h($event['name']) . '" data-event-date="' . bcn_h($event['date']) . '" data-ticket-provider="snapticket"';
}

function bcn_ticket_button(array $event, string $label, string $class = 'btn btn-primary'): string
{
    if (!empty($event['isPast']) || ($event['status'] ?? '') === 'cancelled') {
        return '';
    }
    if (!empty($event['soldOut'])) {
        return '<a href="/termine/" class="' . bcn_h($class) . '">Ausverkauft – andere Termine</a>';
    }
    return '<a href="' . bcn_h($event['ticketUrl']) . '" target="_blank" rel="noopener noreferrer" ' . bcn_ticket_attrs($event) . ' class="' . bcn_h($class) . ' js-ticket-cta">' . bcn_h($label) . '</a>';
}

function bcn_status_label(array $event): string
{
    if (($event['status'] ?? '') === 'cancelled') {
        return 'Abgesagt';
    }
    if (($event['status'] ?? '') === 'postponed') {
        return 'Verschoben';
    }
    if (!empty($event['soldOut'])) {
        return 'Ausverkauft';
    }
    if (!empty($event['isPast'])) {
        return 'Vergangen';
    }
    return 'Tickets verfügbar';
}

function bcn_render_event_card(array $event, bool $compact = false): string
{
    $price = isset($event['minPrice']) ? bcn_price_label((float) $event['minPrice']) : '';
    $html = '<article class="event-card">';
    $html .= '<h3 class="event-card-title"><a href="' . bcn_h($event['path']) . '">' . bcn_h($event['name']) . '</a></h3>';
    $html .= '<p class="event-card-meta"><strong>' . bcn_h(bcn_format_weekday_date($event['startAt'])) . '</strong></p>';
    $html .= '<p class="event-card-meta">Einlass: ' . bcn_h(bcn_format_time($event['doorsAt'])) . ' Uhr · Beginn: ' . bcn_h(bcn_format_time($event['startAt'])) . ' Uhr</p>';
    $html .= '<p class="event-card-meta">Backstage München, Reitknechtstr. 6, 80639 München</p>';
    $html .= '<p class="event-card-desc">' . bcn_h($event['summary']) . ($price ? ' Tickets ' . bcn_h($price) . '.' : '') . '</p>';
    $html .= '<p class="event-card-meta">' . bcn_h(bcn_status_label($event)) . '</p>';
    $html .= '<div class="event-card-footer">';
    if (empty($event['isPast'])) {
        $html .= bcn_ticket_button($event, 'Tickets sichern →', 'btn btn-primary btn-sm');
    }
    $html .= '<a href="' . bcn_h($event['path']) . '" class="event-detail-link">Details &amp; Infos zur Show →</a>';
    $html .= '</div></article>';
    return $html;
}

function bcn_render_show_card(array $event): string
{
    $image = bcn_show_image();
    $price = isset($event['minPrice']) ? bcn_price_label((float) $event['minPrice']) : '';
    $html = '<article class="show-card">';
    $html .= '<div class="show-card-image"><img src="' . bcn_h($image['srcSmall']) . '" alt="' . bcn_h($image['alt'] . ' – ' . bcn_format_short_date($event['startAt'])) . '" loading="lazy" width="800" height="298"></div>';
    $html .= '<div class="show-card-body">';
    $html .= '<div class="show-date">' . bcn_h(bcn_format_weekday_date($event['startAt'])) . '</div>';
    $html .= '<div class="show-time">Einlass ' . bcn_h(bcn_format_time($event['doorsAt'])) . ' Uhr · Show ' . bcn_h(bcn_format_time($event['startAt'])) . ' Uhr</div>';
    $html .= '<div class="show-name">' . bcn_h($event['name']) . '</div>';
    $html .= '<div class="show-location">Backstage München</div>';
    $html .= '<div class="show-footer">';
    $html .= $price ? '<div class="show-price">' . bcn_h($price) . '</div>' : '<div></div>';
    $html .= bcn_ticket_button($event, 'Tickets sichern →', 'show-cta');
    $html .= '</div>';
    $html .= '<a href="' . bcn_h($event['path']) . '" class="event-detail-link">Alle Infos zur Show →</a>';
    $html .= '</div></article>';
    return $html;
}
