<?php

namespace Database\Seeders;

use App\Models\ExchangeRate;
use App\Models\KitchenStation;
use App\Models\LoyaltyAccount;
use App\Models\Store;
use App\Models\StoreStaff;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $owners = User::where('is_owner', true)->get();
        $adminEmail = 'admin@sabaay.com';

        foreach ($owners as $owner) {
            $stores = Store::factory(2)->create(['owner_id' => $owner->id]);

            ExchangeRate::factory()->create(['owner_id' => $owner->id]);

            foreach ($stores as $store) {
                if ($owner->email === $adminEmail && $store->is($stores->first())) {
                    $this->seedDemoStaff($store);
                } else {
                    $this->seedFactoryStaff($store);
                }

                // Kitchen stations
                KitchenStation::factory()->createMany([
                    ['store_id' => $store->id, 'name' => 'Hot Kitchen',    'name_kh' => 'ផ្ទះបាយក្តៅ'],
                    ['store_id' => $store->id, 'name' => 'Grill Station',  'name_kh' => 'ស្ថានីយ៍អាំង'],
                    ['store_id' => $store->id, 'name' => 'Bar',            'name_kh' => 'បារ'],
                    ['store_id' => $store->id, 'name' => 'Dessert Station', 'name_kh' => 'ស្ថានីយ៍បង្អែម'],
                ]);
            }

            // Loyalty accounts for each owner
            LoyaltyAccount::factory(10)->create(['owner_id' => $owner->id]);
        }
    }

    /**
     * Assign named demo users to the store.
     *
     * @param  array<string, string>  $demoRoles
     */
    private function seedDemoStaff(Store $store): void
    {
        $demoRoles = [
            'director@sabaay.com' => 'director',
            'manager@sabaay.com'  => 'manager',
            'cashier@sabaay.com'  => 'cashier',
            'kitchen@sabaay.com'  => 'kitchen',
            'runner@sabaay.com'   => 'runner',
        ];

        foreach ($demoRoles as $email => $role) {
            $user = User::where('email', $email)->first();

            if ($user) {
                StoreStaff::firstOrCreate(
                    ['user_id' => $user->id, 'store_id' => $store->id],
                    ['role' => $role, 'is_active' => true],
                );
            }
        }
    }

    private function seedFactoryStaff(Store $store): void
    {
        StoreStaff::factory()->manager()->create(['store_id' => $store->id]);
        StoreStaff::factory()->cashier()->count(2)->create(['store_id' => $store->id]);
        StoreStaff::factory()->kitchen()->create(['store_id' => $store->id]);
        StoreStaff::factory()->runner()->create(['store_id' => $store->id]);
    }
}
