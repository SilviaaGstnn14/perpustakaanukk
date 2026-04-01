<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\UlasanBuku;

class HomeComponent extends Component
{
    public function render()
    {
        if (auth()->user()->jenis == 'peminjam') {
            return redirect()->route('buku');
        }
        $totalUser = User::where('jenis', 'peminjam')->count();
        $totalBuku = Buku::count();
        $totalPeminjaman = Peminjaman::where('Status', 'Dipinjam')->count();
        $totalPengembalian = Peminjaman::where('Status', 'Sudah Dikembalikan')->count();

        return view('home', compact('totalUser', 'totalBuku', 'totalPeminjaman', 'totalPengembalian'))->layoutData([
            'title' => 'Dashboard'
        ]);
    }
}