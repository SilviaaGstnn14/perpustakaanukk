<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class UserComponent extends Component
{
    use WithPagination;

    public $username, $email, $password, $jenis;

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
            'jenis' => 'required'
        ]);

        User::create([
            'username' => $this->username,
            'email' => $this->email,
            'password' => bcrypt($this->password),
            'jenis' => $this->jenis,
        ]);

        $this->reset();

        $this->dispatch('closeModal'); // auto tutup modal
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
        return view('user', [
            'user' => User::where('jenis', 'peminjam')->paginate(10)
        ])->layout('layouts.app', [
            'title' => 'Kelola User'
        ]);
    }
}