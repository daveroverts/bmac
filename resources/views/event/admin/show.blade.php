@extends('layouts.app')

@section('content')
    <x-forms.alert />
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ $event->name }}</div>

                <div class="card-body">

                    {{-- Name --}}
                    <div class="row mb-3">
                        <label for="name" class="col-md-4 col-form-label text-md-end">Name</label>

                        <div class="col-md-6">
                            <div class="form-control-plaintext"><strong><a href="{{ route('events.show', $event) }}"
                                        title="Open event page as users would see">{{ $event->name }}</a>
                                    | <a href="{{ route('events.bookings.index', $event) }}"
                                        title="Open slot table of the event">Slot table</a>
                                    | <a href="{{ route('admin.events.bookings.index', $event) }}"
                                        title="Select, edit, email or delete bookings">Manage bookings</a>
                                    | <a href="{{ route('admin.events.history', $event) }}"
                                        title="See what changed, and who changed it">History</a></strong></div>
                        </div>
                    </div>

                    {{-- Type --}}
                    <div class="row mb-3">
                        <label for="type" class="col-md-4 col-form-label text-md-end">Type</label>

                        <div class="col-md-6">
                            <div class="form-control-plaintext"><strong>{{ $event->type->name }}</strong></div>
                        </div>
                    </div>

                    @if ($event->event_type_id != \App\Enums\EventType::MULTIFLIGHTS->value)
                        {{-- Departure Airport --}}
                        <div class="row mb-3">
                            <label for="dep" class="col-md-4 col-form-label text-md-end">Departure Airport</label>

                            <div class="col-md-6">
                                <div class="form-control-plaintext">
                                    <strong>
                                        <a href="{{ route('admin.airports.show', $event->airportDep) }}">
                                            {{ $event->airportDep->name }} [{{ $event->airportDep->icao }}
                                            | {{ $event->airportDep->iata }}]
                                        </a>
                                    </strong>
                                </div>
                            </div>
                        </div>

                        {{-- Arrival Airport --}}
                        <div class="row mb-3">
                            <label for="arr" class="col-md-4 col-form-label text-md-end">Arrival Airport</label>

                            <div class="col-md-6">
                                <div class="form-control-plaintext">
                                    <strong>
                                        <a href="{{ route('admin.airports.show', $event->airportArr) }}">
                                            {{ $event->airportArr->name }} [{{ $event->airportArr->icao }}
                                            | {{ $event->airportArr->iata }}]
                                        </a>
                                    </strong>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Event date/time --}}
                    <div class="row mb-3">
                        <label for="eventDateTime" class="col-md-4 col-form-label text-md-end">Event date | time</label>

                        <div class="col-md-6">
                            <div class="form-control-plaintext">
                                <strong>{{ $event->startEvent->toFormattedDateString() }}
                                    | {{ $event->startEvent->format('Hi') }}z - {{ $event->endEvent->format('Hi') }}
                                    z</strong>
                            </div>
                        </div>
                    </div>

                    {{-- Booking status --}}
                    <div class="row mb-3">
                        <label for="bookingStatus" class="col-md-4 col-form-label text-md-end">Booking status</label>

                        <div class="col-md-6">
                            <div class="form-control-plaintext">
                                <strong>
                                    @if ($event->startBooking >= now())
                                        <u>Bookings</u> will <u>open</u> at
                                        <u>{{ $event->startBooking->toFormattedDateString() }}
                                            {{ $event->startBooking->format('Hi') }}
                                            z</u>
                                    @elseif($event->endBooking <= now())
                                        <u>Bookings locked</u> since
                                        <u>{{ $event->endBooking->toFormattedDateString() }}
                                            {{ $event->endBooking->format('Hi') }}
                                            z</u>
                                    @else
                                        <u>Bookings open</u> since
                                        <u>{{ $event->startBooking->toFormattedDateString() }}
                                            {{ $event->startBooking->format('Hi') }}
                                            z</u><br>
                                        Closes
                                        at {{ $event->endBooking->toFormattedDateString() }}
                                        {{ $event->endBooking->format('Hi') }}
                                        z
                                    @endif
                                </strong>
                            </div>
                        </div>
                    </div>

                    {{-- Import only? --}}
                    <div class="row mb-3">
                        <label for="importOnly" class="col-md-4 col-form-label text-md-end">
                            <abbr title="If enabled, only admins can fill in details via import script">
                                Only import?
                            </abbr>
                        </label>

                        <div class="col-md-6">
                            <div class="form-control-plaintext">
                                <strong>
                                    {{ $event->import_only ? 'Yes' : 'No' }}
                                </strong>
                            </div>
                        </div>
                    </div>

                    {{-- Show times? --}}
                    <div class="row mb-3">
                        <label for="usesTimes" class="col-md-4 col-form-label text-md-end">
                            <abbr title="If enabled, CTOT and ETA (if set in booking) will be shown">
                                Show times?
                            </abbr>
                        </label>

                        <div class="col-md-6">
                            <div class="form-control-plaintext">
                                <strong>
                                    {{ $event->uses_times ? 'Yes' : 'No' }}
                                </strong>
                            </div>
                        </div>
                    </div>

                    {{-- Multiple bookings allowed? --}}
                    <div class="row mb-3">
                        <label for="multipleBookingsAllowed" class="col-md-4 col-form-label text-md-end">
                            <abbr title="If enabled, a user is allowed to book multiple flights for this event">
                                Multiple bookings allowed?
                            </abbr>
                        </label>

                        <div class="col-md-6">
                            <div class="form-control-plaintext">
                                <strong>
                                    {{ $event->multiple_bookings_allowed ? 'Yes' : 'No' }}
                                </strong>
                            </div>
                        </div>
                    </div>

                    {{-- Is oceanic event? --}}
                    <div class="row mb-3">
                        <label for="isOceanicEvent" class="col-md-4 col-form-label text-md-end">
                            <abbr
                                title="If enabled, users can fill in a SELCAL code, and oceanic links are shown in the booking briefing">
                                Oceanic event?
                            </abbr>
                        </label>

                        <div class="col-md-6">
                            <div class="form-control-plaintext">
                                <strong>
                                    {{ $event->is_oceanic_event ? 'Yes' : 'No' }}
                                </strong>
                            </div>
                        </div>
                    </div>

                    @foreach ($event->links as $link)
                        <div class="row mb-3">
                            <label for="{{ $link->type->name . '-' . $loop->index }}"
                                class="col-md-4 col-form-label text-md-end">{{ $link->name ?? $link->type->name }}</label>

                            <div class="col-md-6">
                                <div class="form-control-plaintext"><a href="{{ $link->url }}" target="_blank">Link</a>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
@endsection
