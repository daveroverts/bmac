<?php

use App\Models\Airport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Activitylog\Models\Activity;

function activityLogUpgradeMigration(): object
{
    return require database_path('migrations/2026_12_31_160222_upgrade_activity_log_table_to_v5.php');
}

function insertActivity(string $description, ?string $properties): int
{
    return DB::table('activity_log')->insertGetId([
        'description' => $description,
        'properties' => $properties,
        'created_at' => now(),
    ]);
}

function storedJson(int $activityId, string $column): mixed
{
    $json = DB::table('activity_log')->where('id', $activityId)->value($column);

    return $json === null ? null : json_decode($json, true);
}

it('logs a model change without attribute values', function (): void {
    $airport = Airport::factory()->create();
    Activity::query()->delete();

    $airport->update(['name' => 'Renamed Airport']);

    $activity = Activity::query()->sole();
    expect($activity)
        ->log_name->toBe('default')
        ->description->toBe('updated')
        ->event->toBe('updated')
        ->and($activity->subject->is($airport))->toBeTrue()
        ->and($activity->attribute_changes?->all() ?? [])->toBeEmpty()
        ->and($activity->properties?->all() ?? [])->toBeEmpty();
});

it('logs a manual activity with its subject, causer and properties', function (): void {
    $airport = Airport::factory()->create();
    $user = App\Models\User::factory()->create();
    Activity::query()->delete();

    activity()->by($user)->on($airport)->withProperties(['count' => 3])->log('Export triggered');

    $activity = Activity::query()->sole();
    expect($activity)
        ->description->toBe('Export triggered')
        ->event->toBeNull()
        ->and($activity->subject->is($airport))->toBeTrue()
        ->and($activity->causer->is($user))->toBeTrue()
        ->and($activity->getProperty('count'))->toBe(3);
});

it('moves v4 change data out of properties without losing rows', function (): void {
    Activity::query()->delete();
    $migration = activityLogUpgradeMigration();
    $migration->down();

    expect(Schema::hasColumn('activity_log', 'attribute_changes'))->toBeFalse()
        ->and(Schema::hasColumn('activity_log', 'batch_uuid'))->toBeTrue();

    $changes = ['attributes' => ['name' => 'New', 'meta' => 1], 'old' => ['name' => 'Old', 'meta' => null]];
    $changed = insertActivity('changed', json_encode($changes));
    $mixed = insertActivity('mixed', json_encode([...$changes, 'note' => 'keep']));
    $manual = insertActivity('manual', '{"count":3}');
    $empty = insertActivity('empty', '[]');
    $null = insertActivity('null', null);

    $migration->up();

    expect(Schema::hasColumn('activity_log', 'batch_uuid'))->toBeFalse()
        ->and(DB::table('activity_log')->count())->toBe(5)
        ->and(storedJson($changed, 'attribute_changes'))->toEqual($changes)
        ->and(storedJson($changed, 'properties'))->toBeNull()
        ->and(storedJson($mixed, 'attribute_changes'))->toEqual($changes)
        ->and(storedJson($mixed, 'properties'))->toBe(['note' => 'keep'])
        ->and(storedJson($manual, 'attribute_changes'))->toBeNull()
        ->and(storedJson($manual, 'properties'))->toBe(['count' => 3])
        ->and(storedJson($empty, 'properties'))->toBe([])
        ->and(storedJson($null, 'properties'))->toBeNull();

    $migration->up();

    expect(storedJson($changed, 'attribute_changes'))->toEqual($changes)
        ->and(storedJson($mixed, 'properties'))->toBe(['note' => 'keep']);

    DB::table('activity_log')->where('id', $manual)->update(['properties' => '["a","b"]', 'attribute_changes' => '[]']);

    $migration->down();

    expect(storedJson($mixed, 'properties'))->toEqual([...$changes, 'note' => 'keep'])
        ->and(storedJson($manual, 'properties'))->toBe(['a', 'b']);

    $migration->up();
});

it('cleans activities older than 365 days', function (): void {
    Activity::query()->delete();
    $this->travelTo(now()->startOfSecond());

    activity()->createdAt(now()->subDays(366))->log('expired');
    activity()->createdAt(now()->subDays(364))->log('kept');

    $this->artisan('activitylog:clean --force')->assertSuccessful();

    expect(Activity::query()->pluck('description')->all())->toBe(['kept']);
});

it('reads the old name of the enabled setting when the new one is not set', function (array $variables, bool $expected): void {
    $names = ['ACTIVITYLOG_ENABLED', 'ACTIVITY_LOGGER_ENABLED'];
    [$originalEnv, $originalServer, $originalProcess] = [$_ENV, $_SERVER, array_map(getenv(...), $names)];

    try {
        foreach ($names as $name) {
            unset($_ENV[$name], $_SERVER[$name]);
            putenv($name);
        }

        foreach ($variables as $name => $value) {
            $_ENV[$name] = $value;
        }

        $config = require config_path('activitylog.php');
    } finally {
        [$_ENV, $_SERVER] = [$originalEnv, $originalServer];

        foreach ($names as $index => $name) {
            putenv($originalProcess[$index] === false ? $name : $name . '=' . $originalProcess[$index]);
        }
    }

    expect($config['enabled'])->toBe($expected);
})->with([
    'neither name' => [[], true],
    'old name only' => [['ACTIVITY_LOGGER_ENABLED' => 'false'], false],
    'both names' => [['ACTIVITYLOG_ENABLED' => 'true', 'ACTIVITY_LOGGER_ENABLED' => 'false'], true],
]);
