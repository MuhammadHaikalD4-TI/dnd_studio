<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Studio Menari
        Package::create([
            'name' => 'Studio Menari (Dance)',
            'description' => 'Spacious room with full-wall mirrors and wooden floors, perfect for choreography.',
            'rental_per_hour' => 150000,
            'facilities' => ['Full Mirror', 'Sound System', 'AC', 'Changing Room'],
        ]);

        // 2. Studio Fashion
        Package::create([
            'name' => 'Studio Fashion (Photo)',
            'description' => 'Bright white room with cyclorama wall and professional lighting rails.',
            'rental_per_hour' => 200000,
            'facilities' => ['White Cyclorama', 'Lighting Rails', 'Makeup Station', 'WiFi'],
        ]);

        // 3. Studio Podcast
        Package::create([
            'name' => 'Studio Podcast',
            'description' => 'Soundproof room with 4 mics and mixer.',
            'rental_per_hour' => 100000,
            'facilities' => ['Soundproof', '4 Mics', 'Audio Mixer', 'AC'],
        ]);
    }
}
