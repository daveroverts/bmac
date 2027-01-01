<?php

namespace App\Http\Controllers\Event;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class EventHistoryController extends Controller
{
    public function __invoke(Event $event): View
    {
        $activities = Activity::query()
            ->with(['causer', 'subject'])
            ->whereMorphedTo('subject', $event)
            ->orderByDesc('id')
            ->paginate(50);

        return view('event.admin.history', ['event' => $event, 'activities' => $activities]);
    }
}
