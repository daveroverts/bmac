<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Activitylog\Models\Concerns\LogsActivity;

/**
 * @property int $id
 * @property string $icao
 * @property string $iata
 * @property string $name
 * @property float|null $latitude
 * @property float|null $longitude
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Event> $eventArr
 * @property-read int|null $event_arr_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Event> $eventDep
 * @property-read int|null $event_dep_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Flight> $flightsArr
 * @property-read int|null $flights_arr_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Flight> $flightsDep
 * @property-read int|null $flights_dep_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AirportLink> $links
 * @property-read int|null $links_count
 * @method static \Database\Factories\AirportFactory factory($count = null, $state = [])
 * @method static Builder<static>|Airport newModelQuery()
 * @method static Builder<static>|Airport newQuery()
 * @method static Builder<static>|Airport query()
 * @method static Builder<static>|Airport whereCreatedAt($value)
 * @method static Builder<static>|Airport whereIata($value)
 * @method static Builder<static>|Airport whereIcao($value)
 * @method static Builder<static>|Airport whereId($value)
 * @method static Builder<static>|Airport whereLatitude($value)
 * @method static Builder<static>|Airport whereLongitude($value)
 * @method static Builder<static>|Airport whereName($value)
 * @method static Builder<static>|Airport whereUpdatedAt($value)
 * @mixin \Eloquent
 */
#[\Illuminate\Database\Eloquent\Attributes\Unguarded]
#[\Illuminate\Database\Eloquent\Attributes\RouteKey('icao')]
class Airport extends Model
{
    use HasFactory;
    use LogsActivity;

    public const string CACHE_KEY_DROPDOWN = 'airports.dropdown.v2';

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    #[\Override]
    protected static function booted()
    {
        static::addGlobalScope('order', function (Builder $builder): void {
            $builder->orderBy('icao');
        });

        static::saved(fn () => Cache::forget(self::CACHE_KEY_DROPDOWN));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY_DROPDOWN));
    }

    /**
     * Get airports formatted for dropdown selects, cached for performance.
     *
     * @return Collection<int|string, string>
     */
    public static function forDropdown(): Collection
    {
        return collect(Cache::remember(self::CACHE_KEY_DROPDOWN, now()->addHour(), fn (): array => static::all(['id', 'icao', 'iata', 'name'])
            ->keyBy('id')
            ->map(fn (self $airport): string => $airport->dropdownLabel())
            ->all()));
    }

    /**
     * Format the airport as a single dropdown label.
     */
    public function dropdownLabel(): string
    {
        return sprintf('%s | %s | %s', $this->icao, $this->name, $this->iata);
    }

    /**
     * Scope a query to airports matching the term on icao, iata or name.
     *
     * @param  Builder<Airport>  $query
     * @return Builder<Airport>
     */
    #[\Illuminate\Database\Eloquent\Attributes\Scope]
    protected function search(Builder $query, string $term): Builder
    {
        $like = sprintf('%%%s%%', mb_strtolower($term));

        return $query->where(function (Builder $query) use ($like): void {
            $query->whereRaw('LOWER(icao) LIKE ?', [$like])
                ->orWhereRaw('LOWER(iata) LIKE ?', [$like])
                ->orWhereRaw('LOWER(name) LIKE ?', [$like]);
        });
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnlyDirty();
    }

    public function flightsDep(): HasMany
    {
        return $this->hasMany(Flight::class, 'dep');
    }

    public function flightsArr(): HasMany
    {
        return $this->hasMany(Flight::class, 'arr');
    }

    public function eventDep(): HasMany
    {
        return $this->hasMany(Event::class, 'dep');
    }

    public function eventArr(): HasMany
    {
        return $this->hasMany(Event::class, 'arr');
    }

    public function links(): HasMany
    {
        return $this->hasMany(AirportLink::class);
    }

    protected function icao(): Attribute
    {
        return Attribute::make(
            set: fn (mixed $value): string => strtoupper((string) $value),
        );
    }

    protected function iata(): Attribute
    {
        return Attribute::make(
            set: fn (mixed $value): string => strtoupper((string) $value),
        );
    }
}
