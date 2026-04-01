<div>
<div class="container mt-4">

    <div class="card card-custom border-0 shadow-sm mb-5" style="border-radius:15px;">
        <div class="card-header text-white" style="background:linear-gradient(45deg,#4e73df,#224abe); border-radius:15px 15px 0 0;">
            <h5 class="mb-0">Data Pengembalian Buku</h5>
        </div>
        <div class="card-body">
            <table class="table table-hover text-center">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Peminjam</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengembalian as $index => $p)
                    <tr>
                        <td class="align-middle">{{ $index+1 }}</td>
                        <td class="align-middle">{{ optional($p->user)->username }}</td>
                        <td class="align-middle">{{ optional($p->buku)->Judul }}</td>
                        <td class="align-middle">{{ $p->TanggalPinjam }}</td>
                        <td class="align-middle">{{ $p->TanggalKembali }}</td>
                        <td class="align-middle">
                            <span class="badge 
                                @if($p->Status == 'Mengajukan Pengembalian') badge-warning 
                                @elseif($p->Status == 'Sudah Dikembalikan') badge-success
                                @elseif(str_contains($p->Status, 'Ditolak Pengembalian')) badge-danger 
                                @else badge-secondary @endif">
                                {{ $p->Status }}
                            </span>
                        </td>
                        <td class="align-middle">
                            @if(Auth::user()->jenis == 'admin' || Auth::user()->jenis == 'petugas')
                                @if($p->Status == 'Mengajukan Pengembalian')
                                    <button wire:click="setujuPengembalian({{ $p->id }})" class="btn btn-success btn-sm">Setuju</button>
                                    <button wire:click="tolakPengembalian({{ $p->id }})" class="btn btn-danger btn-sm">Tolak</button>
                                @else
                                    <span class="text-muted small">Selesai</span>
                                @endif
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada data pengembalian</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>


    <div class="card card-custom border-0 shadow-sm" style="border-radius:15px;">
        <div class="card-header text-white" style="background:linear-gradient(45deg,#17a2b8,#138496); border-radius:15px 15px 0 0;">
            <h5 class="mb-0">Data Ulasan Buku</h5>
        </div>
        <div class="card-body">
            <table class="table table-hover text-center">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Pemberi Ulasan</th>
                        <th>Buku</th>
                        <th>Ulasan</th>
                        <th>Rating</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ulasan as $index => $u)
                    <tr>
                        <td class="align-middle">{{ $index+1 }}</td>
                        <td class="align-middle">{{ optional($u->user)->username }}</td>
                        <td class="align-middle">{{ optional($u->buku)->Judul }}</td>
                        <td class="align-middle">{{ $u->Ulasan }}</td>
                        <td class="align-middle"><span class="text-warning">★</span> {{ $u->Rating }} / 5</td>
                        <td class="align-middle">
                            <button wire:click="hapusUlasan({{ $u->id }})" class="btn btn-danger btn-sm">Hapus</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada ulasan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>