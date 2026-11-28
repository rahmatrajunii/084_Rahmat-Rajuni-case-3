<div>
    <div class="auth-heading">
        <span class="eyebrow">MULAI DENGAN GRATIS</span>
        <h2>Buat ruang kerjamu</h2>
        <p>Hanya butuh sebentar untuk merapikan inventarismu.</p>
    </div>

    <form class="auth-form" wire:submit="register">
        <flux:input wire:model="name" label="Nama lengkap" placeholder="Nama kamu" autocomplete="name" required />
        <flux:error name="name" />
        <flux:input wire:model="email" type="email" label="Alamat email" placeholder="nama@email.com" autocomplete="email" required />
        <flux:error name="email" />
        <flux:input wire:model="password" type="password" label="Kata sandi" placeholder="Minimal 8 karakter" autocomplete="new-password" viewable required />
        <flux:error name="password" />
        <flux:input wire:model="password_confirmation" type="password" label="Ulangi kata sandi" placeholder="Ketik ulang kata sandi" autocomplete="new-password" viewable required />
        <flux:button type="submit" variant="primary" class="auth-submit">Buat akun <span aria-hidden="true">→</span></flux:button>
    </form>

    <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini <span aria-hidden="true">↗</span></a></p>
</div>
