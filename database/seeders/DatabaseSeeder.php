<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ── administration (developer) ───────────────────────────────────────
        User::firstOrCreate(['email' => 'dev@sabaay.com'], [
            'name'     => 'Developer Admin',
            'password' => Hash::make('password'),
            'is_owner' => false,
        ]);

        // ── super_admin (leader, owns/manages all stores) ────────────────────
        // is_owner=true so StoreSeeder creates stores + full data for them
        User::firstOrCreate(['email' => 'owner@sabaay.com'], [
            'name'     => 'Store Owner',
            'password' => Hash::make('password'),
            'is_owner' => true,
        ]);

        // ── super_admin (platform leader — sees all stores from all owners) ──
        User::firstOrCreate(['email' => 'superadmin@sabaay.com'], [
            'name'     => 'Super Admin',
            'password' => Hash::make('password'),
            'is_owner' => false,
        ]);

        // ── store_admin (manages one store) ──────────────────────────────────
        // is_owner=true so StoreSeeder creates stores + data for them
        User::firstOrCreate(['email' => 'admin@sabaay.com'], [
            'name'     => 'Store Admin',
            'password' => Hash::make('password'),
            'is_owner' => true,
        ]);

        // ── demo staff users (assigned to admin@sabaay.com's first store) ─────
        User::firstOrCreate(['email' => 'director@sabaay.com'], [
            'name'     => 'Demo Director',
            'password' => Hash::make('password'),
            'is_owner' => false,
        ]);
        User::firstOrCreate(['email' => 'manager@sabaay.com'], [
            'name'     => 'Demo Manager',
            'password' => Hash::make('password'),
            'is_owner' => false,
        ]);
        User::firstOrCreate(['email' => 'cashier@sabaay.com'], [
            'name'     => 'Demo Cashier',
            'password' => Hash::make('password'),
            'is_owner' => false,
        ]);
        User::firstOrCreate(['email' => 'kitchen@sabaay.com'], [
            'name'     => 'Demo Kitchen',
            'password' => Hash::make('password'),
            'is_owner' => false,
        ]);
        User::firstOrCreate(['email' => 'runner@sabaay.com'], [
            'name'     => 'Demo Runner',
            'password' => Hash::make('password'),
            'is_owner' => false,
        ]);

        // Extra anonymous owner for test data variety
        User::factory()->create(['is_owner' => true]);

        $this->call([
            StoreSeeder::class,
            MenuSeeder::class,
            TableSeeder::class,
            DiscountSeeder::class,
            RoleSeeder::class,
        ]);
    }
}
