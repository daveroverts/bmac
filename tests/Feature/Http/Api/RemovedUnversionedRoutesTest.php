<?php

use App\Models\Event;
use App\Models\Flight;

it('returns 404 for the removed unversioned routes', function (string $path): void {
    $event = Event::factory()->create(['is_online' => true]);
    $flight = Flight::factory()->create();
    $flight->booking->update(['event_id' => $event->id]);

    $path = strtr($path, [
        '{event}' => $event->slug,
        '{booking}' => $flight->booking->uuid,
        '{airport}' => $flight->airportDep->icao,
    ]);

    $this->getJson('/api/v1/' . $path)->assertOk();
    $this->getJson('/api/' . $path)->assertNotFound();
})->with([
    'events',
    'events/upcoming',
    'events/upcoming/5',
    'events/{event}',
    'events/{event}/bookings',
    'bookings/{booking}',
    'airports',
    'airports/{airport}',
]);
