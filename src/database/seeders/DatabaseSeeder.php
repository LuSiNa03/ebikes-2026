<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Define roles
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        $pemilikRentalRole = Role::firstOrCreate(['name' => 'pemilik_rental', 'guard_name' => 'web']);
        $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

        // Truncate users to make sure "kalo ada yang lain hapus saja"
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        User::query()->delete();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        // Create Super Admin
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@gmail.com',
            'password' => Hash::make('password'),
        ]);
        $superAdmin->assignRole($superAdminRole);

        // Create Pemilik Rental
        $pemilikRental = User::create([
            'name' => 'Pemilik Rental',
            'email' => 'owner@gmail.com',
            'password' => Hash::make('password'),
        ]);
        $pemilikRental->assignRole($pemilikRentalRole);

        // Create User
        $regularUser = User::create([
            'name' => 'Fadhil Test User',
            'email' => 'fadhil@gmail.com',
            'password' => Hash::make('password'),
        ]);
        $regularUser->assignRole($userRole);
    }
}
