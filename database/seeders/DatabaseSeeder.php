<?php

namespace Database\Seeders;

use App\Models\Customer;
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
        $maju = Customer::create(['name' => 'PT Maju Jaya', 'phone' => '081234567890', 'address' => 'Semarang']);
        $sinar = Customer::create(['name' => 'CV Sinar Logistik', 'phone' => '082233445566', 'address' => 'Surabaya']);
        Customer::create(['name' => 'UD Berkah Abadi', 'address' => 'Bandung']);

        $maju->transactions()->create(['type' => 'out', 'quantity' => 100, 'transaction_date' => '2026-12-01']);
        $maju->transactions()->create(['type' => 'in', 'quantity' => 40, 'transaction_date' => '2026-12-10']);
        $sinar->transactions()->create(['type' => 'out', 'quantity' => 60, 'transaction_date' => '2026-12-05']);
    }
}
