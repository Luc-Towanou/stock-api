<?php

namespace Database\Seeders;

use App\Models\Seller;
use App\Models\Store;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SellerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
    $storeIds = Store::pluck('id', 'code');

    $sellers = [
        ['store_id' => $storeIds['NYC-01'], 'first_name' => 'Alice', 'last_name' => 'Johnson', 'email' => 'alice.johnson@example.com', 'is_active' => true],
        ['store_id' => $storeIds['NYC-01'], 'first_name' => 'Bob', 'last_name' => 'Smith', 'email' => 'bob.smith@example.com', 'is_active' => true],
        ['store_id' => $storeIds['LAX-01'], 'first_name' => 'Carla', 'last_name' => 'Gomez', 'email' => 'carla.gomez@example.com', 'is_active' => true],
        ['store_id' => $storeIds['LAX-01'], 'first_name' => 'David', 'last_name' => 'Lee', 'email' => 'david.lee@example.com', 'is_active' => false],
        ['store_id' => $storeIds['CHI-01'], 'first_name' => 'Emma', 'last_name' => 'Brown', 'email' => 'emma.brown@example.com', 'is_active' => true],
        ['store_id' => $storeIds['CHI-01'], 'first_name' => 'Frank', 'last_name' => 'Miller', 'email' => 'frank.miller@example.com', 'is_active' => true],
    ];

    foreach ($sellers as $seller) {
        Seller::updateOrCreate(['email' => $seller['email']], $seller + ['password' => 'password']);
    }
    }
}
