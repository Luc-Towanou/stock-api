<?php

namespace Database\Seeders;

use App\Models\Store;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
         $stores = [
        ['code' => 'NYC-01', 'name' => 'New York Downtown', 'address' => '12 Market Street, New York, NY'],
        ['code' => 'LAX-01', 'name' => 'Los Angeles Central', 'address' => '48 Sunset Avenue, Los Angeles, CA'],
        ['code' => 'CHI-01', 'name' => 'Chicago Loop', 'address' => null],
    ];

    foreach ($stores as $store) {
        Store::updateOrCreate(['code' => $store['code']], $store);
    }
    
    } 
}
