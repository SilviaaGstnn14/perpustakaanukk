<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Peminjaman;
use App\Models\UlasanBuku;
use Illuminate\Support\Facades\Auth;

class PengembalianComponent extends Component
{
    // ADMIN: Setuju Pengembalian
    public function setujuPengembalian($id)
    {
        $p = Peminjaman::find($id);
        if ($p) {
            $p->update(['Status' => 'Sudah Dikembalikan']);
        }
    }

    // ADMIN: Tolak Pengembalian
    public function tolakPengembalian($id)
    {
        $p = Peminjaman::find($id);
        if ($p) {
            $p->update(['Status' => 'Ditolak Pengembalian']);
        }
    }

    // ADMIN: Hapus Ulasan
    public function hapusUlasan($id)
    {
        $ulasan = UlasanBuku::find($id);
        if ($ulasan) {
            $ulasan->delete();
        }
    }

    public function mount()
    {
        // No redirect, let peminjam see their own history
    }

    public function render()
    {
        $user = Auth::user();
        
        $query = Peminjaman::with(['user', 'buku'])
                ->whereIn('Status', ['Mengajukan Pengembalian', 'Sudah Dikembalikan', 'Ditolak Pengembalian']);

        if ($user->jenis == 'peminjam') {
            // Jika peminjam, hanya lihat data milik sendiri
            $pengembalian = $query->where('user_id', $user->id)
                ->orderBy('updated_at', 'desc')->get();
                
            $ulasan = UlasanBuku::with(['user', 'buku'])
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')->get();
        } else {
            // Jika admin/petugas, lihat semua
            $pengembalian = $query->orderBy('updated_at', 'desc')->get();
            $ulasan = UlasanBuku::with(['user', 'buku'])->orderBy('created_at', 'desc')->get();
        }

        return view('pengembalian', compact('pengembalian', 'ulasan'))
            ->layout('layouts.app', ['title' => 'Riwayat Pengembalian & Ulasan']);
    }
}