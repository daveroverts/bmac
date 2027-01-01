<?php

namespace App\Actions\Booking;

use App\Models\Booking;
use App\Models\Flight;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DeleteBookingAction
{
    /**
     * Delete a booking, and describe it on the event, because its own history page is gone afterwards.
     */
    public function handle(Booking $booking, ?User $causer): void
    {
        $booking->loadMissing(['event', 'flights.airportDep', 'flights.airportArr']);

        DB::transaction(function () use ($booking, $causer): void {
            activity()
                ->by($causer)
                ->on($booking->event)
                ->withProperties([
                    'callsign' => $booking->callsign,
                    'user_id' => $booking->user_id,
                    'flights' => $booking->flights
                        ->map(fn (Flight $flight): string => sprintf('%s - %s', $flight->airportDep->icao ?? '?', $flight->airportArr->icao ?? '?'))
                        ->implode(', '),
                ])
                ->log('Booking deleted');

            $booking->delete();
        });
    }
}
