<?php

namespace App\Http\Controllers\Booking;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Flight;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;
use Spatie\Activitylog\Models\Activity;

class BookingHistoryController extends Controller
{
    public function __invoke(Booking $booking): View
    {
        $activities = Activity::query()
            ->with(['causer', 'subject'])
            ->where(function (Builder $query) use ($booking): void {
                $query->whereMorphedTo('subject', $booking)
                    ->orWhere(function (Builder $query) use ($booking): void {
                        $query->where('subject_type', new Flight()->getMorphClass())
                            ->whereIn('subject_id', $booking->flights()->pluck('id'));
                    });
            })
            ->orderByDesc('id')
            ->paginate(50);

        return view('booking.admin.history', ['booking' => $booking, 'activities' => $activities]);
    }
}
