<div class="container mt-4">

    <h3>Laporan Perpustakaan</h3>

    <div class="card card-custom border-0 shadow-sm mt-3" style="border-radius:15px;">
        <div class="card-header text-white" style="background:linear-gradient(45deg,#4e73df,#224abe); border-radius:15px 15px 0 0;">
            <h5 class="mb-0">Pilih Laporan untuk Dicetak</h5>
        </div>
        <div class="card-body">
            <button wire:click="generateLaporan('buku')" class="btn btn-primary m-1 shadow-sm">
                <span data-feather="book"></span> Cetak Data Buku
            </button>

            <button wire:click="generateLaporan('peminjaman')" class="btn btn-success m-1 shadow-sm">
                <span data-feather="file"></span> Cetak Peminjaman & Pengembalian
            </button>

            @if(Auth::user()->jenis == 'admin')
            <button wire:click="generateLaporan('user')" class="btn btn-info m-1 text-white shadow-sm">
                <span data-feather="users"></span> Cetak Data User
            </button>
            @endif
        </div>
    </div>

    {{-- Area Cetak --}}
    @if($jenis_laporan)
    <div id="areaCetak" class="mt-5 p-4 bg-white" style="display: none;">
        <div class="text-center mb-4">
            <h2>LAPORAN PERPUSTAKAAN</h2>
            @if($jenis_laporan == 'buku') <h4>Data Buku</h4> @endif
            @if($jenis_laporan == 'peminjaman') <h4>Data Peminjaman & Pengembalian</h4> @endif
            @if($jenis_laporan == 'user') <h4>Data User</h4> @endif
            <p>Tanggal Cetak: {{ date('d-m-Y H:i') }}</p>
            <hr>
        </div>

        @if($jenis_laporan == 'buku')
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun Terbit</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data_buku as $index => $b)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $b->Judul }}</td>
                    <td>{{ $b->Penulis }}</td>
                    <td>{{ $b->Penerbit }}</td>
                    <td>{{ $b->TahunTerbit }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        @if($jenis_laporan == 'peminjaman')
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data_peminjaman as $index => $p)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ optional($p->user)->username }}</td>
                    <td>{{ optional($p->buku)->Judul }}</td>
                    <td>{{ $p->TanggalPinjam }}</td>
                    <td>{{ $p->TanggalKembali }}</td>
                    <td>{{ $p->Status }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        @if($jenis_laporan == 'user')
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama User</th>
                    <th>Email</th>
                    <th>Role</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data_user as $index => $u)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $u->username }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->jenis }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
    @endif

    <script>
        window.addEventListener('printLaporan', event => {
            document.getElementById('areaCetak').style.display = 'block';
            var printContents = document.getElementById('areaCetak').innerHTML;
            var originalContents = document.body.innerHTML;
            
            document.body.innerHTML = printContents;
            window.print();
            
            // Restore original contents and reload to prevent Livewire DOM confusion
            document.body.innerHTML = originalContents;
            window.location.reload(); 
        });
    </script>
</div>