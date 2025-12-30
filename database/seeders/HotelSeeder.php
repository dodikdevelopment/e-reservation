<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Room;
use App\Models\Facility;
use App\Models\MemberProfile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class HotelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@balihotel.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
            ]
        );

        $member = User::firstOrCreate(
            ['email' => 'member@balihotel.com'],
            [
                'name' => 'John Guest',
                'password' => Hash::make('password'),
                'role' => 'member',
            ]
        );

        // Create MemberProfile for the member if it doesn't exist
        MemberProfile::firstOrCreate(
            ['user_id' => $member->id],
            [
                'full_name' => 'John Guest',
                'membership_level' => 'Gold',
                'unit_name' => 'Jasmine',
                'booking_scheme' => 'Fixed Week',
                'contract_start_date' => now(),
                'contract_end_date' => now()->addYears(20),
                'maintenance_fee' => 500000,
                'birth_date' => '1990-01-01',
                'phone' => '081234567890',
                'nation' => 'Indonesia',
                'join_date' => now(),
                'total_night_left' => 7,
            ]
        );

        // 2. Facilities
        $facilities = [
            ['name' => 'Free Wi-Fi', 'price' => 0, 'description' => 'High-speed internet access'],
            ['name' => 'Breakfast Included', 'price' => 50000, 'description' => 'Daily buffet breakfast'],
            ['name' => 'Airport Shuttle', 'price' => 150000, 'description' => 'Pick-up and drop-off service'],
            ['name' => 'Spa Access', 'price' => 200000, 'description' => 'Access to wellness center'],
            ['name' => 'Extra Bed', 'price' => 100000, 'description' => 'Additional bed for one person'],
        ];

        $facilityModels = [];
        foreach ($facilities as $f) {
            $facilityModels[] = Facility::firstOrCreate(
                ['name' => $f['name']],
                $f
            );
        }

        // 3. Rooms
        $rooms = [
            [
                'name' => 'Standard Single',
                'type' => 'Single',
                'price' => 500000,
                'description' => 'Cozy room for solo travelers.',
                'status' => 'available',
            ],
            [
                'name' => 'Deluxe Double',
                'type' => 'Double',
                'price' => 750000,
                'description' => 'Spacious room with a king-size bed.',
                'status' => 'available',
            ],
            [
                'name' => 'Family Suite',
                'type' => 'Suite',
                'price' => 1200000,
                'description' => 'Large suite perfect for families, includes living area.',
                'status' => 'available',
            ],
            [
                'name' => 'Executive Room',
                'type' => 'Deluxe',
                'price' => 950000,
                'description' => 'Premium room with city view and executive lounge access.',
                'status' => 'available',
            ],
        ];

        foreach ($rooms as $r) {
            $room = Room::firstOrCreate(
                ['name' => $r['name']],
                $r
            );

            // Attach random facilities
            $room->facilities()->sync(
                collect($facilityModels)->random(rand(2, 4))->pluck('id')->toArray()
            );
        }

        $this->command->info('Hotel data seeded successfully!');
    }
}
