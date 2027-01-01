@extends('layouts.app')

@section('content')
    <h3>{{ $booking->event->name }} | {{ __('Booking history') }}</h3>
    <hr>
    <p>
        {{ __('Callsign') }}: <strong>{{ $booking->formatted_callsign }}</strong>
        | {{ __('Pilot') }}: <strong>{{ $booking->user->pic }}</strong>
        | <a href="{{ route('admin.events.bookings.index', $booking->event) }}">{{ __('Manage bookings') }}</a>
        | <a href="{{ route('admin.events.history', $booking->event) }}">{{ __('Event history') }}</a>
    </p>
    <x-activity-history :activities="$activities" />
@endsection
