<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class LoginComponent extends Component
{
    public $username, $password;

    public function render()
    {
        return view('login')->layout('components.layout.login');
    }

    public function proses()
    {
        $credential = $this->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt($credential)) {
            session()->regenerate();
            if (auth()->user()->jenis == 'admin' || auth()->user()->jenis == 'petugas') {
                return redirect()->route('home');
            } else {
                return redirect()->route('buku');
            }
        }
        session()->flash('error', 'Username atau password salah!');
    }

    public function keluar()
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        return redirect('login');
    }
}