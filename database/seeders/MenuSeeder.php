<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\InventoryItem;
use App\Models\KitchenStation;
use App\Models\MenuItem;
use App\Models\MenuItemSize;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $owners = User::where('is_owner', true)->get();

        foreach ($owners as $owner) {
            $stores = Store::where('owner_id', $owner->id)->get();

            // Stations from the owner's first store, keyed by English name
            $stations = KitchenStation::where('store_id', $stores->first()->id)
                ->pluck('id', 'name');

            foreach ($this->menuData() as $i => $category) {
                $cat = Category::factory()->create([
                    'owner_id'   => $owner->id,
                    'name_en'    => $category['name_en'],
                    'name_kh'    => $category['name_kh'],
                    'sort_order' => $i,
                ]);

                foreach ($category['items'] as $itemData) {
                    $item = MenuItem::factory()->create([
                        'owner_id'           => $owner->id,
                        'category_id'        => $cat->id,
                        'kitchen_station_id' => $stations[$itemData['station']] ?? null,
                        'name_en'            => $itemData['name_en'],
                        'name_kh'            => $itemData['name_kh'],
                        'base_price_usd'     => $itemData['price'],
                        'prep_time_minutes'  => $itemData['prep'],
                        'is_available'       => true,
                    ]);

                    if ($itemData['sizes'] ?? false) {
                        MenuItemSize::factory()->small()->create(['menu_item_id' => $item->id, 'base_price_usd' => $item->base_price_usd * 0.8]);
                        MenuItemSize::factory()->medium()->create(['menu_item_id' => $item->id, 'base_price_usd' => $item->base_price_usd]);
                        MenuItemSize::factory()->large()->create(['menu_item_id' => $item->id, 'base_price_usd' => $item->base_price_usd * 1.3]);
                    }

                    foreach ($stores as $store) {
                        InventoryItem::factory()->create([
                            'store_id'     => $store->id,
                            'menu_item_id' => $item->id,
                        ]);
                    }
                }
            }
        }
    }

    /**
     * @return array<int, array{
     *     name_en: string,
     *     name_kh: string,
     *     items: array<int, array{
     *         name_en: string,
     *         name_kh: string,
     *         price: float,
     *         prep: int,
     *         station: string|null,
     *         sizes?: bool
     *     }>
     * }>
     */
    private function menuData(): array
    {
        return [
            [
                'name_en' => 'Main Course',
                'name_kh' => 'ម្ហូបចម្បង',
                'items'   => [
                    ['name_en' => 'Beef Lok Lak',             'name_kh' => 'លុកឡាក់សាច់គោ',        'price' => 7.50, 'prep' => 15, 'station' => 'Hot Kitchen'],
                    ['name_en' => 'Amok Fish',                'name_kh' => 'អាម៉ុកត្រី',            'price' => 6.50, 'prep' => 20, 'station' => 'Hot Kitchen'],
                    ['name_en' => 'Grilled Pork with Rice',   'name_kh' => 'បាយសាច់ជ្រូកអាំង',      'price' => 4.50, 'prep' => 12, 'station' => 'Grill Station'],
                    ['name_en' => 'Fried Rice with Chicken',  'name_kh' => 'បាយឆាសាច់មាន់',        'price' => 4.00, 'prep' => 10, 'station' => 'Hot Kitchen'],
                    ['name_en' => 'Khmer Beef Curry',         'name_kh' => 'ការីសាច់គោខ្មែរ',       'price' => 8.00, 'prep' => 25, 'station' => 'Hot Kitchen'],
                    ['name_en' => 'Stir-Fried Morning Glory', 'name_kh' => 'ត្រកួនឆា',              'price' => 3.00, 'prep' => 8,  'station' => 'Hot Kitchen'],
                    ['name_en' => 'Chicken with Ginger',      'name_kh' => 'សាច់មាន់ឆាខ្ញី',        'price' => 5.50, 'prep' => 12, 'station' => 'Hot Kitchen'],
                    ['name_en' => 'Steamed Fish with Lime',   'name_kh' => 'ត្រីចំហុយក្រូចឆ្មារ',   'price' => 9.00, 'prep' => 20, 'station' => 'Hot Kitchen'],
                ],
            ],
            [
                'name_en' => 'Noodles & Soup',
                'name_kh' => 'មី និង សម្ល',
                'items'   => [
                    ['name_en' => 'Beef Pho',              'name_kh' => 'ហ្វឺសាច់គោ',    'price' => 5.00, 'prep' => 10, 'station' => 'Hot Kitchen'],
                    ['name_en' => 'Nom Banh Chok',         'name_kh' => 'នំបញ្ចុក',       'price' => 3.50, 'prep' => 8,  'station' => 'Hot Kitchen'],
                    ['name_en' => 'Kuy Teav',              'name_kh' => 'គុយទាវ',         'price' => 3.00, 'prep' => 8,  'station' => 'Hot Kitchen'],
                    ['name_en' => 'Prawn Noodle Soup',     'name_kh' => 'គុយទាវបង្គា',    'price' => 6.00, 'prep' => 12, 'station' => 'Hot Kitchen'],
                    ['name_en' => 'Chicken Rice Porridge', 'name_kh' => 'បបរសាច់មាន់',    'price' => 3.50, 'prep' => 10, 'station' => 'Hot Kitchen'],
                    ['name_en' => 'Samlar Machu',          'name_kh' => 'សម្លម្ជូរ',      'price' => 5.00, 'prep' => 15, 'station' => 'Hot Kitchen'],
                ],
            ],
            [
                'name_en' => 'Appetizers',
                'name_kh' => 'អាហារចូល',
                'items'   => [
                    ['name_en' => 'Spring Rolls (Fried)', 'name_kh' => 'នំជ្រប់អាំង',       'price' => 4.00, 'prep' => 10, 'station' => 'Hot Kitchen'],
                    ['name_en' => 'Fresh Spring Rolls',   'name_kh' => 'នំជ្រប់ស',           'price' => 3.50, 'prep' => 5,  'station' => 'Hot Kitchen'],
                    ['name_en' => 'Grilled Corn',         'name_kh' => 'ពោតអាំង',            'price' => 1.50, 'prep' => 8,  'station' => 'Grill Station'],
                    ['name_en' => 'Beef Skewers',         'name_kh' => 'សាច់គោចាក់ដំបង',    'price' => 5.00, 'prep' => 12, 'station' => 'Grill Station'],
                    ['name_en' => 'Shrimp Chips',         'name_kh' => 'ស្រទាប់បង្គា',      'price' => 2.00, 'prep' => 3,  'station' => null],
                    ['name_en' => 'Edamame',              'name_kh' => 'សណ្ដែកប្រៃ',        'price' => 2.50, 'prep' => 5,  'station' => null],
                ],
            ],
            [
                'name_en' => 'Beverages',
                'name_kh' => 'ភេសជ្ជៈ',
                'items'   => [
                    ['name_en' => 'Sugar Cane Juice',      'name_kh' => 'ទឹកអំពៅ',      'price' => 1.50, 'prep' => 3, 'station' => 'Bar', 'sizes' => true],
                    ['name_en' => 'Fresh Coconut',         'name_kh' => 'ដូងស្រស់',      'price' => 2.00, 'prep' => 2, 'station' => 'Bar'],
                    ['name_en' => 'Iced Coffee',           'name_kh' => 'កាហ្វេទឹកកក',  'price' => 2.00, 'prep' => 5, 'station' => 'Bar', 'sizes' => true],
                    ['name_en' => 'Lemongrass Tea',        'name_kh' => 'តែស្លឹកគ្រៃ',  'price' => 1.50, 'prep' => 3, 'station' => 'Bar', 'sizes' => true],
                    ['name_en' => 'Mango Smoothie',        'name_kh' => 'ស្មូតធីស្វាយ',  'price' => 3.00, 'prep' => 5, 'station' => 'Bar', 'sizes' => true],
                    ['name_en' => 'Tamarind Juice',        'name_kh' => 'ទឹកអំពិល',      'price' => 1.50, 'prep' => 3, 'station' => 'Bar'],
                    ['name_en' => 'Draught Beer (Angkor)', 'name_kh' => 'បៀរចេញចាក',    'price' => 2.50, 'prep' => 2, 'station' => 'Bar', 'sizes' => true],
                    ['name_en' => 'Mineral Water',         'name_kh' => 'ទឹកខ្នុរ',      'price' => 0.75, 'prep' => 1, 'station' => 'Bar'],
                ],
            ],
            [
                'name_en' => 'Desserts',
                'name_kh' => 'បង្អែម',
                'items'   => [
                    ['name_en' => 'Sticky Rice with Mango',   'name_kh' => 'បាយដំណើបជាមួយស្វាយ',    'price' => 3.50, 'prep' => 5, 'station' => 'Dessert Station'],
                    ['name_en' => 'Num Ansom Chek',           'name_kh' => 'នំអន្សមចេក',             'price' => 2.00, 'prep' => 3, 'station' => 'Dessert Station'],
                    ['name_en' => 'Banana with Coconut Milk', 'name_kh' => 'ចេកដុតទឹកដោះគោ',       'price' => 2.50, 'prep' => 8, 'station' => 'Dessert Station'],
                    ['name_en' => 'Pumpkin Custard',          'name_kh' => 'សង្ខ្យាល្ពៅ',            'price' => 3.00, 'prep' => 5, 'station' => 'Dessert Station'],
                    ['name_en' => 'Palm Sugar Ice Cream',     'name_kh' => 'យាអ៊ីសក្រឹម ស្ករត្នោត', 'price' => 2.50, 'prep' => 3, 'station' => 'Dessert Station'],
                ],
            ],
        ];
    }
}
