<?php

use App\Models\Event;
use App\Models\Flight;
use App\Models\User;
use Illuminate\Support\Facades\Notification;

it('shows changed event fields, without the full description', function (): void {
    /** @var Tests\TestCase $this */
    $event = Event::factory()->create(['name' => 'Old name']);
    $event->update(['name' => 'New name', 'description' => '<p>Secret new text</p>']);

    $this->get(route('admin.events.history', $event))
        ->assertOk()
        ->assertSeeTextInOrder(['Event updated', 'Name:', 'Old name', 'New name', 'Description:', 'changed'])
        ->assertDontSee('Secret new text')
        ->assertSeeText('Event created');
});

it('shows a deleted booking', function (): void {
    /** @var Tests\TestCase $this */
    Notification::fake();
    $pilot = User::factory()->create(['name_first' => 'Amelia', 'name_last' => 'Earhart']);
    $flight = Flight::factory()->create();
    $flight->booking->update(['callsign' => 'KLM1', 'user_id' => $pilot->id]);

    $this->delete(route('admin.bookings.destroy', $flight->booking))->assertRedirect();

    $this->get(route('admin.events.history', $flight->booking->event))
        ->assertOk()
        ->assertSeeTextInOrder([
            'Booking deleted',
            'Callsign: KLM1',
            'Pilot: Amelia Earhart',
            sprintf('Flights: %s - %s', $flight->airportDep->icao, $flight->airportArr->icao),
        ]);
});

it('leaves out whole records stored by older versions', function (): void {
    /** @var Tests\TestCase $this */
    $event = Event::factory()->create();
    activity()->on($event)->withProperties(['booking' => ['callsign' => 'OLD123'], 'count' => 3])->log('Old entry');

    $this->get(route('admin.events.history', $event))
        ->assertOk()
        ->assertSeeTextInOrder(['Old entry', 'Count: 3'])
        ->assertDontSeeText('OLD123');
});

it('shows the text of a bulk email', function (): void {
    /** @var Tests\TestCase $this */
    $event = Event::factory()->create();
    activity()->on($event)->withProperties(['message' => '<p>Don&#039;t be late</p>'])->log('Bulk E-mail');

    $this->get(route('admin.events.history', $event))
        ->assertOk()
        ->assertSeeText("Message: Don't be late");
});

it('is not available to pilots', function (): void {
    /** @var Tests\TestCase $this */
    $this->actingAs(User::factory()->create())
        ->get(route('admin.events.history', Event::factory()->create()))
        ->assertForbidden();
});

it('sends guests to the login page', function (): void {
    /** @var Tests\TestCase $this */
    $event = Event::factory()->create();
    auth()->logout();

    $this->get(route('admin.events.history', $event))->assertRedirect(route('login'));
});
