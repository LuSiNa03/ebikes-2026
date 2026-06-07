<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    public $email;
    public $password;
    public $role = 'user';

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required',
        'role' => 'required|in:user,pemilik_rental,super_admin',
    ];

    public function login()
    {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            $user = Auth::user();

            // Cek apakah akun diblokir
            if ($user->is_banned) {
                Auth::logout();
                session()->flash('error', 'Akun Anda telah diblokir. Hubungi administrator.');
                return;
            }

            if ($user->suspended_until && $user->suspended_until->isFuture()) {
                Auth::logout();
                session()->flash('error', 'Akun Anda dibekukan sementara sampai ' . $user->suspended_until->format('d M Y H:i') . '.');
                return;
            }

            if (! $user->hasRole($this->role)) {
                Auth::logout();
                session()->flash('error', 'Role yang dipilih tidak sesuai dengan akun ini.');
                return;
            }
            
            // Redirect based on roles
            if ($this->role === 'super_admin') {
                return redirect('/admin');
            } elseif ($this->role === 'pemilik_rental') {
                return redirect('/owner');
            } else {
                return redirect('/user/dashboard');
            }
        }

        session()->flash('error', 'Email atau password salah.');
    }

    public function render()
    {
        return view('livewire.auth.login')->layout('components.layouts.app');
    }
}
