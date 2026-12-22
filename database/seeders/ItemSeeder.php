<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Notebook', 'price' => 3.50, 'stock' => 50],
            ['name' => 'Pen', 'price' => 1.25, 'stock' => 200],
            ['name' => 'USB Drive 32GB', 'price' => 7.00, 'stock' => 40],
            ['name' => 'Web Development Book', 'price' => 30.00, 'stock' => 10],
            ['name' => 'Headphones', 'price' => 19.90, 'stock' => 25],
            ['name' => 'Calculator', 'price' => 12.75, 'stock' => 15],
        ];

        foreach ($items as $item) {
            Item::updateOrCreate(['name' => $item['name']], $item);
        }
    }
}
