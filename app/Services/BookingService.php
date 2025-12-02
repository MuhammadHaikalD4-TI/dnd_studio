<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\User;

class BookingService
{
    /**
     * Create a new booking.
     */
    public function createBooking(array $validatedData, User $customer): Booking
    {
        // Add the customer's ID to the data
        $validatedData['user_id'] = $customer->id;

        // Create and return the booking
        return Booking::create($validatedData);
    }

    /**
     * Update an existing booking.
     */
    public function updateBooking(Booking $booking, array $validatedData): bool
    {
        // The policy check is done in the controller,
        // so this service just handles the update.
        return $booking->update($validatedData);
    }

    /**
     * Delete a booking.
     */
    public function deleteBooking(Booking $booking): ?bool
    {
        // Again, policy is in the controller.
        return $booking->delete();
    }

    public function getLatestBookings(int $count = 4)
    {
        return Booking::latest()->take($count)->get();
    }

    public function getLatestForUser(User $user, int $count = 4)
    {
        return $user->bookings()
        ->with('package')
        ->latest()
        ->take($count)
        ->get();
    }
}
