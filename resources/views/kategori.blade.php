<div class="container mt-4">

    <div class="card card-custom border-0 shadow-sm" style="border-radius:15px;">
        <div class="card-header text-white d-flex justify-content-between align-items-center" style="background:linear-gradient(45deg,#4e73df,#224abe); border-radius:15px 15px 0 0;">
            <h5 class="mb-0">Daftar Kategori Buku</h5>

            <button class="btn btn-light text-primary fw-bold btn-sm" data-toggle="modal" data-target="#modalTambah">
                + Tambah Kategori
            </button>
        </div>

        <div class="card-body">
            <table class="table table-hover text-center">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($kategori as $index => $k)
                    <tr>
                        <td class="align-middle">{{ $index + 1 }}</td>
                        <td class="align-middle">{{ $k->namakategori }}</td>
                        <td class="align-middle">
                            <button wire:click="edit({{ $k->KategoriBukuID }})" class="btn btn-warning btn-sm">
                                Edit
                            </button>
                            <button wire:click="hapus({{ $k->KategoriBukuID }})" class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header">
<h5 class="modal-title">Tambah Kategori</h5>
<button type="button" class="close" data-dismiss="modal">
<span>&times;</span>
</button>
</div>

<div class="modal-body">

<input type="text" wire:model="nama_kategori" class="form-control" placeholder="Nama Kategori">

</div>

<div class="modal-footer">

<button class="btn btn-secondary" data-dismiss="modal">
Batal
</button>

<button wire:click="simpan" class="btn btn-primary" data-dismiss="modal">
Simpan
</button>

</div>

</div>
</div>
</div>