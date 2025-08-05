<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Perahim Tara',
            'email' => 'admin@taras.com',
            'password' => 'admin123'
        ]);

        Category::insert([
            ['name' => 'Tops'],
            ['name' => 'Bottoms'],
            ['name' => 'Footwear'],
            ['name' => 'Accessories'],
        ]);

        $this->call(ProductSeeder::class);
    }
}
