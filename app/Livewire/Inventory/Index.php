<?php

namespace App\Livewire\Inventory;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public string $filter = 'all';

    public bool $showForm = false;

    public ?int $editingId = null;

    public string $name = '';

    public int $quantity = 0;

    public string $location = '';

    public string $notes = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function setFilter(string $filter): void
    {
        if (! in_array($filter, ['all', 'archived'], true)) {
            return;
        }

        $this->filter = $filter;
        $this->resetPage();
        $this->closeForm();
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showForm = true;
        $this->filter = 'all';
    }

    public function edit(int $id): void
    {
        $item = $this->activeItems()->findOrFail($id);

        $this->editingId = $item->id;
        $this->name = $item->name;
        $this->quantity = $item->quantity;
        $this->location = $item->location;
        $this->notes = $item->notes ?? '';
        $this->showForm = true;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
            'location' => ['required', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $attributes = [
            'name' => $validated['name'],
            'quantity' => $validated['quantity'],
            'location' => $validated['location'],
            'notes' => $validated['notes'] ?: null,
            'unit' => 'pcs',
        ];

        if ($this->editingId) {
            $this->activeItems()->findOrFail($this->editingId)->update($attributes);
            $message = 'Perubahan barang berhasil disimpan.';
        } else {
            auth()->user()->products()->create(array_merge($attributes, [
                'sku' => $this->generateSku(),
                'category' => 'Lainnya',
                'minimum_stock' => 0,
                'unit' => 'pcs',
            ]));
            $message = 'Barang baru berhasil ditambahkan.';
        }

        $this->forgetInventoryCaches();
        $this->resetForm();
        $this->dispatch('notify', message: $message);
    }

    public function delete(int $id): void
    {
        $this->activeItems()->findOrFail($id)->delete();

        $this->forgetInventoryCaches();
        $this->resetPage();
        $this->dispatch('notify', message: 'Barang dipindahkan ke arsip.');
    }

    public function restore(int $id): void
    {
        $this->archivedItems()->findOrFail($id)->restore();

        $this->forgetInventoryCaches();
        $this->resetPage();
        $this->dispatch('notify', message: 'Barang berhasil dipulihkan.');
    }

    public function forceDelete(int $id): void
    {
        $this->archivedItems()->findOrFail($id)->forceDelete();

        $this->forgetInventoryCaches();
        $this->resetPage();
        $this->dispatch('notify', message: 'Barang dihapus permanen.');
    }

    public function closeForm(): void
    {
        $this->resetForm();
    }

    public function render()
    {
        $userId = auth()->id();

        $stats = Cache::remember($this->statsKey($userId), now()->addMinutes(5), function () use ($userId): array {
            $active = Product::query()->where('user_id', $userId);

            return [
                'active_count' => (clone $active)->count(),
                'total_units' => (clone $active)->sum('quantity'),
                'archived_count' => Product::onlyTrashed()->where('user_id', $userId)->count(),
            ];
        });

        $page = $this->getPage();
        $perPage = 8;
        $cachedItems = Cache::remember(
            $this->itemsCacheKey($userId),
            now()->addMinutes(2),
            function () use ($page, $perPage): array {
                $query = $this->itemsQuery()->orderByDesc('updated_at');

                return [
                    'items' => (clone $query)->forPage($page, $perPage)->get()->toArray(),
                    'total' => (clone $query)->count(),
                ];
            },
        );
        $items = new LengthAwarePaginator(
            Product::hydrate($cachedItems['items']),
            $cachedItems['total'],
            $perPage,
            $page,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'pageName' => 'page',
            ],
        );

        return view('livewire.inventory.index', [
            'items' => $items,
            'stats' => $stats,
        ]);
    }

    private function itemsQuery(): Builder
    {
        $query = $this->filter === 'archived'
            ? $this->archivedItems()
            : $this->activeItems();

        if ($this->search !== '') {
            $search = trim($this->search);

            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    private function activeItems(): Builder
    {
        return Product::query()->where('user_id', auth()->id());
    }

    private function archivedItems(): Builder
    {
        return Product::onlyTrashed()->where('user_id', auth()->id());
    }

    private function resetForm(): void
    {
        $this->resetValidation();
        $this->reset(['editingId', 'name', 'quantity', 'location', 'notes']);
        $this->showForm = false;
    }

    private function statsKey(int|string|null $userId): string
    {
        return "inventory:stats:{$userId}";
    }

    private function itemsCacheKey(int|string|null $userId): string
    {
        $version = Cache::remember(
            $this->itemsCacheVersionKey($userId),
            now()->addHour(),
            fn () => (string) Str::uuid(),
        );

        return 'inventory:items:'.$userId.':'.$version.':'.hash(
            'sha256',
            serialize([$this->filter, trim($this->search), $this->getPage()]),
        );
    }

    private function itemsCacheVersionKey(int|string|null $userId): string
    {
        return "inventory:items:version:{$userId}";
    }

    private function forgetInventoryCaches(): void
    {
        $userId = auth()->id();

        Cache::forget($this->statsKey($userId));
        Cache::put($this->itemsCacheVersionKey($userId), (string) Str::uuid(), now()->addHour());
    }

    private function generateSku(): string
    {
        do {
            $sku = 'BRG-'.Str::upper(Str::random(8));
        } while (auth()->user()->products()->where('sku', $sku)->exists());

        return $sku;
    }
}
