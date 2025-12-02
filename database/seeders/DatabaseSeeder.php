<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Setup Roles
        $adminRole = Role::create(['name' => 'studio_owner']);
        $customerRole = Role::create(['name' => 'customer']);

        // 2. Create Specific Packages
        $this->call(PackageSeeder::class);

        // 3. Create THE Admin User (For you to login)
        $admin = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'), // Easy password for dev
        ]);
        $admin->assignRole($adminRole);

        // 4. Create THE Test Customer (For testing customer view)
        $customer = User::factory()->create([
            'name' => 'Test Customer',
            'email' => 'user@user.com',
            'password' => Hash::make('password'),
        ]);
        $customer->assignRole($customerRole);

        // 5. Generate Random Customers with Bookings
        // We fetch the packages we just created so bookings link to REAL studios
        $packages = Package::all();

        User::factory(10)->create()->each(function ($user) use ($customerRole, $packages) {
            $user->assignRole($customerRole);

            // Create 1-3 bookings for this random user
            Booking::factory(rand(1, 3))->create([
                'user_id' => $user->id,
                'package_id' => $packages->random()->id, // Pick a random real studio
                'status' => BookingStatus::PENDING, // Or random
            ]);
        });
    }
}
