<?php
function icon(string $name): string
{
    $assets = [
        'brand' => '23db4', 'home' => 'a607f', 'browse' => 'edd90',
        'bookings' => 'c613b', 'admin' => '31530', 'account' => '4a3f2',
        'logout' => '96b21', 'meeting' => '43f6d', 'study' => '63f71',
        'meeting-category' => '6e904', 'study-category' => '9c0b7',
        'arrow' => 'b86da', 'auth' => '75d4b', 'confirmed' => 'e8fdd',
        'meeting-large' => 'f2039',
    ];
    $base = $GLOBALS['base'] ?? '';
    return '<span aria-hidden="true" class="icon" style="--icon: url('
        . $base . 'assets/' . $assets[$name] . '.svg)"></span>';
}

function room_icon(string $type): string
{
    return strcasecmp($type, 'Study') === 0 ? 'study' : 'meeting';
}

function booking_time(array $booking): string
{
    return date('g:i A', strtotime($booking['start_time']))
        . ' – ' . date('g:i A', strtotime($booking['end_time']));
}
