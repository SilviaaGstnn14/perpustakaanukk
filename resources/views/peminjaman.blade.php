<div>
<div class="container mt-4">
    @if(session()->has('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session()->has('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card card-custom border-0 shadow-sm" style="border-radius:15px;">
        <div class="card-header text-white d-flex justify-content-between align-items-center" style="background:linear-gradient(45deg,#4e73df,#224abe); border-radius:15px 15px 0 0;">
            <h5 class="mb-0">Data Peminjaman Buku</h5>

            @if(Auth::user()->jenis == 'peminjam')
                <button class="btn btn-light text-primary fw-bold btn-sm" data-toggle="modal" data-target="#pinjamModal">
                    + Pinjam Buku
                </button>
            @endif
        </div>

        <div class="card-body">
            <table class="table table-hover text-center">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        @if(Auth::user()->jenis != 'peminjam')
                            <th>Nama Peminjam</th>
                        @endif
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($peminjaman as $index => $p)
                    <tr>
                        <td class="align-middle">{{ $index+1 }}</td>
                        @if(Auth::user()->jenis != 'peminjam')
                            <td class="align-middle">{{ optional($p->user)->namalengkap }}</td>
                        @endif
                        <td class="align-middle">{{ optional($p->buku)->Judul }}</td>
                        <td class="align-middle">{{ $p->TanggalPinjam }}</td>
                        <td class="align-middle">{{ $p->TanggalKembali }}</td>
                        <td class="align-middle">
                            <span class="badge 
                                @if($p->Status == 'Menunggu Persetujuan') badge-warning 
                                @elseif($p->Status == 'Dipinjam') badge-primary 
                                @elseif($p->Status == 'Sudah Dikembalikan') badge-success
                                @elseif($p->Status == 'Mengajukan Pengembalian') badge-info 
                                @else badge-danger @endif">
                                {{ $p->Status }}
                            </span>
                        </td>
                        <td class="align-middle">
                            {{-- TOMBOL UNTUK ADMIN/PETUGAS --}}
                            @if(Auth::user()->jenis == 'admin' || Auth::user()->jenis == 'petugas')
                                @if($p->Status == 'Menunggu Persetujuan')
                                    <button wire:click="setujuPinjam({{ $p->id }})" class="btn btn-success btn-sm">Setuju</button>
                                    <button wire:click="tolakPinjam({{ $p->id }})" class="btn btn-danger btn-sm">Tolak</button>
                                @endif
                            @endif

                            {{-- TOMBOL UNTUK USER (Peminjam) --}}
                            @if(Auth::user()->jenis == 'peminjam')
                                @if($p->Status == 'Dipinjam' || str_contains($p->Status, 'Ditolak Pengembalian'))
                                    <button wire:click="bukaPengembalian({{ $p->id }})" class="btn btn-warning btn-sm">Dikembalikan</button>
                                @endif
                                
                                @if($p->Status == 'Sudah Dikembalikan')
                                    <button wire:click="bukaUlasan({{ $p->id }})" class="btn btn-info btn-sm">Ulasan</button>
                                @endif
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Form Pinjam (User) --}}
<div wire:ignore.self class="modal fade" id="pinjamModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Form Peminjaman Buku</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <div class="modal-body">
                <form wire:submit.prevent="ajukanPinjam">
                    <div class="form-group">
                        <label>Pilih Buku</label>
                        <select wire:model="buku_id" class="form-control" required>
                            <option value="">-- Pilih Buku --</option>
                            @foreach($buku_list as $buku)
                                <option value="{{ $buku->BukuID }}">{{ $buku->Judul }} - {{ $buku->Penulis }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Pinjam</label>
                        <input type="date" wire:model="tanggal_pinjam" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Pengembalian</label>
                        <input type="date" wire:model="tanggal_kembali" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Ajukan Pinjam</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Modal Bukti Peminjaman (Cetak) --}}
@if($buktiPeminjaman)
<div class="modal show d-block" style="background: rgba(0,0,0,0.5);">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Bukti Peminjaman</h5>
                <button type="button" class="close" wire:click="tutupBuktiModal">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="areaCetak">
                <div class="text-center mb-4">
                    <h5>PERPUSTAKAAN</h5>
                    <p>Bukti Pengajuan Peminjaman</p>
                </div>
                <table class="table table-borderless table-sm">
                    <tr><td>Judul Buku</td><td>: <strong>{{ optional($buktiPeminjaman->buku)->Judul }}</strong></td></tr>
                    <tr><td>Penulis</td><td>: {{ optional($buktiPeminjaman->buku)->Penulis }}</td></tr>
                    <tr><td>Penerbit</td><td>: {{ optional($buktiPeminjaman->buku)->Penerbit }}</td></tr>
                    <tr><td>Tanggal Pinjam</td><td>: {{ $buktiPeminjaman->TanggalPinjam }}</td></tr>
                    <tr><td>Tanggal Kembali</td><td>: {{ $buktiPeminjaman->TanggalKembali }}</td></tr>
                    <tr><td>Status</td><td>: {{ $buktiPeminjaman->Status }}</td></tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" wire:click="tutupBuktiModal">Tutup</button>
                <button type="button" class="btn btn-success" onclick="printArea('areaCetak')">Cetak</button>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Modal Ajukan Pengembalian --}}
@if($peminjaman_kembali)
<div class="modal show d-block" style="background: rgba(0,0,0,0.5);">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Pengembalian Buku</h5>
                <button type="button" class="close" wire:click="$set('peminjaman_kembali', null)">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Anda yakin ingin mengajukan pengembalian untuk buku berikut?</p>
                <ul>
                    <li>Judul: {{ optional($peminjaman_kembali->buku)->Judul }}</li>
                    <li>Penulis: {{ optional($peminjaman_kembali->buku)->Penulis }}</li>
                    <li>Penerbit: {{ optional($peminjaman_kembali->buku)->Penerbit }}</li>
                    <li>Tanggal Pinjam: {{ $peminjaman_kembali->TanggalPinjam }}</li>
                    <li>Tanggal Kembali: {{ $peminjaman_kembali->TanggalKembali }}</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" wire:click="$set('peminjaman_kembali', null)">Batal</button>
                <button type="button" class="btn btn-primary" wire:click="ajukanPengembalian({{ $peminjaman_kembali->id }})">Ajukan Pengembalian</button>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Modal Ulasan --}}
<div wire:ignore.self class="modal fade" id="ulasanModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Beri Ulasan Buku</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form wire:submit.prevent="simpanUlasan">
                    <div class="form-group">
                        <label>Rating (1-5)</label>
                        <input type="number" wire:model="rating" class="form-control" min="1" max="5" required>
                    </div>
                    <div class="form-group">
                        <label>Ulasan</label>
                        <textarea wire:model="ulasan_text" class="form-control" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-info">Kirim Ulasan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    window.addEventListener('closeModal', event => {
        $('#pinjamModal').modal('hide');
    });
    window.addEventListener('closeUlasanModal', event => {
        $('#ulasanModal').modal('hide');
    });
    window.addEventListener('showUlasanModal', event => {
        $('#ulasanModal').modal('show');
    });
    function printArea(areaId) {
        var printContents = document.getElementById(areaId).innerHTML;
        var originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
        window.location.reload(); 
    }
</script>
</div>