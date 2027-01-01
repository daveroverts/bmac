<?php

namespace App\Imports;

use App\Models\Airport;
use App\Models\Event;
use App\Models\Flight;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\SimpleExcel\SimpleExcelReader;

class FlightRouteAssign
{
    /** @var Collection<string, int> */
    private Collection $airports;

    public function __construct(private readonly Event $event)
    {
    }

    public function import(UploadedFile $file): void
    {
        $rows = SimpleExcelReader::create($file->getRealPath(), $file->getClientOriginalExtension())
            ->formatHeadersUsing(fn (string $header): string => Str::slug($header, '_'))
            ->getRows()
            ->map(fn (array $row): array => array_map(
                fn (mixed $value): mixed => $value === '' ? null : $value,
                $row
            ))
            ->values()
            ->all();

        $this->validate($rows);

        $this->airports = Airport::pluck('id', 'icao');

        DB::transaction(function () use ($rows): void {
            foreach ($rows as $row) {
                $this->assignRoute($row);
            }
        });
    }

    /**
     * Saves every flight through its model, so the activity log records the change.
     *
     * @param  array<string, mixed>  $row
     */
    private function assignRoute(array $row): void
    {
        $from = $this->airports[$row['from']];
        $to = $this->airports[$row['to']];
        Flight::whereIn('booking_id', $this->event->bookings()->select('id'))
            ->whereDep($from)
            ->whereArr($to)
            ->eachById(function (Flight $flight) use ($row): void {
                // Touching the booking would extend a reservation that is about to expire.
                $flight->fill([
                    'route' => $row['route'],
                    'notes' => $row['notes'] ?? null,
                ])->save(['touch' => false]);
            });
    }

    /**
     * @param  array<int, array<mixed>>  $rows
     */
    private function validate(array $rows): void
    {
        $errors = [];

        foreach ($rows as $index => $row) {
            $validator = Validator::make($row, $this->rules());

            foreach ($validator->errors()->messages() as $attribute => $messages) {
                $errors[sprintf('%d.%s', $index, $attribute)] = $messages;
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'from'  => 'exists:airports,icao',
            'to'    => 'exists:airports,icao',
            'route' => 'nullable',
            'notes' => 'nullable',
        ];
    }
}
