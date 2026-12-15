<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@bzhomewear.ma'],
            ['name' => 'Admin BZ', 'phone' => '0600000000', 'password' => 'password'],
        );
        $admin->forceFill(['role' => UserRole::Admin, 'email_verified_at' => now()])->save();

        if (! config('shop.demo_data')) {
            return; // boutique réelle : seulement le compte administrateur
        }

        User::updateOrCreate(
            ['email' => 'client@bzhomewear.ma'],
            ['name' => 'Salma Bennani', 'phone' => '0612345678', 'password' => 'password'],
        )->forceFill(['email_verified_at' => now()])->save();

        User::factory(6)->create();
    }
}
