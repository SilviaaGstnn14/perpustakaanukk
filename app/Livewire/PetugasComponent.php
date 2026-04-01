<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class PetugasComponent extends Component
{
    use WithPagination;

    public $username, $email, $password;

    public function mount()
    {
        if (auth()->user()->jenis != 'admin') {
            return $this->redirectRoute('home');
        }
    }

    public function store()
    {
        $this->validate([
            'username' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:5',
        ]);

        User::create([
            'username' => $this->username,
            'email' => $this->email,
            'password' => bcrypt($this->password),
            'jenis' => 'petugas', // Force jenis petugas
        ]);

        $this->reset(['username', 'email', 'password']);
        $this->dispatch('closeModal');
    }

    public function hapus($id)
    {
        $user = User::find($id);
        if ($user) {
            $user->delete();
        }
    }

    public function render()
    {
        return view('petugas', [
            'petugasData' => User::where('jenis', 'petugas')->paginate(10)
        ])->layout('layouts.app', [
            'title' => 'Kelola Petugas'
        ]);
    }
}