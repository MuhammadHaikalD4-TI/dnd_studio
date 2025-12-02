<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Services\BookingService;
use App\Services\CustomerService;
use Illuminate\Http\Client\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __construct(
        private CustomerService $customerService,
        private BookingService $bookingService,
    ) {}

    public function __invoke(Request $request)
    {
        $user = $request->user();
        $packages = Package::all();

        return Inertia::render('Dashboard', [
            'booking_stats' => [
                'bookings_count' => $this->customerService->getUserBookingsCount($user()),
                'active_bookings' => $this->customerService->getUserActiveBookings($user()),
                'total_spent' => $this->customerService->getUserTotalSpent($user()),
            ],
            'packages' => $packages,
            'latest_bookings' => fn() => $this->bookingService->getLatestForUser($user(),4),
        ]);
    }
}
