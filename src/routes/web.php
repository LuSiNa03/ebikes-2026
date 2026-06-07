<?php

use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Illuminate\Support\Facades\Response;

/* NOTE: Do Not Remove
/ Livewire asset handling if using sub folder in domain
*/

Livewire::setUpdateRoute(function ($handle) {
    return Route::post(config('app.asset_prefix') . '/livewire/update', $handle);
});

Livewire::setScriptRoute(function ($handle) {
    return Route::get(config('app.asset_prefix') . '/livewire/livewire.js', $handle);
});
/*
/ END
*/
use App\Livewire\Home;
use App\Livewire\UserDashboard;
use App\Livewire\BikeDetail;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use App\Models\Rental;

Route::get('/fix-permissions', function () {
    $role = Role::where('name', 'pemilik_rental')->first();
    if ($role) {
        $permissions = [
            'view_bike', 'view_any_bike', 'create_bike', 'update_bike', 'delete_bike', 'delete_any_bike',
            'view_rental', 'view_any_rental', 'create_rental', 'update_rental', 'delete_rental', 'delete_any_rental',
            'view_payment', 'view_any_payment', 'create_payment', 'update_payment', 'delete_payment', 'delete_any_payment',
            'panel_owner', 'page_Dashboard'
        ];
        foreach ($permissions as $p) {
            \Spatie\Permission\Models\Permission::firstOrCreate(['name' => $p, 'guard_name' => 'web']);
        }
        $role->syncPermissions($permissions);
        return "Permissions fixed for pemilik_rental!";
    }
    return "Role not found.";
});

Route::get('/fix-emails', function () {
    $allowedEmails = ['superadmin@gmail.com', 'owner@gmail.com', 'fadhil@gmail.com'];
    
    \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
    \App\Models\User::whereNotIn('email', $allowedEmails)->delete();
    \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

    $superAdminRole = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
    $pemilikRentalRole = Role::firstOrCreate(['name' => 'pemilik_rental', 'guard_name' => 'web']);
    $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

    // 1. Super Admin
    $admin = \App\Models\User::where('email', 'superadmin@gmail.com')->first();
    if (!$admin) {
        $admin = \App\Models\User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@gmail.com',
            'password' => bcrypt('password'),
        ]);
    } else {
        $admin->update(['password' => bcrypt('password')]);
    }
    $admin->syncRoles([$superAdminRole]);

    // 2. Owner
    $owner = \App\Models\User::where('email', 'owner@gmail.com')->first();
    if (!$owner) {
        $owner = \App\Models\User::create([
            'name' => 'Pemilik Rental',
            'email' => 'owner@gmail.com',
            'password' => bcrypt('password'),
        ]);
    } else {
        $owner->update(['password' => bcrypt('password')]);
    }
    $owner->syncRoles([$pemilikRentalRole]);

    // 3. User
    $user = \App\Models\User::where('email', 'fadhil@gmail.com')->first();
    if (!$user) {
        $user = \App\Models\User::create([
            'name' => 'Fadhil Test User',
            'email' => 'fadhil@gmail.com',
            'password' => bcrypt('password'),
        ]);
    } else {
        $user->update(['password' => bcrypt('password')]);
    }
    $user->syncRoles([$userRole]);

    return "Database users cleaned up! Only superadmin@gmail.com, owner@gmail.com, and fadhil@gmail.com exist now with password 'password'.";
});

// Halaman khusus customer - Owner & Admin diblokir masuk, serta dicegah jika dibanned
Route::middleware([\App\Http\Middleware\CheckBanned::class, \App\Http\Middleware\RedirectIfOwnerOrAdmin::class])->group(function () {
    Route::get('/', Home::class);
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
    Route::get('/bike/{bike}', BikeDetail::class);
});

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

// Halaman khusus customer yang sudah login
Route::middleware(['auth', \App\Http\Middleware\CheckBanned::class])->group(function () {
    Route::get('/user/dashboard', UserDashboard::class);
    Route::get('/receipt/rental/{rental}', function (Rental $rental) {
        abort_unless($rental->user_id === auth()->id() || optional($rental->bike)->user_id === auth()->id() || auth()->user()->hasRole('super_admin'), 403);

        $rental->load(['user', 'bike.owner', 'payment']);

        return view('receipts.rental', ['rental' => $rental]);
    })->name('rental.receipt');
});

