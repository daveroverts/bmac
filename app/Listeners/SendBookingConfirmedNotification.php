<?php

namespace App\Listeners;

use App\Events\BookingConfirmed;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendBookingConfirmedNotification implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(BookingConfirmed $event): void
    {
        // A queue worker has no signed-in user, and jobs queued before v7 have no causer.
        activity()
            ->by($event->causer ?? null)
            ->on($event->booking)
            ->log('Flight booked');

        $event->booking->user->notify(new \App\Notifications\BookingConfirmed($event->booking));
    }
}
