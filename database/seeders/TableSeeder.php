<?php

namespace Database\Seeders;

use App\Models\RestaurantTable;
use App\Models\Store;
use App\Models\TableZone;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Store::all()->each(function (Store $store) {
            $indoor = TableZone::factory()->create(['store_id' => $store->id, 'name' => 'Indoor']);
            $outdoor = TableZone::factory()->create(['store_id' => $store->id, 'name' => 'Outdoor']);

            // 8 indoor tables
            for ($i = 1; $i <= 8; $i++) {
                RestaurantTable::factory()->create([
                    'store_id' => $store->id,
                    'zone_id' => $indoor->id,
                    'number' => (string) $i,
                ]);
            }

            // 4 outdoor tables
            for ($i = 9; $i <= 12; $i++) {
                RestaurantTable::factory()->create([
                    'store_id' => $store->id,
                    'zone_id' => $outdoor->id,
                    'number' => (string) $i,
                ]);
            }
        });
    }
}
