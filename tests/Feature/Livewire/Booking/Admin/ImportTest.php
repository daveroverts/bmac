<?php

use App\Enums\EventType;
use App\Livewire\Booking\Admin\Import;
use App\Models\Airport;
use App\Models\Booking;
use App\Models\Event;
use App\Models\User;
use App\Services\AirportImporter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Tests\TestCase;

beforeEach(function (): void {
    /** @var TestCase $this */
    Cache::flush();

    $this->admin = User::factory()->admin()->create();
    $this->actingAs($this->admin);
});

function importCsv(string $content): UploadedFile
{
    return UploadedFile::fake()->createWithContent('bookings.csv', $content);
}

function fakeImportDataset(string $rows = ''): void
{
    Http::fake([
        AirportImporter::SOURCE_URL => Http::response(
            "icao,iata,name,city,subd,country,elevation,lat,lon,tz,lid\n" . $rows
        ),
    ]);
}

it('parses rows and pre-selects only the valid ones', function (): void {
    Airport::factory()->create(['icao' => 'EHAM']);
    Airport::factory()->create(['icao' => 'EGLL']);
    $event = Event::factory()->create();
    fakeImportDataset(); // ZZZZ is not in the dataset

    $file = importCsv(
        "origin,destination,call_sign,aircraft_type\n" .
        "EHAM,EGLL,KLM01,B738\n" .
        "EHAM,ZZZZ,KLM02,B738\n"
    );

    Livewire::test(Import::class, ['event' => $event])
        ->set('file', $file)
        ->assertCount('rows', 2)
        ->assertSet('selected', [0]);
});

it('imports only the selected valid rows', function (): void {
    /** @var TestCase $this */
    Airport::factory()->create(['icao' => 'EHAM']);
    Airport::factory()->create(['icao' => 'EGLL']);
    $event = Event::factory()->create();

    $file = importCsv(
        "origin,destination,call_sign,aircraft_type\n" .
        "EHAM,EGLL,KLM01,B738\n" .
        "EGLL,EHAM,KLM02,B738\n"
    );

    Livewire::test(Import::class, ['event' => $event])
        ->set('file', $file)
        ->set('selected', [0])
        ->call('import')
        ->assertRedirect(route('events.bookings.index', $event));

    expect(Booking::where('event_id', $event->id)->count())->toBe(1)
        ->and(Activity::query()->where('description', 'Import triggered')->sole()->getProperty('count'))->toBe(1);
    $this->assertDatabaseHas('bookings', ['callsign' => 'KLM01']);
});

it('imports flight times', function (): void {
    Airport::factory()->create(['icao' => 'EHAM']);
    Airport::factory()->create(['icao' => 'EGLL']);
    $event = Event::factory()->create(['startEvent' => '2026-07-15 00:00:00']);

    $file = importCsv(
        "origin,destination,call_sign,aircraft_type,ctot,eta\n" .
        "EHAM,EGLL,KLM01,B738,14:30,15:45\n"
    );

    Livewire::test(Import::class, ['event' => $event])
        ->set('file', $file)
        ->call('import');

    $flight = Booking::where('event_id', $event->id)->firstOrFail()->flights()->firstOrFail();

    expect($flight->ctot->format('Y-m-d H:i'))->toBe('2026-07-15 14:30')
        ->and($flight->eta->format('Y-m-d H:i'))->toBe('2026-07-15 15:45');
});

it('auto-creates missing airports while parsing', function (): void {
    /** @var TestCase $this */
    Airport::factory()->create(['icao' => 'EHAM']);
    $event = Event::factory()->create();

    fakeImportDataset("EGLL,LHR,London Heathrow,London,,GB,83,51.4706,-0.461941,Europe/London,\n");

    $file = importCsv("origin,destination,call_sign,aircraft_type\nEHAM,EGLL,KLM01,B738\n");

    Livewire::test(Import::class, ['event' => $event])
        ->set('file', $file)
        ->assertSet('autoAddedAirports', ['EGLL'])
        ->assertSet('selected', [0]);

    $this->assertDatabaseHas('airports', ['icao' => 'EGLL', 'iata' => 'LHR']);
});

it('toggles selection with select all and select none', function (): void {
    Airport::factory()->create(['icao' => 'EHAM']);
    Airport::factory()->create(['icao' => 'EGLL']);
    $event = Event::factory()->create();

    $file = importCsv("origin,destination\nEHAM,EGLL\nEGLL,EHAM\n");

    Livewire::test(Import::class, ['event' => $event])
        ->set('file', $file)
        ->call('selectNone')
        ->assertSet('selected', [])
        ->call('selectAll')
        ->assertSet('selected', [0, 1]);
});

it('imports rows from an XLSX file including date-typed times', function (): void {
    Airport::factory()->create(['icao' => 'EHAM']);
    Airport::factory()->create(['icao' => 'EGLL']);
    $event = Event::factory()->create(['startEvent' => '2026-07-15 00:00:00']);

    $path = sys_get_temp_dir() . '/livewire-import-test.xlsx';
    SimpleExcelWriter::create($path)
        ->addRow([
            'origin' => 'EHAM',
            'destination' => 'EGLL',
            'call_sign' => 'KLM01',
            'aircraft_type' => 'B738',
            'ctot' => new DateTimeImmutable('2026-07-15 14:30:00'),
        ])
        ->close();

    $file = UploadedFile::fake()->createWithContent('bookings.xlsx', file_get_contents($path));

    Livewire::test(Import::class, ['event' => $event])
        ->set('file', $file)
        ->assertCount('rows', 1)
        ->assertSet('selected', [0])
        ->call('import');

    $flight = Booking::where('event_id', $event->id)->firstOrFail()->flights()->firstOrFail();

    expect($flight->ctot->format('Y-m-d H:i'))->toBe('2026-07-15 14:30');
});

it('rejects a disallowed file type', function (): void {
    $event = Event::factory()->create();

    $file = UploadedFile::fake()->create('bookings.txt', 100, 'text/plain');

    Livewire::test(Import::class, ['event' => $event])
        ->set('file', $file)
        ->assertHasErrors(['file']);
});

it('imports CTOT and ETA after midnight on the next day for an evening event', function (): void {
    Airport::factory()->create(['icao' => 'EHAM']);
    Airport::factory()->create(['icao' => 'EGLL']);
    $event = Event::factory()->create([
        'startEvent' => '2026-07-15 22:00:00',
        'endEvent' => '2026-07-16 02:00:00',
    ]);

    $file = importCsv(
        "origin,destination,call_sign,aircraft_type,ctot,eta\n" .
        "EHAM,EGLL,KLM01,B738,00:30,06:00\n"
    );

    Livewire::test(Import::class, ['event' => $event])
        ->set('file', $file)
        ->call('import');

    $flight = Booking::where('event_id', $event->id)->firstOrFail()->flights()->firstOrFail();

    expect($flight->ctot->format('Y-m-d H:i'))->toBe('2026-07-16 00:30')
        ->and($flight->eta->format('Y-m-d H:i'))->toBe('2026-07-16 06:00');
});

it('imports an Excel midnight stored as numeric zero', function (): void {
    Airport::factory()->create(['icao' => 'EHAM']);
    Airport::factory()->create(['icao' => 'EGLL']);
    $event = Event::factory()->create([
        'startEvent' => '2026-07-15 22:00:00',
        'endEvent' => '2026-07-16 02:00:00',
    ]);

    $path = sys_get_temp_dir() . '/livewire-import-midnight-' . uniqid() . '.xlsx';
    SimpleExcelWriter::create($path)
        ->addRow([
            'origin' => 'EHAM',
            'destination' => 'EGLL',
            'call_sign' => 'KLM01',
            'aircraft_type' => 'B738',
            'ctot' => 0,
        ])
        ->close();

    $file = UploadedFile::fake()->createWithContent('bookings.xlsx', file_get_contents($path));
    \Illuminate\Support\Facades\File::delete($path);

    Livewire::test(Import::class, ['event' => $event])
        ->set('file', $file)
        ->call('import');

    $flight = Booking::where('event_id', $event->id)->firstOrFail()->flights()->firstOrFail();

    expect($flight->ctot?->format('Y-m-d H:i'))->toBe('2026-07-16 00:00');
});

it('rolls the second Multi flights CTOT to the next day when it is earlier than the first', function (): void {
    Airport::factory()->create(['icao' => 'EHAM']);
    Airport::factory()->create(['icao' => 'EGLL']);
    Airport::factory()->create(['icao' => 'EDDF']);
    $event = Event::factory()->create([
        'event_type_id' => EventType::MULTIFLIGHTS->value,
        'startEvent' => '2026-07-15 22:00:00',
        'endEvent' => '2026-07-16 02:00:00',
    ]);

    $file = importCsv(
        "airport_1,airport_2,airport_3,call_sign,aircraft_type,ctot_1,ctot_2\n" .
        "EHAM,EGLL,EDDF,KLM01,B738,23:30,00:30\n"
    );

    Livewire::test(Import::class, ['event' => $event])
        ->set('file', $file)
        ->call('import');

    $flights = Booking::where('event_id', $event->id)->firstOrFail()->flights()->orderBy('order_by')->get();

    expect($flights[0]->ctot->format('Y-m-d H:i'))->toBe('2026-07-15 23:30')
        ->and($flights[1]->ctot->format('Y-m-d H:i'))->toBe('2026-07-16 00:30');
});

it('marks rows as invalid when an airport column is missing', function (EventType $eventType, string $csv): void {
    Airport::factory()->create(['icao' => 'EHAM']);
    Airport::factory()->create(['icao' => 'EGLL']);
    $event = Event::factory()->create(['event_type_id' => $eventType->value]);

    Livewire::test(Import::class, ['event' => $event])
        ->set('file', importCsv($csv))
        ->assertCount('rows', 1)
        ->assertSet('selected', []);
})->with([
    'origin' => [EventType::ONEWAY, "destination,call_sign\nEGLL,KLM01\n"],
    'destination' => [EventType::ONEWAY, "origin,call_sign\nEHAM,KLM01\n"],
    'airport 1' => [EventType::MULTIFLIGHTS, "airport_2,airport_3\nEHAM,EGLL\n"],
    'airport 2' => [EventType::MULTIFLIGHTS, "airport_1,airport_3\nEHAM,EGLL\n"],
    'airport 3' => [EventType::MULTIFLIGHTS, "airport_1,airport_2\nEHAM,EGLL\n"],
]);

it('only accepts a flight level of up to three digits', function (): void {
    Airport::factory()->create(['icao' => 'EHAM']);
    Airport::factory()->create(['icao' => 'EGLL']);
    $event = Event::factory()->create();

    $file = importCsv(
        "origin,destination,FL\n" .
        "EHAM,EGLL,370\n" .
        "EHAM,EGLL,\n" .
        "EHAM,EGLL,FL370\n" .
        "EHAM,EGLL,37000\n"
    );

    Livewire::test(Import::class, ['event' => $event])
        ->set('file', $file)
        ->assertCount('rows', 4)
        ->assertSet('selected', [0, 1]);
});

it('imports nothing when one of the rows fails', function (): void {
    Airport::factory()->create(['icao' => 'EHAM']);
    Airport::factory()->create(['icao' => 'EGLL']);
    $event = Event::factory()->create();

    $file = importCsv(
        "origin,destination,call_sign,ctot\n" .
        "EHAM,EGLL,KLM01,14:30\n" .
        "EGLL,EHAM,KLM02,invalid\n"
    );

    $component = Livewire::test(Import::class, ['event' => $event])
        ->set('file', $file)
        ->assertSet('selected', [0, 1]);

    expect(fn () => $component->call('import'))->toThrow(InvalidArgumentException::class)
        ->and(Booking::where('event_id', $event->id)->count())->toBe(0);
});
