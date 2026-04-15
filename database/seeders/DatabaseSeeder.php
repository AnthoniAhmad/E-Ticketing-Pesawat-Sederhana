<?php

namespace Database\Seeders;

use App\Models\Airline;
use App\Models\Airport;
use App\Models\Flight;
use App\Models\PaymentDestination;
use App\Models\Role;
use App\Models\User;
use Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Roles
        $adminRole = Role::query()->firstOrCreate(['slug' => 'admin'], ['name' => 'Admin', 'slug' => 'admin']);
        $userRole = Role::query()->firstOrCreate(['slug' => 'user'], ['name' => 'User', 'slug' => 'user']);

        // Admin account (email: admin@anthoni.test / password: admin123)
        User::query()->updateOrCreate(['email' => 'admin@anthoni.test'], [
            'role_id' => $adminRole->id,
            'name' => 'Admin Anthoni',
            'username' => 'admin',
            'phone' => '081234567890',
            'password' => Hash::make('admin123'),
            'is_active' => true,
        ]);

        // User demo (email: user@anthoni.test / password: user12345)
        User::query()->updateOrCreate(['email' => 'user@anthoni.test'], [
            'role_id' => $userRole->id,
            'name' => 'User Demo',
            'username' => 'userdemo',
            'phone' => '089876543210',
            'password' => Hash::make('user123'),
            'is_active' => true,
        ]);

        // Airports
        $cgk = Airport::query()->firstOrCreate(['code' => 'CGK'], ['name' => 'Soekarno-Hatta', 'city' => 'Jakarta', 'country' => 'Indonesia']);
        $sub = Airport::query()->firstOrCreate(['code' => 'SUB'], ['name' => 'Juanda', 'city' => 'Surabaya', 'country' => 'Indonesia']);
        $dps = Airport::query()->firstOrCreate(['code' => 'DPS'], ['name' => 'Ngurah Rai', 'city' => 'Bali', 'country' => 'Indonesia']);

        // Airlines
        $ga = Airline::query()->firstOrCreate(['code' => 'GA'], ['name' => 'Garuda Indonesia', 'code' => 'GA']);
        $qz = Airline::query()->firstOrCreate(['code' => 'QZ'], ['name' => 'AirAsia', 'code' => 'QZ']);

        // Tujuan pembayaran (bank & e-wallet) — sesuaikan nomor rekening asli di admin / produksi
        $bankSeeds = [
            ['name' => 'BCA', 'account_name' => 'Anthoni Maskapai', 'account_number' => '1234567890', 'sort_order' => 1],
            ['name' => 'Mandiri', 'account_name' => 'Anthoni Maskapai', 'account_number' => '9876543210', 'sort_order' => 2],
            ['name' => 'BNI', 'account_name' => 'Anthoni Maskapai', 'account_number' => '5555666677', 'sort_order' => 3],
        ];
        foreach ($bankSeeds as $row) {
            PaymentDestination::query()->updateOrCreate(
                ['type' => PaymentDestination::TYPE_BANK, 'name' => $row['name']],
                [
                    'account_name' => $row['account_name'],
                    'account_number' => $row['account_number'],
                    'sort_order' => $row['sort_order'],
                    'is_active' => true,
                ]
            );
        }
        $ewSeeds = [
            ['name' => 'GoPay', 'account_name' => 'Anthoni Maskapai', 'account_number' => '081234500099', 'sort_order' => 1],
            ['name' => 'OVO', 'account_name' => 'Anthoni Maskapai', 'account_number' => '081234500088', 'sort_order' => 2],
            ['name' => 'DANA', 'account_name' => 'Anthoni Maskapai', 'account_number' => '081234500077', 'sort_order' => 3],
        ];
        foreach ($ewSeeds as $row) {
            PaymentDestination::query()->updateOrCreate(
                ['type' => PaymentDestination::TYPE_EWALLET, 'name' => $row['name']],
                [
                    'account_name' => $row['account_name'],
                    'account_number' => $row['account_number'],
                    'sort_order' => $row['sort_order'],
                    'is_active' => true,
                ]
            );
        }

        // Flights (dummy)
        Flight::query()->firstOrCreate([
            'airline_id' => $ga->id,
            'origin_airport_id' => $cgk->id,
            'destination_airport_id' => $dps->id,
            'flight_number' => 'GA-412',
            'departure_date' => now()->addDays(3)->toDateString(),
            'departure_time' => '08:30:00',
        ], [
            'arrival_time' => '11:15:00',
            'price' => 1250000,
            'capacity' => 180,
            'seats_available' => 180,
            'is_active' => true,
        ]);

        Flight::query()->firstOrCreate([
            'airline_id' => $qz->id,
            'origin_airport_id' => $sub->id,
            'destination_airport_id' => $cgk->id,
            'flight_number' => 'QZ-765',
            'departure_date' => now()->addDays(5)->toDateString(),
            'departure_time' => '15:10:00',
        ], [
            'arrival_time' => '16:45:00',
            'price' => 650000,
            'capacity' => 180,
            'seats_available' => 180,
            'is_active' => true,
        ]);
    }
}
