@extends('layouts.app')

@section('content')
    <x-forms.alert />
    @include('layouts.alert')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    {{ $booking->event->name }} | {{ __('Edit Booking') }}
                    | <a href="{{ route('admin.bookings.history', $booking) }}">{{ __('History') }}</a>
                </div>

                <div class="card-body">
                    <x-form :action="route('admin.bookings.update', $booking)" method="PATCH">
                        <x-forms.form-group name="is_callsign_editable" :label="__('Callsign editable?')" inline>
                            <x-forms.radio name="is_callsign_editable" value="0" :label="__('No')" inline required
                                           :should-be-checked="old('is_callsign_editable', $booking->is_callsign_editable) == 0" />
                            <x-forms.radio name="is_callsign_editable" value="1" :label="__('Yes')" inline required
                                           :should-be-checked="old('is_callsign_editable', $booking->is_callsign_editable) == 1" />
                            <x-slot:help>
                                {{ __('Choose if you want the Callsign to be editable by the users. This can be useful if you imported aircraft types only, and want the user to fly under their own callsign') }}
                            </x-slot:help>
                        </x-forms.form-group>

                        <x-forms.form-group name="is_actype_editable" :label="__('Aircraft code editable?')" inline>
                            <x-forms.radio name="is_actype_editable" value="0" :label="__('No')" inline required
                                           :should-be-checked="old('is_actype_editable', $booking->is_actype_editable) == 0" />
                            <x-forms.radio name="is_actype_editable" value="1" :label="__('Yes')" inline required
                                           :should-be-checked="old('is_actype_editable', $booking->is_actype_editable) == 1" />
                            <x-slot:help>
                                {{ __('Choose if you want the Aircraft Code to be editable by the users. This can be useful if you imported callsigns only, and want the user to choose an aircraft of their choice') }}
                            </x-slot:help>
                        </x-forms.form-group>

                        <div class="row">
                            <div class="col-md-6">
                                <x-forms.input name="callsign" :label="__('Callsign')" maxlength="7" :value="$booking->callsign" />
                            </div>
                            <div class="col-md-6">
                                <x-forms.input name="acType" :label="__('Aircraft code')" minlength="3" maxlength="4" :value="$booking->acType" />
                            </div>
                        </div>

                        <x-forms.form-group inline>
                            <x-forms.input name="ctot" type="time" :value="$flight->ctot?->format('H:i')" input-group-class="pe-2">
                                <x-slot:label>
                                    <i class="fa fa-clock"></i> CTOT
                                </x-slot:label>
                                <x-slot:append>
                                    z
                                </x-slot:append>
                            </x-forms.input>
                            <x-forms.input name="eta" type="time" :value="$flight->eta?->format('H:i')">
                                <x-slot:label>
                                    <i class="fa fa-clock"></i> ETA
                                </x-slot:label>
                                <x-slot:append>
                                    z
                                </x-slot:append>
                            </x-forms.input>
                        </x-forms.form-group>

                        <div class="row">
                            <div class="col-md-6">
                                <x-forms.airport-select name="dep" :label="__('Departure airport')" :placeholder="__('Search by name or code...')" required
                                    :value="$flight->dep" />
                            </div>
                            <div class="col-md-6">
                                <x-forms.airport-select name="arr" :label="__('Arrival airport')" :placeholder="__('Search by name or code...')" required
                                    :value="$flight->arr" />
                            </div>
                        </div>

                        <x-forms.form-group name="pic" :label="__('PIC')">
                            {{ $booking->user ? $booking->user->pic : '-' }}
                        </x-forms.form-group>

                        <x-forms.textarea name="route" :label="__('Route')" :value="$flight->route" />

                        @if ($booking->event->is_oceanic_event)
                            <x-forms.input name="oceanicTrack" :label="__('Track')" maxlength="2" :value="$flight->oceanicTrack" />
                        @endif

                        <x-forms.input name="oceanicFL" :label="$booking->event->is_oceanic_event ? __('Oceanic Entry Level') : __('Cruise FL')" :value="$flight->oceanicFL">
                            <x-slot:prepend>
                                FL
                            </x-slot:prepend>
                        </x-forms.input>

                        <x-forms.textarea name="notes" :label="__('Notes')" :value="$flight->notes" />

                        @if ($booking->user_id)
                            <x-forms.textarea name="message" :label="__('Message')" />

                            <x-forms.form-group>
                                <x-forms.checkbox name="notify_user" :label="__('Notify user?')" />
                            </x-forms.form-group>
                        @endif

                        <x-forms.button type="submit">
                            <i class="fas fa-check"></i> {{ __('Update') }}
                        </x-forms.button>
                    </x-form>
                </div>
            </div>
        </div>
    </div>
@endsection
