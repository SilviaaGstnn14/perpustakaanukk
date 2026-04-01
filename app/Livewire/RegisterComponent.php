<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterComponent extends Component
{
    public $username;
    public $email;
    public $password;

    public function render()
    {
        // pakai view register di folder root views
       return view('register')->layout('layouts.guest');
    }

    public function daftar()
    {
        $this->validate([
            'username' => 'required|min:3|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:3',
        ]);

        $user = User::create([
            'username' => $this->username,
            'namalengkap' => $this->username, // Map username to namalengkap as well for now
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'jenis' => 'peminjam',
        ]);

        Auth::login($user);

        return redirect()->route('buku');
    }
}