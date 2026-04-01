<div class="login-container">
    <div class="login-header">
        <h2>Perpustakaan Login</h2>
    </div>

    @if(session()->has('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form wire:submit="proses">
        @csrf

    <div class="form-group">
        <input type="text" wire:model="username" class="form-control" placeholder="Username">
    </div>

    <div class="form-group">
        <input type="password" wire:model="password" class="form-control" placeholder="Password">
    </div>

    <!-- tombol login -->
    <button type="submit" class="btn btn-primary btn-login" wire:loading.attr="disabled">
        <span wire:loading.remove>Login</span>
        <span wire:loading>Authenticating...</span>
    </button>

</form>
    <!-- tombol register -->
    <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-login mt-2">
        Register
    </a>
</div>