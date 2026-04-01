<div>
<div class="container mt-4">

    <!-- CARD STATISTIK -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card p-3 text-center border-0 shadow-sm" style="border-radius:15px;">
                <h6>Total User</h6>
                <h3 class="fw-bold text-primary">{{ $user->total() }}</h3>
            </div>
        </div>
    </div>

    <!-- CARD TABLE -->
    <div class="card border-0 shadow-sm" style="border-radius:15px;">
        <div class="card-header text-white d-flex justify-content-between align-items-center" style="background:linear-gradient(45deg,#4e73df,#224abe); border-radius:15px 15px 0 0;">
            <h5 class="mb-0">Kelola User (Peminjam)</h5>
        </div>

        <div class="card-body">
            <table class="table table-hover text-center">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($user as $data)
                    <tr>
                        <td class="align-middle">{{ $loop->iteration }}</td>
                        <td class="align-middle">{{ $data->username }}</td>
                        <td class="align-middle">{{ $data->email }}</td>
                        <td class="align-middle"><span class="badge badge-info">{{ $data->jenis }}</span></td>
                        <td class="align-middle">
                            @if($data->jenis == 'peminjam')
                            <button wire:click="hapus({{ $data->id }})" class="btn btn-danger btn-sm">Hapus</button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $user->links() }}
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</div>