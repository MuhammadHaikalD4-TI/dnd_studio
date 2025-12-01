<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    /** @use HasFactory<\Database\Factories\PackageFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'facilities' => 'array',
            'rental_per_hour' => 'integer',
        ];
    }

    /**
     * Get the Bookings for this Package.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'package_id');
    }
}
