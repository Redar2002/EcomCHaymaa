<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // SHOP_DEMO_DATA=false : uniquement l'administrateur et les catégories ; les produits réels
        // s'ajoutent ensuite via l'administration ou « php artisan shop:import-products ».
        $this->call(config('shop.demo_data')
            ? [UserSeeder::class, CategorySeeder::class, ProductSeeder::class, DemoOrderSeeder::class, ContactMessageSeeder::class]
            : [UserSeeder::class, CategorySeeder::class]);
    }
}
