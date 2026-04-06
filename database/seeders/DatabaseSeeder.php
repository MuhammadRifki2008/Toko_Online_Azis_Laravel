<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Category::create([
            'id' => 1,
            'name' => 'Electronics'
        ]);

        Category::create([
            'id' => 2,
            'name' => 'Books'
        ]);

        Product::create([
            'name' => 'Laptop',
            'price' => 1500,
            'stock' => 10,
            'Category_id' => 1,
            'deskripsi' => 'Mantaps'
        ]);

        Product::create([
            'name' => 'Novel',
            'price' => 1000,
            'stock' => 10,
            'Category_id' => 2,
            'deskripsi' => 'Mintips'
        ]);

    }
}
