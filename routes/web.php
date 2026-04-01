    <?php

    use Illuminate\Support\Facades\Route;
    use App\Livewire\HomeComponent;
    use App\Livewire\LoginComponent;
    use App\Livewire\UserComponent;
    use App\Livewire\PetugasComponent;
    use App\Livewire\BukuComponent;
    use App\Livewire\Kategori;
    use App\Livewire\PeminjamanComponent;
    use App\Livewire\PengembalianComponent;
    use App\Livewire\LaporanComponent;
    use App\Livewire\RegisterComponent;

    // Landing
    Route::get('/', function () {
        return view('landing');
    });

    // Login
    Route::get('/login', LoginComponent::class)->name('login');

    // Register
Route::get('/register', RegisterComponent::class)->name('register');

    // Home
    Route::get('/home', HomeComponent::class)
        ->name('home')
        ->middleware('auth');

    // Logout
    Route::get('/logout', [LoginComponent::class,'keluar'])
        ->name('logout');


    // USER
    Route::get('/user', UserComponent::class)
        ->name('users')
        ->middleware('auth');


    // PETUGAS
    Route::get('/petugas', PetugasComponent::class)
        ->name('petugas')
        ->middleware('auth');


    // KATEGORI
    Route::get('/kategori', Kategori::class)
        ->name('kategori')
        ->middleware('auth');


    // BUKU
    Route::get('/buku', BukuComponent::class)
        ->name('buku')
        ->middleware('auth');


    // PEMINJAMAN
    Route::get('/peminjaman', PeminjamanComponent::class)
        ->name('peminjaman')
        ->middleware('auth');


    // PENGEMBALIAN
    Route::get('/pengembalian', PengembalianComponent::class)
        ->name('pengembalian')
        ->middleware('auth');


    // LAPORAN
    Route::get('/laporan', LaporanComponent::class)
        ->name('laporan')
        ->middleware('auth');