<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        Item::create([
            'name' => 'Laptop',
            'price' => 1200.00,
            'stock' => 10,
        ]);

        Item::create([
            'name' => 'Keyboard',
            'price' => 45.50,
            'stock' => 25,
        ]);

        Item::create([
            'name' => 'Mouse',
            'price' => 20.00,
            'stock' => 30,
        ]);

        Item::create([
            'name' => 'Monitor',
            'price' => 350.00,
            'stock' => 15,
        ]);

        Item::create([
            'name' => 'Headphones',
            'price' => 80.00,
            'stock' => 20,
        ]);
    }
}