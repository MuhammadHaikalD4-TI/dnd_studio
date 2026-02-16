<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Package;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class BookingService
{
    /**
     * Create a new booking.
     */
    public function createBooking(array $validatedData, User $customer): Booking
    {
        // Check for double booking (collision detection)
        $this->checkAvailability(
            $validatedData['package_id'],
            $validatedData['start_time'],
            $validatedData['end_time']
        );

        // Calculate total price
        $validatedData['total_price'] = $this->calculateTotalPrice($validatedData);

        // Add customer ID
        $validatedData['user_id'] = $customer->id;

        // Set status to PENDING
        $validatedData['status'] = BookingStatus::PENDING;

        // Create and return the booking
        return Booking::create($validatedData);
    }

    /**
     * Check if the requested time slot is available.
     *
     * @throws \Exception if slot is not available
     */
    private function checkAvailability(int $packageId, string $startTime, string $endTime): void
    {
        $conflictingBooking = Booking::withoutGlobalScope('user')
            ->where('package_id', $packageId)
            ->whereIn('status', [BookingStatus::PENDING, BookingStatus::CONFIRMED])
            ->where(function ($query) use ($startTime, $endTime) {
                // Check for any overlap
                $query->whereBetween('start_time', [$startTime, $endTime])
                    ->orWhereBetween('end_time', [$startTime, $endTime])
                    ->orWhere(function ($q) use ($startTime, $endTime) {
                        $q->where('start_time', '<=', $startTime)
                            ->where('end_time', '>=', $endTime);
                    });
            })
            ->exists();

        if ($conflictingBooking) {
            throw new \Exception('Waktu yang dipilih sudah dibooking. Silakan pilih waktu lain.');
        }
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

    private function calculateTotalPrice(array $data): int
    {
        $package = Package::findOrFail($data['package_id']);

        $startTime = Carbon::parse($data['start_time']);
        $endTime = Carbon::parse($data['end_time']);

        $totalHours = $startTime->diffInHours($endTime);

        return $totalHours * $package->rental_per_hour;
    }

    public function getBookingByStatusForUser(array $statuses, array $orderBy): LengthAwarePaginator
    {
        $bookings = Booking::with(['package'])
            ->whereIn('status', $statuses)
            ->when($orderBy, function (Builder $query, array $orderBy) {
                foreach ($orderBy as $ops) {
                    $query->orderBy($ops["sortBy"], $ops["sortDirection"]);
                }
            })
            ->paginate(5);

        return $bookings;
    }
}
