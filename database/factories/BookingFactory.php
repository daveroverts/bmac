<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    #[\Override]
    protected $model = Booking::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'event_id' => Event::factory()->create(),
        ];
    }

    /**
     * Indicate that the booking is unassigned.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function unassigned()
    {
        return $this->state(fn (): array => [
            'status' => BookingStatus::UNASSIGNED,
        ]);
    }

    /**
     * Indicate that the booking is reserved.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function reserved()
    {
        return $this->state(fn (): array => [
            'status' => BookingStatus::RESERVED,
        ]);
    }

    /**
     * Indicate that the booking is booked.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function booked()
    {
        return $this->state(fn (): array => [
            'status' => BookingStatus::BOOKED,
        ]);
    }
}
