<div>
    <section class="page-intro">
        <div>
            <span class="eyebrow">RINGKASAN INVENTARIS</span>
            <h1>Inventaris yang <em>terkendali.</em></h1>
            <p>Pantau semua barang, stok, dan kebutuhan restock dalam satu tampilan.</p>
        </div>
        <div class="intro-date"><span class="date-icon">✳</span><span>Hari ini<br><strong>{{ now()->format('d M Y') }}</strong></span></div>
    </section>

    <section class="stats-grid" aria-label="Statistik inventaris">
        <article class="stat-card stat-card-dark">
            <div class="stat-top"><span>BARANG AKTIF</span><span class="stat-icon">▦</span></div>
            <div class="stat-number">{{ number_format($stats['active_count'], 0, ',', '.') }}</div>
            <div class="stat-foot"><span class="stat-dot"></span>Terdaftar di inventaris</div>
        </article>
        <article class="stat-card">
            <div class="stat-top"><span>TOTAL UNIT</span><span class="stat-icon stat-icon-navy">◈</span></div>
            <div class="stat-number">{{ number_format($stats['total_units'], 0, ',', '.') }}<small> pcs</small></div>
            <div class="stat-foot"><span class="stat-dot dot-navy"></span>Barang yang tersedia</div>
        </article>
    </section>

    <section class="inventory-panel" id="inventaris">
        <div class="panel-heading">
            <div>
                <span class="eyebrow">RUANG PENYIMPANAN</span>
                <h2>{{ $filter === 'archived' ? 'Arsip barang' : 'Semua barang' }} <span class="item-total">{{ $filter === 'archived' ? $stats['archived_count'] : $stats['active_count'] }}</span></h2>
            </div>
            @if ($filter !== 'archived')
                <flux:button variant="primary" wire:click="openCreate" class="add-item-button"><span class="plus">+</span> Tambah barang</flux:button>
            @endif
        </div>

        @if ($showForm)
            <form class="item-form" wire:submit="save">
                <div class="form-heading">
                    <div><span class="eyebrow">{{ $editingId ? 'PERBARUI DATA' : 'BARANG BARU' }}</span><h3>{{ $editingId ? 'Edit barang' : 'Tambah barang ke inventaris' }}</h3></div>
                    <button class="form-close" type="button" wire:click="closeForm" aria-label="Tutup form">×</button>
                </div>
                <div class="form-grid grid grid-cols-1 sm:grid-cols-3">
                    <flux:input wire:model="name" label="Nama barang" placeholder="Contoh: Laptop Lenovo" required />
                    <flux:input wire:model="location" label="Lokasi penyimpanan" placeholder="Contoh: Gudang A-01" required />
                    <flux:input wire:model="quantity" type="number" min="0" label="Jumlah stok" required />
                    <div class="notes-field">
                        <flux:textarea wire:model="notes" label="Catatan" placeholder="Tambahkan catatan bila diperlukan" rows="2" />
                    </div>
                </div>
                <div class="form-actions">
                    <flux:button type="button" variant="ghost" wire:click="closeForm">Batal</flux:button>
                    <flux:button type="submit" variant="primary">{{ $editingId ? 'Simpan perubahan' : 'Simpan barang' }}</flux:button>
                </div>
            </form>
        @endif

        <div class="inventory-toolbar">
            <div class="filter-tabs" role="tablist" aria-label="Filter barang">
                <button type="button" role="tab" aria-selected="{{ $filter === 'all' ? 'true' : 'false' }}" class="filter-tab {{ $filter === 'all' ? 'is-selected' : '' }}" wire:click="setFilter('all')">Semua</button>
                <button type="button" id="arsip" role="tab" aria-selected="{{ $filter === 'archived' ? 'true' : 'false' }}" class="filter-tab {{ $filter === 'archived' ? 'is-selected' : '' }}" wire:click="setFilter('archived')">Arsip <span>{{ $stats['archived_count'] }}</span></button>
            </div>
            <div class="search-wrap">
                <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="Cari nama atau lokasi..." aria-label="Cari inventaris" />
            </div>
        </div>

        @if ($items->isNotEmpty())
            <div class="overflow-x-auto">
                <div class="inventory-table">
                    <div class="inventory-table-head">
                        <span>BARANG</span><span>LOKASI</span><span>STOK TERSEDIA</span><span class="action-heading">AKSI</span>
                    </div>
                    <div class="inventory-list">
                        @foreach ($items as $item)
                            @php
                                $initial = strtoupper(substr($item->name, 0, 1));
                            @endphp
                            <article class="inventory-row">
                                <div class="item-identity">
                                    <div class="item-avatar item-avatar-{{ $loop->iteration % 4 }}">{{ $initial }}</div>
                                    <div class="item-copy">
                                        <strong>{{ $item->name }}</strong>
                                    </div>
                                </div>
                                <div class="item-location"><span class="location-dot"></span>{{ $item->location }}</div>
                                <div class="item-stock">
                                    <div class="stock-value"><strong>{{ number_format($item->quantity, 0, ',', '.') }}</strong> pcs</div>
                                </div>
                                <div class="item-actions">
                                    @if ($filter === 'archived')
                                        <button class="action-button restore-button" type="button" wire:click="restore({{ $item->id }})" title="Pulihkan barang" aria-label="Pulihkan {{ $item->name }}">↶</button>
                                        <button class="action-button delete-button" type="button" wire:click="forceDelete({{ $item->id }})" wire:confirm="Hapus barang ini secara permanen? Tindakan ini tidak dapat dibatalkan." title="Hapus permanen" aria-label="Hapus permanen {{ $item->name }}">×</button>
                                    @else
                                        <button class="action-button edit-button" type="button" wire:click="edit({{ $item->id }})" title="Edit barang" aria-label="Edit {{ $item->name }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16z" /></svg>
                                        </button>
                                        <button class="action-button delete-button" type="button" wire:click="delete({{ $item->id }})" wire:confirm="Pindahkan barang ini ke arsip?" title="Arsipkan barang" aria-label="Arsipkan {{ $item->name }}">×</button>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="pagination-wrap">{{ $items->links() }}</div>
        @else
            <div class="empty-state">
                <span class="empty-icon">{{ $filter === 'archived' ? '↶' : '+' }}</span>
                <h3>{{ $filter === 'archived' ? 'Arsip masih kosong' : 'Belum ada barang di sini' }}</h3>
                <p>{{ $filter === 'archived' ? 'Barang yang diarsipkan akan muncul di sini.' : 'Tambahkan barang pertama agar inventarismu mulai tertata.' }}</p>
                @if ($filter === 'all')
                    <flux:button variant="primary" wire:click="openCreate">Tambah barang pertama</flux:button>
                @endif
            </div>
        @endif

        <div class="panel-footer">
            <span><span class="live-dot"></span> Data tersimpan otomatis</span>
            <span>Menampilkan {{ $items->count() }} dari {{ $items->total() }} barang</span>
        </div>
    </section>

</div>
