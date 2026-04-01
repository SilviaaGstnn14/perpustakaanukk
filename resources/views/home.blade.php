<div class="container-fluid py-4">
    <div class="row g-4 d-flex">

        <!-- Members -->
        <div class="col-md-3 mb-4">
            <div class="card dashboard-card bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 fw-bold text-uppercase" style="letter-spacing:1px; font-size:12px;">Peminjam Aktif</p>
                            <h3 class="fw-bold mb-0 display-4">{{ $totalUser ?? 0 }}</h3>
                        </div>
                        <div class="icon-dashboard" style="opacity:0.8;">
                            <span data-feather="users" style="width: 50px; height: 50px;"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Books -->
        <div class="col-md-3 mb-4">
            <div class="card dashboard-card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 fw-bold text-uppercase" style="letter-spacing:1px; font-size:12px;">Total Buku</p>
                            <h3 class="fw-bold mb-0 display-4">{{ $totalBuku ?? 0 }}</h3>
                        </div>
                        <div class="icon-dashboard" style="opacity:0.8;">
                            <span data-feather="book" style="width: 50px; height: 50px;"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Loans -->
        <div class="col-md-3 mb-4">
            <div class="card dashboard-card bg-warning text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 fw-bold text-uppercase" style="letter-spacing:1px; font-size:12px;">Sedang Dipinjam</p>
                            <h3 class="fw-bold mb-0 display-4">{{ $totalPeminjaman ?? 0 }}</h3>
                        </div>
                        <div class="icon-dashboard" style="opacity:0.8;">
                            <span data-feather="file" style="width: 50px; height: 50px;"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Returns -->
        <div class="col-md-3 mb-4">
            <div class="card dashboard-card bg-info text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-1 fw-bold text-uppercase" style="letter-spacing:1px; font-size:12px;">Selesai Kembali</p>
                            <h3 class="fw-bold mb-0 display-4">{{ $totalPengembalian ?? 0 }}</h3>
                        </div>
                        <div class="icon-dashboard" style="opacity:0.8;">
                            <span data-feather="check-circle" style="width: 50px; height: 50px;"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Greetings Message -->
    <div class="row mt-3">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm" style="border-radius:15px; border-left: 5px solid #007bff !important;">
                <div class="card-body p-4">
                    <h4 class="mb-2">Selamat Datang, <strong>{{ auth()->user()->username ?? 'Pengguna' }}</strong>! 👋</h4>
                    <p class="text-muted mb-0">Anda login sebagai <span class="badge badge-primary text-uppercase">{{ auth()->user()->jenis ?? 'Unknown Role' }}</span>. Kelola dan pantau seluruh sirkulasi pustaka dengan mudah melalui sistem ini.</p>
                </div>
            </div>
        </div>
    </div>
</div>