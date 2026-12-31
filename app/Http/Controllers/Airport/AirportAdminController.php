<?php

namespace App\Http\Controllers\Airport;

use App\Models\Airport;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Airport\Admin\StoreAirport;
use App\Http\Requests\Airport\Admin\UpdateAirport;

class AirportAdminController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Airport::class, 'airport');
    }

    public function index(): View
    {
        return view('airport.admin.overview');
    }

    /**
     * Return airports matching the search term as JSON for searchable selects.
     */
    public function search(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Airport::class);

        $term = (string) $request->query('q', '');

        $airports = Airport::query()
            ->when($term !== '', fn ($query) => $query->search($term))
            ->limit(50)
            ->get(['id', 'icao', 'iata', 'name']);

        return response()->json(
            $airports->map(fn (Airport $airport): array => [
                'value' => $airport->id,
                'label' => $airport->dropdownLabel(),
            ])
        );
    }

    public function create(): View
    {
        return view('airport.admin.form', ['airport' => new Airport()]);
    }

    public function store(StoreAirport $request): RedirectResponse
    {
        $airport = Airport::create($request->validated());
        flashMessage('success', __('Done'), __(':airport has been added!', ['airport' => sprintf('%s [%s | %s]', $airport->name, $airport->icao, $airport->iata)]));
        return to_route('admin.airports.index');
    }

    public function show(Airport $airport): View
    {
        return view('airport.admin.show', ['airport' => $airport]);
    }

    public function edit(Airport $airport): View
    {
        return view('airport.admin.form', ['airport' => $airport]);
    }

    public function update(UpdateAirport $request, Airport $airport): RedirectResponse
    {
        $airport->update($request->validated());
        flashMessage('success', __('Done'), __(':airport has been updated!', ['airport' => sprintf('%s [%s | %s]', $airport->name, $airport->icao, $airport->iata)]));

        return to_route('admin.airports.index');
    }

    public function destroy(Airport $airport): RedirectResponse
    {
        if ($airport->flightsDep->isEmpty()
            && $airport->flightsArr->isEmpty()
            && $airport->eventDep->isEmpty()
            && $airport->eventArr->isEmpty()) {
            $airport->delete();
            flashMessage('success', __('Done'), __(':airport has been deleted!', ['airport' => sprintf('%s [%s | %s]', $airport->name, $airport->icao, $airport->iata)]));

            return back();
        }

        flashMessage(
            'danger',
            __('Warning'),
            __(":airport could not be deleted! It's linked to another event", ['airport' => sprintf('%s [%s | %s]', $airport->name, $airport->icao, $airport->iata)])
        );
        return back();
    }

    public function destroyUnused()
    {
        $this->authorize('destroy', Airport::class);
        Airport::whereDoesntHave('flightsDep')
            ->whereDoesntHave('flightsArr')
            ->whereDoesntHave('eventDep')
            ->whereDoesntHave('eventArr')
            ->delete();

        flashMessage('success', __('Done'), __('Unused airport have been deleted!'));

        return to_route('admin.airports.index');
    }
}
