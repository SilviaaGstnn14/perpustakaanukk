<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\UlasanBuku;
use Illuminate\Support\Facades\Auth;

class PeminjamanComponent extends Component
{
    public $buku_id, $tanggal_pinjam, $tanggal_kembali;
    public $buktiPeminjaman = null; // untuk pop-up cetak
    public $ulasan_text, $rating;
    public $peminjaman_id_ulasan;
    public $peminjaman_kembali = null; // untuk pop-up detail kembali

    public function mount()
    {
        $this->tanggal_pinjam = date('Y-m-d');
        $this->tanggal_kembali = date('Y-m-d', strtotime('+7 days'));
    }

    // USER: Ajukan Pinjam
    public function ajukanPinjam()
    {
        $this->validate([
    'buku_id' => 'required',
    'tanggal_pinjam' => 'required|date',
    'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
]);

        $user_id = Auth::id();

        // Cek apakah buku sedang dipinjam atau menunggu persetujuan
        $sedangDipinjam = Peminjaman::where('user_id', $user_id)
            ->where('BukuID', $this->buku_id)
            ->whereIn('Status', ['Menunggu Persetujuan', 'Dipinjam', 'Mengajukan Pengembalian'])
            ->exists();

        if ($sedangDipinjam) {
            session()->flash('error', 'Anda masih meminjam atau dalam proses meminjam buku ini.');
            return;
        }

        $peminjaman = Peminjaman::create([
    'user_id' => $user_id,
    'BukuID' => $this->buku_id,
    'TanggalPinjam' => $this->tanggal_pinjam,
    'TanggalKembali' => $this->tanggal_kembali,
    'Status' => 'Menunggu Persetujuan'
]);

        // Simpan data untuk bukti peminjaman
        $this->buktiPeminjaman = Peminjaman::with('buku')->find($peminjaman->id);

        $this->reset(['buku_id', 'tanggal_pinjam', 'tanggal_kembali']);
        $this->mount();
        $this->dispatch('closeModal');
        $this->dispatch('showBuktiModal');
    }

    public function tutupBuktiModal()
    {
        $this->buktiPeminjaman = null;
        $this->dispatch('closeBuktiModal');
    }

    // ADMIN: Setuju / Tolak Pinjam
    public function setujuPinjam($id)
    {
        $p = Peminjaman::find($id);
        if ($p) {
            $p->update(['Status' => 'Dipinjam']);
        }
    }

    public function tolakPinjam($id)
    {
        $p = Peminjaman::find($id);
        if ($p) {
            $p->update(['Status' => 'Ditolak']);
        }
    }

    // USER: Buka pop-up pengembalian
    public function bukaPengembalian($id)
    {
        $this->peminjaman_kembali = Peminjaman::with('buku')->find($id);
        $this->dispatch('showKembaliModal');
    }

    // USER: Ajukan Pengembalian
    public function ajukanPengembalian($id)
    {
        $p = Peminjaman::find($id);
        if ($p && $p->Status == 'Dipinjam') {
            $p->update(['Status' => 'Mengajukan Pengembalian']);
        }
        $this->peminjaman_kembali = null;
        $this->dispatch('closeKembaliModal');
    }

    // USER: Buka Modal Ulasan
    public function bukaUlasan($id)
    {
        $this->peminjaman_id_ulasan = $id;
        $this->ulasan_text = '';
        $this->rating = 5;
        $this->dispatch('showUlasanModal');
    }

    // USER: Simpan Ulasan
    public function simpanUlasan()
    {
        $this->validate([
            'ulasan_text' => 'required',
            'rating' => 'required|numeric|min:1|max:5'
        ]);

        $p = Peminjaman::find($this->peminjaman_id_ulasan);
        if ($p) {
            UlasanBuku::create([
                'user_id' => Auth::id(),
                'BukuID' => $p->BukuID,
                'Ulasan' => $this->ulasan_text,
                'Rating' => $this->rating
            ]);
            session()->flash('message', 'Ulasan berhasil dikirim.');
        }

        $this->reset(['ulasan_text', 'rating', 'peminjaman_id_ulasan']);
        $this->dispatch('closeUlasanModal');
    }

    public function render()
    {
        $user = Auth::user();
        if ($user->jenis == 'admin' || $user->jenis == 'petugas') {
            $peminjaman = Peminjaman::with(['user', 'buku'])
                ->whereIn('Status', ['Menunggu Persetujuan', 'Dipinjam', 'Ditolak'])
                ->orderBy('created_at', 'desc')->get();
        } else {
            $peminjaman = Peminjaman::with(['user', 'buku'])
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')->get();
        }

        $buku_list = Buku::all();

        return view('peminjaman', compact('peminjaman', 'buku_list'))
            ->layout('layouts.app', ['title' => 'Peminjaman Buku']);
    }
}