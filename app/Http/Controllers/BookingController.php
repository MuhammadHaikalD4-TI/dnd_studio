<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Models\Booking;
use App\Models\Package;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\RedirectResponse;

class BookingController extends Controller
{
    public function __construct(
        protected BookingService $bookingService,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('viewAny', Booking::class);
        $statuses = [BookingStatus::PENDING, BookingStatus::CONFIRMED];
        $orderBy = [
            [
                'sortBy' => 'created_at',
                'sortDirection' => 'ASC',
            ],
            [
                'sortBy' => 'start_time',
                'sortDirection' => 'ASC',
            ]
        ];

        $bookings = $this->bookingService->getBookingByStatusForUser($statuses, $orderBy);
        dd($bookings);

        return Inertia::render('Booking/Index', [
            'bookings' => $bookings,
        ]);
    }

    public function history()
    {
        Gate::authorize('viewAny', Booking::class);
        $statuses = [
            BookingStatus::COMPLETED->value,
            BookingStatus::CANCELLED->value,
        ];
        $orderBy = [
            [
                'sortBy' => 'updated_at',
                'sortDirection' => 'DESC',
            ],
        ];

        $bookings = $this->bookingService->getBookingByStatusForUser($statuses, $orderBy);

        return Inertia::render('Booking/History', [
            'bookings' => $bookings,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create', Booking::class);

        $packages = Package::all();

        return Inertia::render('Booking/Create', [
            'packages' => $packages,
        ]);
    }

    /**
     * Get available hours for a specific package and date.
     */
    public function availableHours(Request $request)
    {
        Gate::authorize('create', Booking::class);

        $packageId = $request->input('package_id');
        $date = $request->input('date');

        // Get all bookings for this package on this date
        $bookings = Booking::withoutGlobalScope('user')
            ->where('package_id', $packageId)
            ->whereDate('start_time', $date)
            ->where('status', '!=', BookingStatus::CANCELLED)
            ->get(['start_time', 'end_time']);

        // Generate all possible hours (e.g., 08:00 to 22:00)
        $allHours = [];
        for ($hour = 8; $hour <= 22; $hour++) {
            $allHours[] = sprintf('%02d:00', $hour);
        }

        // Filter out booked hours
        $availableHours = array_filter($allHours, function ($hour) use ($bookings, $date) {
            $hourTime = strtotime("$date $hour");

            foreach ($bookings as $booking) {
                $startTime = strtotime($booking->start_time);
                $endTime = strtotime($booking->end_time);

                // Check if this hour falls within any booking
                if ($hourTime >= $startTime && $hourTime < $endTime) {
                    return false;
                }
            }

            return true;
        });

        return response()->json([
            'available_hours' => array_values($availableHours)
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        try {
            $booking = $this->bookingService->createBooking($request->validated(), $request->user());

            return redirect()->route('dashboard')->with('success', 'Booking berhasil dibuat! Kami akan segera menghubungi Anda.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat membuat booking. Silakan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBookingRequest $request, Booking $booking)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        Gate::authorize('delete', $booking);

        $isPending = $booking->status === BookingStatus::PENDING;

        if (!$isPending) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Pesanan tidak bisa dibatalkan!');
        }

        $booking->update(['status' => BookingStatus::CANCELLED]);

        return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
