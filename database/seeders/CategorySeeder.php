<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

// Seeds CATEGORIES ONLY. Products must still be uploaded by you through the form.
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Fairy Tales', 'Enchanted Forest', 'Potions & Spells', 'Dragons & Legends',
            'Moonlit Poetry', 'Cozy Journals', 'Tea & Candles',
        ] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
