<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LaporanComponent extends Component
{
    public $jenis_laporan = '';
    public $data_buku = [];
    public $data_peminjaman = [];
    public $data_user = [];

    public function mount()
    {
        if (auth()->user()->jenis == 'peminjam') {
            return $this->redirectRoute('home');
        }
    }

    public function generateLaporan($jenis)
    {
        $this->jenis_laporan = $jenis;
        
        if ($jenis == 'buku') {
            $this->data_buku = Buku::all();
        } elseif ($jenis == 'peminjaman') {
            $this->data_peminjaman = Peminjaman::with(['user', 'buku'])->get();
        } elseif ($jenis == 'user' && Auth::user()->jenis == 'admin') {
            $this->data_user = User::all();
        }

        // Trigger JS print after DOM updates
        $this->dispatch('printLaporan');
    }

    public function render()
    {
        return view('laporan')->layout('layouts.app', ['title' => 'Laporan']);
    }
}