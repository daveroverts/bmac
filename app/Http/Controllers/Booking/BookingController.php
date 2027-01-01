<?php

namespace App\Http\Controllers\Booking;

use App\Models\Event;
use App\Models\Booking;
use App\Enums\EventType;
use App\Enums\BookingStatus;
use Illuminate\Http\Request;
use App\Events\BookingConfirmed;
use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\UpdateBooking;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request, Event $event): View|RedirectResponse
    {
        return view('booking.overview', ['event' => $event]);
    }

    public function show(Booking $booking): View
    {
        $this->authorize('view', $booking);

        if ($booking->event->event_type_id === EventType::MULTIFLIGHTS->value) {
            $booking->load(['flights.airportDep', 'flights.airportArr']);

            return view('booking.show_multiflights', ['booking' => $booking]);
        }

        $booking->load([
            'event.links.type',
            'flights.airportDep.links.type',
            'flights.airportDep.links.airport',
            'flights.airportArr.links.type',
            'flights.airportArr.links.airport',
        ]);

        $flight = $booking->flights->first();

        return view('booking.show', ['booking' => $booking, 'flight' => $flight]);
    }

    public function edit(Booking $booking): View|RedirectResponse
    {
        $this->authorize('edit', $booking);

        // Check if editable for BOOKED status
        if ($booking->status === BookingStatus::BOOKED && !$booking->is_callsign_editable && !$booking->is_actype_editable) {
            flashMessage('info', __('Danger'), __('You cannot edit the booking!'));

            return to_route('events.bookings.index', $booking->event);
        }

        // Show edit form
        if ($booking->event->event_type_id === EventType::MULTIFLIGHTS->value) {
            $booking->load(['flights.airportDep', 'flights.airportArr']);

            return view('booking.edit_multiflights', ['booking' => $booking]);
        }

        $booking->load([
            'event.links.type',
            'flights.airportDep.links.type',
            'flights.airportDep.links.airport',
            'flights.airportArr.links.type',
            'flights.airportArr.links.airport',
        ]);

        $flight = $booking->flights->first();

        return view('booking.edit', ['booking' => $booking, 'flight' => $flight]);
    }

    public function update(UpdateBooking $request, Booking $booking): RedirectResponse
    {
        $this->authorize('update', $booking);

        if ($booking->is_callsign_editable) {
            $booking->callsign = $request->callsign;
        }

        if ($booking->is_actype_editable) {
            $booking->acType = $request->acType;
        }

        if ($booking->event->is_oceanic_event && $request->filled('selcal')) {
            $booking->selcal = $request->selcal;
        }

        if ($booking->status === BookingStatus::RESERVED) {
            $booking->status = BookingStatus::BOOKED;
            $booking->save();
            event(new BookingConfirmed($booking, auth()->user()));
            $hasRealMailDriver = ! in_array(config('mail.default'), ['log', 'array']);
            if ($hasRealMailDriver) {
                $message = __('Your booking has been confirmed. You should shortly receive an email with your booking details. Be sure to also check your spam folder.');
            } else {
                $message = __('Your booking has been confirmed');
            }

            flashMessage(
                'success',
                __('Booking confirmed!'),
                $message
            );
        } else {
            $booking->save();
            flashMessage('success', __('Booking edited!'), __('Booking has been edited!'));
        }

        return to_route('events.bookings.index', $booking->event);
    }

}
