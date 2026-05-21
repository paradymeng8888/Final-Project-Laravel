<?php

namespace Database\Seeders;

use App\Models\Coupon;
use App\Models\Discount;
use App\Models\HappyHourSchedule;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DiscountSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::where('is_owner', true)->each(function (User $owner) {
            // Staff discount (10%)
            Discount::factory()->staff()->percentage()->create([
                'owner_id' => $owner->id,
                'name' => 'Staff Discount',
                'value' => 10,
            ]);

            // Happy hour (20% off, weekdays 3–6 PM)
            $happyHour = Discount::factory()->happyHour()->percentage()->create([
                'owner_id' => $owner->id,
                'name' => 'Happy Hour',
                'value' => 20,
            ]);

            foreach (range(1, 5) as $day) {
                HappyHourSchedule::factory()->create([
                    'discount_id' => $happyHour->id,
                    'day_of_week' => $day,
                    'start_time' => '15:00:00',
                    'end_time' => '18:00:00',
                ]);
            }

            // Coupon discount with codes
            $couponDiscount = Discount::factory()->coupon()->fixed()->create([
                'owner_id' => $owner->id,
                'name' => 'Welcome Coupon',
                'value' => 2,
            ]);

            Coupon::factory(5)->create(['discount_id' => $couponDiscount->id]);
        });
    }
}
