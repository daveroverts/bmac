<?php

namespace App\Models;

use Spatie\Activitylog\Support\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $airport_id
 * @property int $airportLinkType_id
 * @property string|null $name
 * @property string $url
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activitiesAsSubject
 * @property-read int|null $activities_as_subject_count
 * @property-read \App\Models\Airport|null $airport
 * @property-read \App\Models\AirportLinkType|null $type
 * @method static \Database\Factories\AirportLinkFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AirportLink newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AirportLink newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AirportLink query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AirportLink whereAirportId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AirportLink whereAirportLinkTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AirportLink whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AirportLink onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AirportLink whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AirportLink whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AirportLink withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AirportLink withoutTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AirportLink whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AirportLink whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AirportLink whereUrl($value)
 * @mixin \Eloquent
 */
#[\Illuminate\Database\Eloquent\Attributes\Guarded(['id'])]
class AirportLink extends Model
{
    use HasFactory;
    use LogsActivity;
    use SoftDeletes;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnlyDirty();
    }

    public function airport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'airport_id');
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(AirportLinkType::class, 'airportLinkType_id');
    }
}
