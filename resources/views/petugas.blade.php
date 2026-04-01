<div>
<div class="container mt-4">

    <!-- CARD STATISTIK -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card card-custom p-3 text-center border-0 shadow-sm" style="border-radius:15px;">
                <h6>Total Petugas</h6>
                <h3 class="fw-bold text-primary">{{ $petugasData->total() }}</h3>
            </div>
        </div>
    </div>

    <!-- CARD TABLE -->
    <div class="card card-custom border-0 shadow-sm" style="border-radius:15px;">
        <div class="card-header text-white d-flex justify-content-between align-items-center" style="background:linear-gradient(45deg,#4e73df,#224abe); border-radius:15px 15px 0 0;">
            <h5 class="mb-0">Kelola Akun Petugas</h5>

            <button class="btn btn-light text-primary fw-bold"
                    data-toggle="modal"
                    data-target="#addPetugasModal">
                + Tambah Petugas
            </button>
        </div>

        <div class="card-body">
            <table class="table table-hover text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($petugasData as $data)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->username }}</td>
                        <td>{{ $data->email }}</td>
                        <td><span class="badge badge-info">{{ $data->jenis }}</span></td>
                        <td>
                            <button wire:click="hapus({{ $data->id }})" class="btn btn-danger btn-sm">Hapus</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $petugasData->links() }}
        </div>
    </div>

</div>

<!-- MODAL TAMBAH PETUGAS -->
<div class="modal fade" id="addPetugasModal" tabindex="-1" wire:ignore.self>
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Tambah Petugas</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <form wire:submit.prevent="store">
                <div class="modal-body">
                    <div class="form-group mb-2">
                        <label>Nama Petugas</label>
                        <input class="form-control" wire:model="username">
                        @error('username') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group mb-2">
                        <label>Email</label>
                        <input class="form-control" type="email" wire:model="email">
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group mb-2">
                        <label>Password</label>
                        <input type="password" class="form-control" wire:model="password">
                        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Petugas</button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
window.addEventListener('closeModal', () => {
    $('#addPetugasModal').modal('hide');
})
</script>

</div>