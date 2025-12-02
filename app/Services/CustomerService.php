<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\User;

class CustomerService
{
    public function getUserDetails(User $user)
    {
        return $user->only(['name', 'email', 'phone', 'city', 'date_of_birth']);
    }

    public function getUserFirstName(User $user)
    {
        $firstName = explode(' ', trim($user->name))[0];
        return $firstName;
    }

    public function getUserBookingsCount(User $user)
    {
        return $user->bookings()->count();
    }

    public function getUserActiveBookings(User $user)
    {
        return $user->bookings()->where('status', BookingStatus::CONFIRMED)->get()->count();
    }

    public function getUserTotalSpent(User $user)
    {
        return $user->bookings()->where('status', BookingStatus::COMPLETED)->sum('total_price');
    }
}
