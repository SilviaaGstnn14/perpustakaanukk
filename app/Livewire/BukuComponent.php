<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Buku;

class BukuComponent extends Component
{
    use WithFileUploads;

    public $buku; // simpan daftar buku
    public $judul;
    public $penulis;
    public $penerbit;
    public $tahunTerbit;
    public $bukuID;
    public $cover;

    public $editMode = false;

    public function mount()
    {
        // Load buku pertama kali
        $this->buku = Buku::latest()->get();
    }

    public function render()
    {
        return view('buku', [
            'buku' => $this->buku, // gunakan properti lokal
        ]);
    }

    public function resetInput()
    {
        $this->judul = '';
        $this->penulis = '';
        $this->penerbit = '';
        $this->tahunTerbit = '';
        $this->cover = null;
        $this->bukuID = null;
        $this->editMode = false;
    }

    // TAMBAH BUKU
    public function store()
    {
        $this->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahunTerbit' => 'required',
            'cover' => 'required|image|max:2048'
        ]);

        $path = $this->cover ? $this->cover->store('cover_buku','public') : null;

        Buku::create([
            'Judul' => $this->judul,
            'Penulis' => $this->penulis,
            'Penerbit' => $this->penerbit,
            'TahunTerbit' => $this->tahunTerbit,
            'cover' => $path
        ]);

        $this->resetInput();

        // Update properti $buku langsung supaya view rerender otomatis
        $this->buku = Buku::latest()->get();
    }

    // EDIT
    public function edit($id)
    {
        $buku = Buku::find($id);

        $this->bukuID = $buku->BukuID;
        $this->judul = $buku->Judul;
        $this->penulis = $buku->Penulis;
        $this->penerbit = $buku->Penerbit;
        $this->tahunTerbit = $buku->TahunTerbit;

        $this->editMode = true;
    }

    // UPDATE
    public function update()
    {
        $data = [
            'Judul' => $this->judul,
            'Penulis' => $this->penulis,
            'Penerbit' => $this->penerbit,
            'TahunTerbit' => $this->tahunTerbit
        ];

        if($this->cover){
            $data['cover'] = $this->cover->store('cover_buku','public');
        }

        Buku::where('BukuID', $this->bukuID)->update($data);

        $this->resetInput();

        // Update properti $buku langsung
        $this->buku = Buku::latest()->get();
    }

    // DELETE
    public function delete($id)
    {
        Buku::find($id)->delete();

        // Update properti $buku langsung
        $this->buku = Buku::latest()->get();
    }
}