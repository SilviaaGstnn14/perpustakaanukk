<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\KategoriBuku;

class Kategori extends Component
{
    public $nama_kategori;
    public $kategori_id;
    public $editMode = false;

    public function render()
    {
        return view('kategori', [
            'kategori' => KategoriBuku::all()
        ]);
    }

    public function simpan()
    {
        KategoriBuku::create([
            'namakategori' => $this->nama_kategori
        ]);

        $this->reset(['nama_kategori']);
    }

    public function edit($id)
    {
        $data = KategoriBuku::find($id);

        $this->kategori_id = $id;
        $this->nama_kategori = $data->namakategori;
        $this->editMode = true;
    }

    public function update()
    {
        KategoriBuku::find($this->kategori_id)->update([
            'namakategori' => $this->nama_kategori
        ]);

        $this->reset(['nama_kategori','editMode']);
    }

    public function hapus($id)
    {
        KategoriBuku::find($id)->delete();
    }
}