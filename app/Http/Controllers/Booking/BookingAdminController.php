<?php

namespace App\Http\Controllers\Booking;

use App\Actions\Booking\CreateBookingsAction;
use App\Actions\Booking\DeleteBookingAction;
use App\Actions\Booking\UpdateBookingAction;
use App\Events\BookingDeleted;
use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\Admin\StoreBooking;
use App\Http\Requests\Booking\Admin\UpdateBooking;
use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingAdminController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Booking::class, 'booking');
    }

    public function index(Event $event): View
    {
        return view('booking.admin.overview', ['event' => $event]);
    }

    public function create(Event $event, Request $request): View|RedirectResponse
    {
        if (! $event->allowsManualBookings()) {
            return $this->redirectToImport($event);
        }

        $bulk = $request->bulk;

        return view('booking.admin.create', ['event' => $event, 'bulk' => $bulk]);
    }

    public function store(StoreBooking $request, CreateBookingsAction $action): RedirectResponse
    {
        $event = Event::findOrFail($request->id);

        if (! $event->allowsManualBookings()) {
            return $this->redirectToImport($event);
        }

        $count = $action->handle($request, $event);

        if ($count > 0) {
            activity()
                ->by(auth()->user())
                ->on($event)
                ->withProperties(['count' => $count])
                ->log('Slots created');
        }

        if ($request->bulk) {
            flashMessage('success', __('Done'), __(':count slots have been created!', ['count' => $count]));
        } else {
            flashMessage('success', __('Done'), __('Slot created'));
        }

        return to_route('admin.events.bookings.index', $event);
    }

    private function redirectToImport(Event $event): RedirectResponse
    {
        flashMessage('danger', __('Danger'), __('Slots for this event type can only be added via import'));

        return to_route('admin.events.bookings.import.create', $event);
    }

    public function edit(Booking $booking): View|RedirectResponse
    {
        if ($booking->event->endEvent >= now()) {
            $flight = $booking->flights()->first();

            return view('booking.admin.edit', ['booking' => $booking, 'flight' => $flight]);
        }

        flashMessage('danger', __('Danger'), __('Booking can no longer be edited'));

        return back();
    }

    public function update(UpdateBooking $request, Booking $booking, UpdateBookingAction $action): RedirectResponse
    {
        $action->handle($request, $booking);

        flashMessage('success', __('Booking changed'), __('Booking has been changed!'));

        return to_route('admin.events.bookings.index', $booking->event);
    }

    public function destroy(Booking $booking, DeleteBookingAction $action): RedirectResponse
    {
        if ($booking->event->endEvent >= now()) {
            if ($booking->user_id) {
                event(new BookingDeleted($booking->event, $booking->user));
            }

            $action->handle($booking, auth()->user());
            flashMessage('success', __('Booking deleted!'), __('Booking has been deleted.'));

            return to_route('admin.events.bookings.index', $booking->event);
        }

        flashMessage('danger', __('Danger'), __('Booking can no longer be deleted'));

        return back();
    }

    public function destroyAll(Event $event): RedirectResponse
    {
        if ($event->endEvent <= now()) {
            flashMessage('danger', __('Danger'), __('Booking can no longer be deleted'));

            return back();
        }

        $count = $event->bookings()->delete();

        activity()
            ->by(auth()->user())
            ->on($event)
            ->withProperties(['count' => $count])
            ->log('Delete all bookings');

        flashMessage('success', __('Bookings deleted'), __('All bookings have been deleted'));

        return to_route('admin.events.index');
    }
}
