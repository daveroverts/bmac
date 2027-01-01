<?php

namespace App\Listeners;

use App\Events\EventBulkEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class SendEventBulkEmailNotification implements ShouldQueue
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
    public function handle(EventBulkEmail $event): void
    {
        $log = isset($event->request['testmode']) ? 'Bulk E-mail test performed' : 'Bulk E-mail';
        // A queue worker has no signed-in user, and jobs queued before v7 have no causer.
        activity()
            ->by($event->causer ?? null)
            ->on($event->event)
            ->withProperties(
                [
                    'subject' => $event->request['subject'],
                    'message' => $event->request['message'],
                ]
            )
            ->log($log);

        Notification::send($event->users, new \App\Notifications\EventBulkEmail($event->event, $event->request['subject'], $event->request['message']));
    }
}
