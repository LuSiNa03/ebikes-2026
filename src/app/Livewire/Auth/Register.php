<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class Register extends Component
{
    use WithFileUploads;

    public $name;
    public $email;
    public $password;
    public $password_confirmation;
    public $ktp_image;
    public $phone;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'ktp_image' => 'required|image|max:2048', // 2MB Max
        'phone' => 'required|string|min:10|max:15|regex:/^[0-9]+$/',
    ];

    public function register()
    {
        $this->validate();

        $imagePath = $this->ktp_image->store('ktp_images', 'public');

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'ktp_image' => $imagePath,
            'phone' => $this->phone,
        ]);

        $user->assignRole('user');
        $user->generateRoleCode();

        Auth::login($user);

        return redirect('/');
    }

    public function render()
    {
        return view('livewire.auth.register')->layout('components.layouts.app');
    }
}
