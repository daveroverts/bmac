<?php

use App\Enums\BookingStatus;
use App\Models\Airport;
use App\Models\Booking;
use App\Models\Flight;
use App\Models\User;

it('shows readable changes to a booking and its flights', function (): void {
    /** @var Tests\TestCase $this */
    $flight = Flight::factory()->create(['ctot' => '2027-01-10 13:45:00'])->fresh();
    $pilot = User::factory()->create(['name_first' => 'Amelia', 'name_last' => 'Earhart']);
    $newArrival = Airport::factory()->create(['icao' => 'EHRD']);

    $flight->booking->forceFill(['status' => BookingStatus::BOOKED, 'user_id' => $pilot->id])->save();
    $flight->update(['arr' => $newArrival->id, 'ctot' => '2027-01-10 14:00:00']);

    $this->get(route('admin.bookings.history', $flight->booking))
        ->assertOk()
        // One field per assertion, because MySQL does not keep the order of JSON keys.
        ->assertSeeTextInOrder(['Flight #1 updated', 'To:', 'EHRD'])
        ->assertSeeTextInOrder(['Flight #1 updated', 'CTOT:', '10-01-2027 1345z', '10-01-2027 1400z'])
        ->assertSeeTextInOrder(['Booking updated', 'Pilot:', 'Amelia Earhart | ' . $pilot->id])
        ->assertSeeTextInOrder(['Booking updated', 'Status:', 'Unassigned', 'Booked'])
        ->assertSeeText(auth()->user()->pic);
});

it('does not show changes to other bookings', function (): void {
    /** @var Tests\TestCase $this */
    $booking = Booking::factory()->create();
    Booking::factory()->create()->update(['callsign' => 'OTHER1']);

    $this->get(route('admin.bookings.history', $booking))
        ->assertOk()
        ->assertDontSeeText('OTHER1')
        ->assertSeeText('No history yet');
});

it('shows an expired reservation as a change by the system', function (): void {
    /** @var Tests\TestCase $this */
    $admin = auth()->user();
    $booking = Booking::factory()->create(['status' => BookingStatus::RESERVED, 'user_id' => $admin->id]);
    $this->travel(Booking::RESERVATION_TIMEOUT_MINUTES + 1)->minutes();
    auth()->logout();

    $this->artisan('event:cleanup-reservations', ['eventId' => $booking->event_id])->assertSuccessful();

    $this->actingAs($admin)
        ->get(route('admin.bookings.history', $booking))
        ->assertOk()
        ->assertSeeTextInOrder(['System', 'Booking updated', 'Status:', 'Reserved', 'Unassigned']);
});

it('escapes logged values', function (): void {
    /** @var Tests\TestCase $this */
    $flight = Flight::factory()->create();
    $flight->update(['notes' => '<script>alert(1)</script>']);

    $this->get(route('admin.bookings.history', $flight->booking))->assertOk()->assertSeeHtml('&lt;script&gt;alert(1)&lt;/script&gt;')->assertDontSeeHtml('<script>alert(1)</script>');
});

it('stays available and linked after the event has ended', function (): void {
    /** @var Tests\TestCase $this */
    $booking = Booking::factory()->create();
    $this->travelTo($booking->event->endEvent->addDay());

    $this->get(route('admin.bookings.history', $booking))->assertOk();
    $this->get(route('admin.events.bookings.index', $booking->event))
        ->assertOk()
        ->assertSee(route('admin.bookings.history', $booking));
});

it('is not available to pilots', function (): void {
    /** @var Tests\TestCase $this */
    $this->actingAs(User::factory()->create())
        ->get(route('admin.bookings.history', Booking::factory()->create()))
        ->assertForbidden();
});

it('sends guests to the login page', function (): void {
    /** @var Tests\TestCase $this */
    $booking = Booking::factory()->create();
    auth()->logout();

    $this->get(route('admin.bookings.history', $booking))->assertRedirect(route('login'));
});
