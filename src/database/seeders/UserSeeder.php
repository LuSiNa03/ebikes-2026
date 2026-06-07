<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        User::query()->delete();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@gmail.com',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole('super_admin');

        $owner = User::create([
            'name' => 'Pemilik Rental',
            'email' => 'owner@gmail.com',
            'password' => Hash::make('password'),
        ]);
        $owner->assignRole('pemilik_rental');

        $user = User::create([
            'name' => 'Fadhil Test User',
            'email' => 'fadhil@gmail.com',
            'password' => Hash::make('password'),
        ]);
        $user->assignRole('user');
    }
}
