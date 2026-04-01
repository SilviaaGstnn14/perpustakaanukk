<nav class="col-md-2 sidebar">
<ul class="nav flex-column">

@if(auth()->user()?->jenis == 'admin' || auth()->user()?->jenis == 'petugas')
<li class="nav-item">
<a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
<span data-feather="home"></span>
Dashboard
</a>
</li>
@endif

{{-- ADMIN ONLY --}}
@if(Auth::user()?->jenis == 'admin')
<li class="nav-item">
<a class="nav-link {{ request()->routeIs('petugas') ? 'active' : '' }}" href="{{ route('petugas') }}">
<span data-feather="briefcase"></span>
Kelola Petugas
</a>
</li>
<li class="nav-item">
<a class="nav-link {{ request()->routeIs('users') ? 'active' : '' }}" href="{{ route('users') }}">
<span data-feather="users"></span>
Kelola User
</a>
</li>
@endif

{{-- ADMIN & PETUGAS --}}
@if(auth()->user()?->jenis == 'admin' || auth()->user()?->jenis == 'petugas')
<li class="nav-item">
<a class="nav-link {{ request()->routeIs('kategori') ? 'active' : '' }}" href="{{ route('kategori') }}">
<span data-feather="tag"></span>
Data Kategori
</a>
</li>
@endif

{{-- ALL USERS (Admin, Petugas, Peminjam) --}}
<li class="nav-item">
<a class="nav-link {{ request()->routeIs('buku') ? 'active' : '' }}" href="{{ route('buku') }}">
<span data-feather="book"></span>
@if(auth()->user()?->jenis == 'peminjam') Katalog Buku @else Data Buku @endif
</a>
</li>

<li class="nav-item">
<a class="nav-link {{ request()->routeIs('peminjaman') ? 'active' : '' }}" href="{{ route('peminjaman') }}">
<span data-feather="file"></span>
@if(auth()->user()?->jenis == 'peminjam') Peminjaman Saya @else Data Peminjaman @endif
</a>
</li>

<li class="nav-item">
<a class="nav-link {{ request()->routeIs('pengembalian') ? 'active' : '' }}" href="{{ route('pengembalian') }}">
<span data-feather="check-circle"></span>
@if(auth()->user()?->jenis == 'peminjam') Riwayat Pengembalian @else Data Pengembalian @endif
</a>
</li>

{{-- ADMIN & PETUGAS --}}
@if(auth()->user()?->jenis == 'admin' || auth()->user()?->jenis == 'petugas')
<li class="nav-item">
<a class="nav-link {{ request()->routeIs('laporan') ? 'active' : '' }}" href="{{ route('laporan') }}">
<span data-feather="file-text"></span>
Laporan
</a>
</li>
@endif

</ul>
</nav>