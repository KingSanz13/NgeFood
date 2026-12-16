<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModernFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function menu(array $overrides = []): Menu
    {
        return Menu::create(array_merge([
            'nama' => 'Nasi Goreng Spesial',
            'deskripsi' => 'Enak dan hangat',
            'harga' => 25000,
            'kategori' => 'Makanan',
            'tersedia' => true,
            'prep_time' => 15,
            'is_featured' => true,
            'badge' => 'Best Seller',
        ], $overrides));
    }

    public function test_welcome_page_displays_featured_menus_and_vouchers(): void
    {
        $this->menu(['nama' => 'Ayam Bakar Madu']);
        Voucher::create([
            'code' => 'HEMAT15',
            'nama' => 'Diskon 15%',
            'type' => 'percent',
            'value' => 15,
            'min_order' => 10000,
            'is_active' => true,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Ayam Bakar Madu')
            ->assertSee('HEMAT15');
    }

    public function test_user_can_toggle_favorite_and_filter_favorites(): void
    {
        $user = User::factory()->create();
        $favMenu = $this->menu(['nama' => 'Kopi Susu']);
        $otherMenu = $this->menu(['nama' => 'Teh Tawar']);

        $this->actingAs($user)
            ->postJson(route('favorites.toggle', $favMenu))
            ->assertOk()
            ->assertJson(['favorited' => true]);

        $this->actingAs($user)
            ->get('/menus?favorit=1')
            ->assertOk()
            ->assertSee('Kopi Susu')
            ->assertDontSee('Teh Tawar');

        $this->actingAs($user)
            ->postJson(route('favorites.toggle', $favMenu))
            ->assertOk()
            ->assertJson(['favorited' => false]);
    }

    public function test_menu_sorting_by_price(): void
    {
        $user = User::factory()->create();
        $this->menu(['nama' => 'Menu Mahal', 'harga' => 50000]);
        $this->menu(['nama' => 'Menu Murah', 'harga' => 10000]);

        $htmlCheap = $this->actingAs($user)->get('/menus?sort=termurah')->assertOk()->getContent();
        $this->assertTrue(strpos($htmlCheap, 'Menu Murah') < strpos($htmlCheap, 'Menu Mahal'));

        $htmlExp = $this->actingAs($user)->get('/menus?sort=termahal')->assertOk()->getContent();
        $this->assertTrue(strpos($htmlExp, 'Menu Mahal') < strpos($htmlExp, 'Menu Murah'));
    }

    public function test_voucher_apply_and_checkout_discount_calculation(): void
    {
        $user = User::factory()->create();
        $menu = $this->menu(['harga' => 30000]);

        $voucher = Voucher::create([
            'code' => 'DISKON10',
            'nama' => 'Potongan 10 Ribu',
            'type' => 'fixed',
            'value' => 10000,
            'min_order' => 25000,
            'quota' => 10,
            'is_active' => true,
        ]);

        $this->actingAs($user)->withSession(['cart' => [$menu->id => 1]])
            ->post(route('cart.voucher.apply'), ['code' => 'diskon10'])
            ->assertSessionHas('success');

        $this->assertSame('DISKON10', session('cart_voucher'));

        $this->post('/orders', [
            'alamat' => 'Jl. Merdeka 10',
            'metode_pembayaran' => 'cod',
        ])->assertRedirect(route('orders.index'));

        $order = Order::first();
        $this->assertEquals(30000, $order->subtotal);
        $this->assertEquals(10000, $order->diskon);
        $this->assertEquals(20000, $order->total_harga);
        $this->assertSame('DISKON10', $order->voucher_code);
        $this->assertSame(1, $voucher->fresh()->used_count);
    }

    public function test_cart_summary_returns_session_items_and_rupiah_totals(): void
    {
        $user = User::factory()->create();
        $menu = $this->menu(['harga' => 27500]);
        Voucher::create([
            'code' => 'DRAWER10',
            'nama' => 'Diskon Drawer',
            'type' => 'fixed',
            'value' => 5000,
            'min_order' => 10000,
            'is_active' => true,
        ]);

        $this->actingAs($user)->withSession(['cart' => [$menu->id => 2]])
            ->postJson(route('cart.voucher.apply'), ['code' => 'drawer10'])
            ->assertOk()
            ->assertJsonPath('message', 'Voucher DRAWER10 berhasil diterapkan!');

        $this->getJson(route('cart.summary'))
            ->assertOk()
            ->assertJsonPath('count', 2)
            ->assertJsonPath('items.0.name', $menu->nama)
            ->assertJsonPath('subtotal', 55000)
            ->assertJsonPath('discount', 5000)
            ->assertJsonPath('total', 50000)
            ->assertJsonPath('voucher.code', 'DRAWER10');
    }

    public function test_voucher_rejects_below_minimum_order(): void
    {
        $user = User::factory()->create();
        $menu = $this->menu(['harga' => 10000]);

        Voucher::create([
            'code' => 'MIN50K',
            'nama' => 'Min 50rb',
            'type' => 'fixed',
            'value' => 5000,
            'min_order' => 50000,
            'is_active' => true,
        ]);

        $this->actingAs($user)->withSession(['cart' => [$menu->id => 1]])
            ->post(route('cart.voucher.apply'), ['code' => 'MIN50K'])
            ->assertSessionHas('error');

        $this->assertNull(session('cart_voucher'));
    }

    public function test_user_can_save_address_and_checkout_with_save_option(): void
    {
        $user = User::factory()->create();
        $menu = $this->menu();

        $this->actingAs($user)->withSession(['cart' => [$menu->id => 1]])
            ->post('/orders', [
                'alamat' => 'Jl. Sudirman No. 5',
                'catatan' => 'Pagar biru',
                'metode_pembayaran' => 'cod',
                'simpan_alamat' => '1',
                'label_alamat' => 'Kantor',
            ])->assertRedirect(route('orders.index'));

        $this->assertDatabaseHas('addresses', [
            'user_id' => $user->id,
            'label' => 'Kantor',
            'alamat' => 'Jl. Sudirman No. 5',
            'is_default' => true,
        ]);

        $address = Address::first();
        $this->actingAs($user)->delete(route('addresses.destroy', $address))->assertRedirect();
        $this->assertDatabaseMissing('addresses', ['id' => $address->id]);
    }

    public function test_user_can_reorder_cancel_and_view_receipt(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $menu = $this->menu(['harga' => 20000]);

        $this->actingAs($user)->withSession(['cart' => [$menu->id => 2]])
            ->post('/orders', ['alamat' => 'Jl. Melati', 'metode_pembayaran' => 'cod']);

        $order = Order::first();

        $this->actingAs($user)->get(route('orders.receipt', $order))
            ->assertOk()
            ->assertSee('INV-')
            ->assertSee($menu->nama);

        $this->actingAs($other)->get(route('orders.receipt', $order))
            ->assertForbidden();

        $this->actingAs($user)->post(route('orders.reorder', $order))
            ->assertRedirect(route('cart.index'));
        $this->assertSame(2, session('cart')[$menu->id]);

        $this->actingAs($user)->patch(route('orders.cancel', $order))
            ->assertSessionHas('success');
        $this->assertSame('dibatalkan', $order->fresh()->status);

        // Cannot cancel again once cancelled
        $this->actingAs($user)->patch(route('orders.cancel', $order))
            ->assertSessionHas('error');
    }

    public function test_user_can_review_menu_only_when_order_is_completed(): void
    {
        $user = User::factory()->create();
        $menu = $this->menu();

        $this->actingAs($user)->withSession(['cart' => [$menu->id => 1]])
            ->post('/orders', ['alamat' => 'Jl. Mawar', 'metode_pembayaran' => 'cod']);

        $order = Order::first();

        $this->actingAs($user)->post(route('orders.reviews.store', [$order, $menu]), [
            'rating' => 5,
            'komentar' => 'Mantap!',
        ])->assertSessionHas('error');
        $this->assertSame(0, Review::count());

        $order->update(['status' => 'selesai']);

        $this->actingAs($user)->post(route('orders.reviews.store', [$order, $menu]), [
            'rating' => 5,
            'komentar' => 'Mantap sekali!',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'menu_id' => $menu->id,
            'order_id' => $order->id,
            'rating' => 5,
        ]);
    }

    public function test_cancelling_order_restores_voucher_quota(): void
    {
        $user = User::factory()->create();
        $menu = $this->menu(['harga' => 30000]);
        $voucher = Voucher::create([
            'code' => 'RESTORE10',
            'nama' => 'Promo Uji',
            'type' => 'fixed',
            'value' => 10000,
            'min_order' => 10000,
            'quota' => 10,
            'is_active' => true,
        ]);

        $this->actingAs($user)->withSession([
            'cart' => [$menu->id => 1],
            'cart_voucher' => $voucher->code,
        ])->post('/orders', [
            'alamat' => 'Jl. Uji',
            'metode_pembayaran' => 'cod',
        ]);

        $order = Order::first();
        $this->assertSame(1, $voucher->fresh()->used_count);

        $this->actingAs($user)->patch(route('orders.cancel', $order))
            ->assertSessionHas('success');

        $this->assertSame(0, $voucher->fresh()->used_count);
        $this->assertSame('dibatalkan', $order->fresh()->status);
    }

    public function test_deleting_default_address_selects_replacement(): void
    {
        $user = User::factory()->create();
        $first = Address::create([
            'user_id' => $user->id,
            'label' => 'Rumah',
            'alamat' => 'Jl. Rumah',
            'is_default' => true,
        ]);
        $second = Address::create([
            'user_id' => $user->id,
            'label' => 'Kantor',
            'alamat' => 'Jl. Kantor',
            'is_default' => false,
        ]);

        $this->actingAs($user)->delete(route('addresses.destroy', $first))
            ->assertRedirect();

        $this->assertTrue((bool) $second->fresh()->is_default);
        $this->assertDatabaseMissing('addresses', ['id' => $first->id]);
    }

    public function test_admin_cannot_move_order_status_backward(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();
        $menu = $this->menu();

        $this->actingAs($user)->withSession(['cart' => [$menu->id => 1]])
            ->post('/orders', ['alamat' => 'Jl. Uji', 'metode_pembayaran' => 'cod']);
        $order = Order::first();
        $order->update(['status' => 'dikirim']);

        $this->actingAs($admin)->patch("/admin/orders/{$order->id}/status", ['status' => 'diproses'])
            ->assertSessionHas('error');

        $this->assertSame('dikirim', $order->fresh()->status);
    }

    public function test_admin_can_toggle_menu_manage_vouchers_and_view_analytics(): void
    {
        $admin = $this->admin();
        $menu = $this->menu(['tersedia' => true]);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pendapatan 7 Hari Terakhir');

        $this->actingAs($admin)->patch(route('admin.menus.toggle', $menu))
            ->assertSessionHas('success');
        $this->assertFalse((bool) $menu->fresh()->tersedia);

        $this->actingAs($admin)->post(route('admin.vouchers.store'), [
            'code' => 'PROMO25',
            'nama' => 'Promo 25%',
            'type' => 'percent',
            'value' => 25,
            'min_order' => 15000,
            'is_active' => '1',
        ])->assertRedirect(route('admin.vouchers.index'));

        $voucher = Voucher::where('code', 'PROMO25')->first();
        $this->assertNotNull($voucher);

        $this->actingAs($admin)->patch(route('admin.vouchers.toggle', $voucher));
        $this->assertFalse((bool) $voucher->fresh()->is_active);
    }
}
