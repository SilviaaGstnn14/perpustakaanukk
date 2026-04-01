<div>
    @if(Auth::user()->jenis == 'peminjam')
    
    <div class="row mt-4">
        <div class="col-12 mb-3">
            <h3>Katalog Buku</h3>
            <p class="text-muted">Temukan buku menarik untuk dipinjam.</p>
        </div>
        
        @foreach($buku as $item)
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow-sm border-0 rounded-lg">
                <div class="card-body text-center">

    <img src="{{ asset('storage/'.$item->cover) }}"
         class="img-fluid mb-3"
         style="height:150px; object-fit:cover;">

    <h5 class="card-title font-weight-bold">{{ $item->Judul }}</h5>
    <p class="card-text text-muted small mb-1">Penerbit: {{ $item->Penerbit }}</p>
    <p class="card-text text-muted small mb-2">Penulis: {{ $item->Penulis }}</p>
    <span class="badge badge-info">{{ $item->TahunTerbit }}</span>

</div>
            </div>
        </div>
        @endforeach
    </div>

    @else

    <div class="container mt-4">
        <h3>Kelola Buku</h3>

        <div class="card card-custom border-0 shadow-sm" style="border-radius:15px;">
            <div class="card-header text-white d-flex justify-content-between align-items-center" style="background:linear-gradient(45deg,#4e73df,#224abe); border-radius:15px 15px 0 0;">
                <h5 class="mb-0">Daftar Buku</h5>

                <button class="btn btn-light text-primary fw-bold btn-sm"
                        data-toggle="modal"
                        data-target="#modalBuku"
                        wire:click="resetInput">
                    + Tambah Buku
                </button>
            </div>

            <div class="card-body">
                <table class="table table-hover text-center">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Cover</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun Terbit</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($buku as $item)
                        <tr>
                            <td class="align-middle">{{ $loop->iteration }}</td>
                            <td class="align-middle">
        <img src="{{ asset('storage/'.$item->cover) }}" width="60">
    </td>
                            <td class="align-middle">{{ $item->Judul }}</td>
                            <td class="align-middle">{{ $item->Penulis }}</td>
                            <td class="align-middle">{{ $item->Penerbit }}</td>
                            <td class="align-middle"><span class="badge badge-info">{{ $item->TahunTerbit }}</span></td>
                            <td class="align-middle">
                                <button class="btn btn-warning btn-sm"
                                        wire:click="edit({{ $item->BukuID }})"
                                        data-toggle="modal"
                                        data-target="#modalBuku">
                                    Edit
                                </button>
                                <button class="btn btn-danger btn-sm"
                                        wire:click="delete({{ $item->BukuID }})">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODAL -->
        <div wire:ignore.self class="modal fade" id="modalBuku">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            @if($editMode) Edit Buku @else Tambah Buku @endif
                        </h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">

                    <form wire:submit.prevent="{{ $editMode ? 'update' : 'store' }}">

                        <input type="text"
                            wire:model="judul"
                            class="form-control mb-2"
                            placeholder="Judul Buku">

                        <input type="text"
                            wire:model="penulis"
                            class="form-control mb-2"
                            placeholder="Penulis">

                        <input type="text"
                            wire:model="penerbit"
                            class="form-control mb-2"
                            placeholder="Penerbit">

                        <input type="number"
                            wire:model="tahunTerbit"
                            class="form-control mb-2"
                            placeholder="Tahun Terbit">

                        <!-- FIX FILE -->
                        <input type="file"
                        wire:model="cover"
                        class="form-control mb-2"
                        wire:key="{{ $editMode ? 'edit-'.$bukuID : 'tambah-buku' }}">

                        <!-- ERROR BIAR KELIATAN -->
                        @error('cover') 
                            <span class="text-danger">{{ $message }}</span> 
                        @enderror

                        <!-- LOADING -->
                        <div wire:loading wire:target="cover" class="text-info mb-2">
                            Uploading...
                        </div>

                        <button type="submit" 
    class="btn btn-primary w-100" 
    wire:loading.attr="disabled" 
    wire:target="cover, store, update">
    {{ $editMode ? 'Update Buku' : 'Simpan Buku' }}
</button>

                    </form>

                </div>
                </div>
            </div>
        </div>

    </div>

    @endif
</div>