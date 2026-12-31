<?php

use App\Models\Airport;
use App\Models\Event;
use App\Models\Flight;
use App\Models\User;
use Tests\TestCase;

it('prevents non-admin users from accessing airport admin index', function (): void {
    /** @var TestCase $this */

    /** @var User $user */
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.airports.index'))
        ->assertForbidden();
});

it('allows admin users to view airport index', function (): void {
    /** @var TestCase $this */

    /** @var User $admin */
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.airports.index'))
        ->assertOk();
});

it('allows admin users to view create airport form', function (): void {
    /** @var TestCase $this */

    /** @var User $admin */
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.airports.create'))
        ->assertOk();
});

it('allows admin users to create airports', function (): void {
    /** @var TestCase $this */

    /** @var User $admin */
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.airports.store'), [
            'icao' => 'EHAM',
            'iata' => 'AMS',
            'name' => 'Amsterdam Airport Schiphol',
            'latitude' => '52.308601',
            'longitude' => '4.763889',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('airports', [
        'icao' => 'EHAM',
        'iata' => 'AMS',
    ]);
});

it('allows admin users to view airport details', function (): void {
    /** @var TestCase $this */

    /** @var User $admin */
    $admin = User::factory()->admin()->create();

    /** @var Airport $airport */
    $airport = Airport::factory()->create();

    $this->actingAs($admin)
        ->get(route('admin.airports.show', $airport))
        ->assertOk()
        ->assertSee($airport->name);
});

it('allows admin users to view edit airport form', function (): void {
    /** @var TestCase $this */

    /** @var User $admin */
    $admin = User::factory()->admin()->create();

    /** @var Airport $airport */
    $airport = Airport::factory()->create();

    $this->actingAs($admin)
        ->get(route('admin.airports.edit', $airport))
        ->assertOk();
});

it('allows admin users to update airports', function (): void {
    /** @var TestCase $this */

    /** @var User $admin */
    $admin = User::factory()->admin()->create();

    /** @var Airport $airport */
    $airport = Airport::factory()->create([
        'name' => 'Original Name',
    ]);

    $this->actingAs($admin)
        ->patch(route('admin.airports.update', $airport), [
            'icao' => $airport->icao,
            'iata' => $airport->iata,
            'name' => 'Updated Name',
            'latitude' => $airport->latitude,
            'longitude' => $airport->longitude,
        ])
        ->assertRedirect();

    $airport->refresh();
    expect($airport->name)->toBe('Updated Name');
});

it('allows admin users to delete airports', function (): void {
    /** @var TestCase $this */

    /** @var User $admin */
    $admin = User::factory()->admin()->create();

    /** @var Airport $airport */
    $airport = Airport::factory()->create();

    $this->actingAs($admin)
        ->delete(route('admin.airports.destroy', $airport))
        ->assertRedirect();

    $this->assertDatabaseMissing('airports', [
        'id' => $airport->id,
    ]);
});

it('does not delete an airport that is only used by an event', function (string $column): void {
    /** @var TestCase $this */

    /** @var User $admin */
    $admin = User::factory()->admin()->create();

    /** @var Airport $airport */
    $airport = Airport::factory()->create();

    Event::factory()->create([$column => $airport->id]);

    $this->actingAs($admin)
        ->from(route('admin.airports.index'))
        ->delete(route('admin.airports.destroy', $airport))
        ->assertRedirect(route('admin.airports.index'));

    $this->assertDatabaseHas('airports', ['id' => $airport->id]);
})->with(['departure' => 'dep', 'arrival' => 'arr']);

it('allows admin users to update airports without changing icao or iata', function (): void {
    /** @var TestCase $this */

    /** @var User $admin */
    $admin = User::factory()->admin()->create();

    /** @var Airport $airport */
    $airport = Airport::factory()->create();

    $this->actingAs($admin)
        ->patch(route('admin.airports.update', $airport), [
            'icao' => $airport->icao,
            'iata' => $airport->iata,
            'name' => 'Updated Name',
            'latitude' => $airport->latitude,
            'longitude' => $airport->longitude,
        ])
        ->assertRedirect();

    $airport->refresh();
    expect($airport->name)->toBe('Updated Name');
});

it('prevents updating airport with duplicate icao', function (): void {
    /** @var TestCase $this */

    /** @var User $admin */
    $admin = User::factory()->admin()->create();

    /** @var Airport $existingAirport */
    $existingAirport = Airport::factory()->create(['icao' => 'EHAM']);

    /** @var Airport $airport */
    $airport = Airport::factory()->create(['icao' => 'EHRD']);

    $this->actingAs($admin)
        ->patch(route('admin.airports.update', $airport), [
            'icao' => 'EHAM',
            'iata' => $airport->iata,
            'name' => $airport->name,
            'latitude' => $airport->latitude,
            'longitude' => $airport->longitude,
        ])
        ->assertSessionHasErrors('icao');
});

it('prevents updating airport with duplicate iata', function (): void {
    /** @var TestCase $this */

    /** @var User $admin */
    $admin = User::factory()->admin()->create();

    /** @var Airport $existingAirport */
    $existingAirport = Airport::factory()->create(['iata' => 'AMS']);

    /** @var Airport $airport */
    $airport = Airport::factory()->create(['iata' => 'RTM']);

    $this->actingAs($admin)
        ->patch(route('admin.airports.update', $airport), [
            'icao' => $airport->icao,
            'iata' => 'AMS',
            'name' => $airport->name,
            'latitude' => $airport->latitude,
            'longitude' => $airport->longitude,
        ])
        ->assertSessionHasErrors('iata');
});

it('validates icao must be exactly 4 characters on update', function (): void {
    /** @var TestCase $this */

    /** @var User $admin */
    $admin = User::factory()->admin()->create();

    /** @var Airport $airport */
    $airport = Airport::factory()->create();

    $this->actingAs($admin)
        ->patch(route('admin.airports.update', $airport), [
            'icao' => 'EH',
            'iata' => $airport->iata,
            'name' => $airport->name,
            'latitude' => $airport->latitude,
            'longitude' => $airport->longitude,
        ])
        ->assertSessionHasErrors('icao');
});

it('validates iata must be exactly 3 characters on update', function (): void {
    /** @var TestCase $this */

    /** @var User $admin */
    $admin = User::factory()->admin()->create();

    /** @var Airport $airport */
    $airport = Airport::factory()->create();

    $this->actingAs($admin)
        ->patch(route('admin.airports.update', $airport), [
            'icao' => $airport->icao,
            'iata' => 'AM',
            'name' => $airport->name,
            'latitude' => $airport->latitude,
            'longitude' => $airport->longitude,
        ])
        ->assertSessionHasErrors('iata');
});

it('prevents non-admin users from searching airports', function (): void {
    /** @var TestCase $this */

    /** @var User $user */
    $user = User::factory()->create();

    $this->actingAs($user)
        ->getJson(route('admin.airports.search', ['q' => 'EH']))
        ->assertForbidden();
});

it('returns airports matching the search term as json', function (): void {
    /** @var TestCase $this */

    /** @var User $admin */
    $admin = User::factory()->admin()->create();

    $match = Airport::factory()->create(['icao' => 'EHAM', 'iata' => 'AMS', 'name' => 'Amsterdam Airport Schiphol']);
    Airport::factory()->create(['icao' => 'KLAX', 'iata' => 'LAX', 'name' => 'Los Angeles International']);

    $this->actingAs($admin)
        ->getJson(route('admin.airports.search', ['q' => 'EHAM']))
        ->assertOk()
        ->assertExactJson([
            ['value' => $match->id, 'label' => 'EHAM | Amsterdam Airport Schiphol | AMS'],
        ]);
});

it('matches airports on name and iata too', function (): void {
    /** @var TestCase $this */

    /** @var User $admin */
    $admin = User::factory()->admin()->create();

    $byName = Airport::factory()->create(['icao' => 'EHAM', 'iata' => 'AMS', 'name' => 'Schiphol']);
    $byIata = Airport::factory()->create(['icao' => 'KLAX', 'iata' => 'LAX', 'name' => 'Los Angeles']);

    $this->actingAs($admin)
        ->getJson(route('admin.airports.search', ['q' => 'schip']))
        ->assertOk()
        ->assertJsonFragment(['value' => $byName->id])
        ->assertJsonMissing(['value' => $byIata->id]);

    $this->actingAs($admin)
        ->getJson(route('admin.airports.search', ['q' => 'LAX']))
        ->assertOk()
        ->assertJsonFragment(['value' => $byIata->id])
        ->assertJsonMissing(['value' => $byName->id]);
});

it('allows admin users to destroy unused airports', function (): void {
    /** @var TestCase $this */

    /** @var User $admin */
    $admin = User::factory()->admin()->create();

    /** @var Airport $usedAirportDep */
    $usedAirportDep = Airport::factory()->create();

    /** @var Airport $usedAirportArr */
    $usedAirportArr = Airport::factory()->create();

    /** @var Airport $unusedAirport */
    $unusedAirport = Airport::factory()->create();

    Flight::factory()->create([
        'dep' => $usedAirportDep->id,
        'arr' => $usedAirportArr->id,
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.airports.unused.destroy'))
        ->assertRedirect(route('admin.airports.index'));

    $this->assertDatabaseHas('airports', ['id' => $usedAirportDep->id]);
    $this->assertDatabaseHas('airports', ['id' => $usedAirportArr->id]);
    $this->assertDatabaseMissing('airports', ['id' => $unusedAirport->id]);
});
