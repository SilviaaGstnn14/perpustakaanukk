<div class="login-container shadow">
    <div class="login-header">
        <h2>Register Akun</h2>
    </div>

    <form wire:submit.prevent="daftar">
        <div class="form-group">
            <input type="text" wire:model="username" class="form-control" placeholder="Username">
            @error('username') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <input type="email" wire:model="email" class="form-control" placeholder="Email">
            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <input type="password" wire:model="password" class="form-control" placeholder="Password">
            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-success btn-login" wire:loading.attr="disabled">
            <span wire:loading.remove>Daftar</span>
            <span wire:loading>Memproses...</span>
        </button>
    </form>

    <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-login mt-2">
        Kembali ke Login
    </a>
</div>