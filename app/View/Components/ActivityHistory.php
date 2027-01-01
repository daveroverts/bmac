<?php

namespace App\View\Components;

use App\Enums\BookingStatus;
use App\Models\Airport;
use App\Models\EventType;
use App\Models\Flight;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Spatie\Activitylog\Models\Activity;

class ActivityHistory extends Component
{
    private const int MAX_VALUE_LENGTH = 1000;

    /** Rich text, too long to show as an old and new value. */
    private const array CHANGED_ONLY = ['description'];

    private const array AIRPORTS = ['dep', 'arr'];

    private const array DATES = ['ctot', 'eta', 'startEvent', 'endEvent', 'startBooking', 'endBooking'];

    /** @var Collection<int, string> */
    private readonly Collection $airports;

    /** @var Collection<int, User> */
    private readonly Collection $users;

    /** @var Collection<int, string> */
    private readonly Collection $eventTypes;

    /**
     * @param  LengthAwarePaginator<int, Activity>  $activities
     */
    public function __construct(public LengthAwarePaginator $activities)
    {
        $this->airports = Airport::whereIn('id', $this->loggedValues(self::AIRPORTS))->pluck('icao', 'id');
        $this->users = User::whereIn('id', $this->loggedValues(['user_id']))->get()->keyBy('id');
        $this->eventTypes = EventType::whereIn('id', $this->loggedValues(['event_type_id']))->pluck('name', 'id');
    }

    public function render(): View
    {
        return view('components.activity-history', [
            'entries' => $this->activities->getCollection()->map(fn (Activity $activity): array => [
                'time' => $activity->created_at?->format('d-m-Y Hi') . 'z',
                'causer' => $this->causer($activity),
                'title' => $this->title($activity),
                'changes' => $this->changes($activity),
                'details' => $this->details($activity),
            ]),
        ]);
    }

    private function causer(Activity $activity): string
    {
        if ($activity->causer instanceof User) {
            return $activity->causer->pic;
        }

        return $activity->causer_id === null ? __('System') : (string) $activity->causer_id;
    }

    /**
     * Automatic entries only have the event name as description, so name the record as well.
     */
    private function title(Activity $activity): string
    {
        if ($activity->event === null || $activity->subject_type === null) {
            return $activity->description;
        }

        $subject = class_basename($activity->subject_type);

        if ($activity->subject instanceof Flight) {
            $subject .= ' #' . $activity->subject->order_by;
        }

        return $subject . ' ' . $activity->event;
    }

    /**
     * @return list<array{label: string, old: string|null, new: string}|array{label: string}>
     */
    private function changes(Activity $activity): array
    {
        $old = $activity->attribute_changes?->get('old') ?? [];
        $new = $activity->attribute_changes?->get('attributes') ?? [];
        $changes = [];

        foreach (array_keys([...$old, ...$new]) as $key) {
            $changes[] = in_array($key, self::CHANGED_ONLY, true)
                ? ['label' => $this->label($key)]
                : [
                    'label' => $this->label($key),
                    'old' => $old === [] ? null : $this->format($key, $old[$key] ?? null),
                    'new' => $this->format($key, $new[$key] ?? null),
                ];
        }

        return $changes;
    }

    /**
     * Entries from before v7 can hold whole records, which are left out.
     *
     * @return array<string, string>
     */
    private function details(Activity $activity): array
    {
        return collect($activity->properties)
            ->filter(fn (mixed $value): bool => is_scalar($value))
            ->mapWithKeys(fn (mixed $value, int|string $key): array => [
                $this->label((string) $key) => $this->format((string) $key, $key === 'message' ? html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5) : $value),
            ])
            ->all();
    }

    private function format(string $key, mixed $value): string
    {
        return match (true) {
            $value === null, $value === '' => '-',
            is_bool($value) => $value ? __('Yes') : __('No'),
            ! is_scalar($value) => '?',
            in_array($key, self::AIRPORTS, true) => $this->airports->get((int) $value, (string) $value),
            in_array($key, self::DATES, true) => Date::parse($value)->format('d-m-Y Hi') . 'z',
            $key === 'user_id' => $this->users->get((int) $value)->pic ?? (string) $value,
            $key === 'event_type_id' => $this->eventTypes->get((int) $value, (string) $value),
            $key === 'status' => Str::ucfirst(Str::lower(BookingStatus::tryFrom((int) $value)->name ?? (string) $value)),
            default => Str::limit((string) $value, self::MAX_VALUE_LENGTH),
        };
    }

    private function label(string $key): string
    {
        return match ($key) {
            'user_id' => __('Pilot'),
            'acType' => __('Aircraft'),
            'selcal' => 'SELCAL',
            'is_callsign_editable' => __('Callsign editable?'),
            'is_actype_editable' => __('Aircraft code editable?'),
            'dep' => __('From'),
            'arr' => __('To'),
            'ctot', 'eta' => Str::upper($key),
            'oceanicFL' => 'FL',
            'oceanicTrack' => __('Track'),
            'order_by' => __('Flight number'),
            'event_id' => __('Event'),
            'event_type_id' => __('Event type'),
            'is_online' => __('Online?'),
            'is_oceanic_event' => __('Oceanic event?'),
            'image_url' => __('Image URL'),
            default => Str::ucfirst(Str::lower(Str::headline($key))),
        };
    }

    /**
     * @param  list<string>  $keys
     * @return Collection<int, mixed>
     */
    private function loggedValues(array $keys): Collection
    {
        return $this->activities->getCollection()
            ->flatMap(fn (Activity $activity): array => [
                $activity->attribute_changes?->get('old') ?? [],
                $activity->attribute_changes?->get('attributes') ?? [],
                $activity->properties?->all() ?? [],
            ])
            ->flatMap(fn (array $values): array => array_values(array_intersect_key($values, array_flip($keys))))
            ->filter(fn (mixed $value): bool => is_numeric($value))
            ->unique()
            ->values();
    }
}
