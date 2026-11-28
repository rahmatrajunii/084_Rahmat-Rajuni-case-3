<?php

namespace Tests\Feature;

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Inventory\Index;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class InventoryFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_can_register_and_is_logged_in_with_a_hashed_password(): void
    {
        Livewire::test(Register::class)
            ->set('name', 'Dina Putri')
            ->set('email', 'dina@example.test')
            ->set('password', 'stokaman123')
            ->set('password_confirmation', 'stokaman123')
            ->call('register')
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertTrue(Hash::check('stokaman123', User::where('email', 'dina@example.test')->value('password')));
    }

    public function test_a_user_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'pengelola@example.test',
            'password' => 'stokaman123',
        ]);

        Livewire::test(Login::class)
            ->set('email', $user->email)
            ->set('password', 'stokaman123')
            ->call('login')
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_login_and_registration_use_livewire_and_https_proxy_urls_with_relative_assets(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
            ->withHeaders([
                'X-Forwarded-Host' => 'stock.example.test',
                'X-Forwarded-Proto' => 'https',
            ])
            ->get('/login')
            ->assertOk()
            ->assertSee('<base href="/">', false)
            ->assertSee('href="./build/assets/app-', false)
            ->assertSee('Masuk ke akunmu')
            ->assertDontSee('Barang terdata.')
            ->assertSee('https://stock.example.test/register', false);
    }

    public function test_database_seeding_creates_five_demo_products(): void
    {
        $this->seed();

        $this->assertSame(5, Product::query()->where('user_id', User::query()->where('email', 'demo@ruangstok.test')->value('id'))->count());
    }

    public function test_a_user_can_create_edit_archive_and_restore_an_inventory_item(): void
    {
        $user = User::factory()->create();

        $component = Livewire::actingAs($user)
            ->test(Index::class)
            ->set('name', 'Monitor 24 inci')
            ->set('quantity', 6)
            ->set('location', 'Ruang kerja')
            ->set('notes', 'Inventaris baru')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Monitor 24 inci')
            ->assertDontSee('Belum ada harga');

        $component
            ->call('openCreate')
            ->assertSet('showForm', true)
            ->set('name', 'Keyboard mekanis')
            ->set('quantity', 8)
            ->set('location', 'Ruang kerja')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Keyboard mekanis');

        $component->call('openCreate')
            ->assertDontSee('Harga per unit (Rp)');

        $item = Product::query()->where('user_id', $user->id)->where('name', 'Monitor 24 inci')->sole();

        $this->assertSame('pcs', $item->unit);
        $this->assertSame('Lainnya', $item->category);
        $this->assertSame(0, $item->minimum_stock);
        $this->assertSame(2, Cache::get("inventory:stats:{$user->id}")['active_count']);

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('edit', $item->id)
            ->set('name', 'Monitor 27 inci')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('products', [
            'id' => $item->id,
            'name' => 'Monitor 27 inci',
            'deleted_at' => null,
        ]);

        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('delete', $item->id)
            ->call('setFilter', 'archived')
            ->assertSee('Monitor 27 inci')
            ->call('restore', $item->id)
            ->assertSet('filter', 'archived');

        $this->assertDatabaseHas('products', [
            'id' => $item->id,
            'deleted_at' => null,
        ]);
    }

    public function test_inventory_summary_does_not_show_total_inventory_value(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(Index::class)
            ->assertSee('TOTAL UNIT')
            ->assertDontSee('NILAI INVENTARIS')
            ->assertDontSee('STOK MENIPIS')
            ->assertDontSee('Kode barang')
            ->assertDontSee('Kategori')
            ->assertDontSee('Batas stok minimum');
    }

    public function test_inventory_is_private_to_its_owner(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $item = Product::create([
            'user_id' => $otherUser->id,
            'sku' => 'PRIVATE-01',
            'name' => 'Barang milik orang lain',
            'category' => 'Lainnya',
            'quantity' => 1,
            'minimum_stock' => 1,
            'unit' => 'pcs',
            'location' => 'Gudang',
        ]);

        Livewire::actingAs($owner)
            ->test(Index::class)
            ->assertDontSee('Barang milik orang lain');

        $this->assertDatabaseHas('products', ['id' => $item->id, 'deleted_at' => null]);
    }
}
