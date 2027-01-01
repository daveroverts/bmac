<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Support\LogOptions;
use Spatie\Activitylog\Models\Concerns\LogsActivity;

/**
 * @property int $id
 * @property int $booking_id
 * @property int $order_by
 * @property int|null $dep
 * @property int|null $arr
 * @property \Illuminate\Support\Carbon|null $ctot
 * @property \Illuminate\Support\Carbon|null $eta
 * @property string|null $route
 * @property string|null $notes
 * @property string|null $oceanicFL
 * @property string|null $oceanicTrack
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \App\Models\Airport $airportArr
 * @property-read \App\Models\Airport $airportDep
 * @property-read \App\Models\Booking $booking
 * @property-read string $formatted_ctot
 * @property-read string $formatted_eta
 * @property-read string $formatted_notes
 * @property-read string $formatted_oceanicfl
 * @property-write mixed $oceanictrack
 * @method static \Database\Factories\FlightFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Flight newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Flight newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Flight query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Flight whereArr($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Flight whereBookingId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Flight whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Flight whereCtot($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Flight whereDep($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Flight whereEta($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Flight whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Flight whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Flight whereOceanicFL($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Flight whereOceanicTrack($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Flight whereOrderBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Flight whereRoute($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Flight whereUpdatedAt($value)
 * @mixin \Eloquent
 */
#[\Illuminate\Database\Eloquent\Attributes\Guarded(['id'])]
#[\Illuminate\Database\Eloquent\Attributes\Touches(['booking'])]
class Flight extends Model
{
    use HasFactory;
    use LogsActivity;

    /** @var list<string> */
    protected static array $recordEvents = ['updated', 'deleted'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'order_by',
                'dep',
                'arr',
                'ctot',
                'eta',
                'route',
                'notes',
                'oceanicFL',
                'oceanicTrack',
            ])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    protected function formattedCtot(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): string => empty($attributes['ctot'])
                ? '-'
                : $this->ctot->format('Hi') . 'z',
        );
    }

    protected function formattedEta(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): string => empty($attributes['eta'])
                ? '-'
                : $this->eta->format('Hi') . 'z',
        );
    }

    protected function formattedOceanicfl(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): string => empty($attributes['oceanicFL'])
                ? '-'
                : 'FL' . $attributes['oceanicFL'],
        );
    }

    protected function formattedNotes(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes): string => $attributes['notes'] ?? '-',
        );
    }

    protected function route(): Attribute
    {
        return Attribute::make(
            set: fn (mixed $value): ?string => empty($value) ? null : strtoupper((string) $value),
        );
    }

    protected function oceanicTrack(): Attribute
    {
        return Attribute::make(
            set: fn (mixed $value): ?string => empty($value) ? null : strtoupper((string) $value),
        );
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function airportDep(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'dep')->withDefault();
    }

    public function airportArr(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'arr')->withDefault();
    }

    /**
     * The attributes that should be cast to native types.
     *
     * @return array<string, string>
     */
    #[\Override]
    protected function casts(): array
    {
        return [
            'ctot' => 'datetime',
            'eta' => 'datetime',
        ];
    }
}
