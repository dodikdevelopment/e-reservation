<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Super Admin
        \App\Models\User::factory()->create([
            'name' => 'Super Owner',
            'email' => 'super@terraeden.com',
            'password' => bcrypt('password'),
            'role' => 'super_admin',
        ]);

        // Admin
        \App\Models\User::factory()->create([
            'name' => 'Admin Staff',
            'email' => 'admin@terraeden.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Platinum Member
        $member = \App\Models\User::factory()->create([
            'name' => 'Sultan Member',
            'email' => 'platinum@terraeden.com',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);

        // Member Profile
        \App\Models\MemberProfile::create([
            'user_id' => $member->id,
            'full_name' => 'Sultan Andara',
            'membership_level' => 'Platinum',
            'unit_name' => 'Sunflower',
            'booking_scheme' => 'Full Flex',
            'contract_start_date' => now(),
            'contract_end_date' => now()->addYears(20),
            'maintenance_fee' => 600000,
            'birth_date' => '1985-05-05',
            'phone' => '081234567899',
            'nation' => 'Indonesia',
            'join_date' => now(),
            'total_night_left' => 7,
        ]);

        $this->call(HotelSeeder::class);
    }
}
