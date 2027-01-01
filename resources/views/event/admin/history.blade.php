@extends('layouts.app')

@section('content')
    <h3>{{ $event->name }} | {{ __('History') }}</h3>
    <hr>
    <p>
        {{ __('Changes to a single booking are in the history of that booking.') }}
        <a href="{{ route('admin.events.bookings.index', $event) }}">{{ __('Manage bookings') }}</a>
    </p>
    <x-activity-history :activities="$activities" />
@endsection
