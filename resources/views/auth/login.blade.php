<div>
    <div class="auth-heading">
        <span class="eyebrow">SELAMAT DATANG KEMBALI</span>
        <h2>Masuk ke akunmu</h2>
        <p>Yuk, lanjutkan mengatur inventaris hari ini.</p>
    </div>

    <form class="auth-form" wire:submit="login">
        <flux:input wire:model="email" type="email" label="Alamat email" placeholder="nama@email.com" autocomplete="email" required />
        <flux:error name="email" />
        <flux:input wire:model="password" type="password" label="Kata sandi" placeholder="Masukkan kata sandi" autocomplete="current-password" viewable required />
        <flux:error name="password" />
        <label class="remember-row"><input type="checkbox" wire:model="remember"> <span>Ingat saya di perangkat ini</span></label>
        <flux:button type="submit" variant="primary" class="auth-submit">Masuk ke RuangStok</flux:button>
    </form>

    <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar gratis</a></p>
</div>
