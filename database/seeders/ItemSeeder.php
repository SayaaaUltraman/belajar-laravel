<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Item::create([
            'name' => 'Laptop Asus Rog',
            'qty' => 10,
            'price' => 15000000,
        ]);

        Item::create([
            'name' => 'Mouse Logitech G Pro1',
            'qty' => 25,
            'price' => 1200000,
        ]);

        Item::create([
            'name' => 'Keyboard Mechanical',
            'qty' => 15,
            'price' => 850000,
        ]);
    }
}
