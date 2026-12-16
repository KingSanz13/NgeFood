<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GofoodFlowTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function menu(array $o = []): Menu
    {
        return Menu::create(array_merge([
            'nama' => 'Nasi Goreng', 'deskripsi' => 'enak', 'harga' => 15000,
            'kategori' => 'Makanan', 'tersedia' => true,
        ], $o));
    }

    public function test_guest_is_redirected_to_login(): void
    {
        foreach (['/menus', '/cart', '/orders', '/admin/menus', '/admin/orders'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_user_dashboard_does_not_say_admin(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/dashboard')->assertOk()->assertDontSee('Dashboard Admin');
    }

    public function test_admin_login_redirects_to_admin_dashboard_and_user_does_not(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'email' => 'a@a.test']);
        $this->post('/login', ['email' => 'a@a.test', 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');

        $u = User::factory()->create(['email' => 'u@u.test']);
        $this->post('/login', ['email' => 'u@u.test', 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
    }

    public function test_user_gets_403_on_admin_pages(): void
    {
        $u = User::factory()->create();
        foreach (['/admin/dashboard', '/admin/menus', '/admin/orders'] as $url) {
            $this->actingAs($u)->get($url)->assertForbidden();
        }
    }

    public function test_menu_page_shows_only_available_menus(): void
    {
        $this->menu(['nama' => 'Ada']);
        $this->menu(['nama' => 'Habis', 'tersedia' => false]);
        $this->actingAs(User::factory()->create())->get('/menus')
            ->assertSee('Ada')->assertDontSee('Habis');
    }

    public function test_cart_add_update_remove(): void
    {
        $u = User::factory()->create();
        $m = $this->menu();
        $this->actingAs($u)->post("/cart/{$m->id}");
        $this->post("/cart/{$m->id}");
        $this->assertSame(2, session('cart')[$m->id]);

        $this->patch("/cart/{$m->id}", ['jumlah' => 5]);
        $this->assertSame(5, session('cart')[$m->id]);
        $this->get('/cart')->assertOk()->assertSee('75.000');

        $this->delete("/cart/{$m->id}");
        $this->assertArrayNotHasKey($m->id, session('cart', []));
    }

    public function test_cannot_add_unavailable_menu(): void
    {
        $m = $this->menu(['tersedia' => false]);
        $this->actingAs(User::factory()->create())->post("/cart/{$m->id}")
            ->assertSessionHas('error');
        $this->assertEmpty(session('cart', []));
    }

    public function test_checkout_creates_order_and_details(): void
    {
        $u = User::factory()->create();
        $a = $this->menu(['harga' => 15000]);
        $b = $this->menu(['nama' => 'Es Teh', 'harga' => 5000]);
        $this->actingAs($u)->withSession(['cart' => [$a->id => 2, $b->id => 3]])
            ->post('/orders', ['metode_pembayaran' => 'cod', 'alamat' => 'Jepara', 'catatan' => ''])
            ->assertRedirect(route('orders.index'));

        $o = Order::first();
        $this->assertSame($u->id, $o->user_id);
        $this->assertEquals(45000, $o->total_harga);
        $this->assertSame('pending', $o->status);
        $this->assertSame(2, $o->details()->count());
        $this->assertEmpty(session('cart', []));
        $this->get('/orders')->assertOk()->assertSee('Nasi Goreng')->assertSee('Es Teh');
    }

    public function test_checkout_requires_address_and_non_empty_cart(): void
    {
        $u = User::factory()->create();
        $m = $this->menu();
        $this->actingAs($u)->withSession(['cart' => [$m->id => 1]])
            ->post('/orders', ['metode_pembayaran' => 'cod', 'alamat' => ''])->assertSessionHasErrors('alamat');
        $this->assertSame(0, Order::count());

        $this->withSession(['cart' => []])->post('/orders', ['metode_pembayaran' => 'cod', 'alamat' => 'x'])
            ->assertRedirect(route('cart.index'));
    }

    public function test_checkout_with_menu_that_became_unavailable_is_not_silent(): void
    {
        $u = User::factory()->create();
        $a = $this->menu();
        $b = $this->menu(['nama' => 'Habis Nanti']);
        $this->actingAs($u)->withSession(['cart' => [$a->id => 1, $b->id => 1]]);
        $b->update(['tersedia' => false]);

        $this->post('/orders', ['metode_pembayaran' => 'cod', 'alamat' => 'x']);
        // Harapan: user diberi tahu, bukan diam-diam dibuang dari pesanan
        $this->assertSame(0, Order::count(), 'Order seharusnya tidak dibuat diam-diam tanpa item yang hilang');
    }

    public function test_cart_page_flags_unavailable_items(): void
    {
        $u = User::factory()->create();
        $m = $this->menu(['tersedia' => false]);
        $this->actingAs($u)->withSession(['cart' => [$m->id => 1]])
            ->get('/cart')->assertOk()->assertSee('tidak tersedia', false);
    }

    public function test_admin_cannot_delete_ordered_menu_gracefully(): void
    {
        $admin = $this->admin();
        $u = User::factory()->create();
        $m = $this->menu();
        $this->actingAs($u)->withSession(['cart' => [$m->id => 1]])->post('/orders', ['metode_pembayaran' => 'cod', 'alamat' => 'x']);

        $resp = $this->actingAs($admin)->delete("/admin/menus/{$m->id}");
        $resp->assertRedirect(route('admin.menus.index'))->assertSessionHas('error');
        $this->assertDatabaseHas('menus', ['id' => $m->id]);
    }

    public function test_admin_updates_order_status(): void
    {
        $admin = $this->admin();
        $u = User::factory()->create();
        $m = $this->menu();
        $this->actingAs($u)->withSession(['cart' => [$m->id => 1]])->post('/orders', ['metode_pembayaran' => 'cod', 'alamat' => 'x']);
        $o = Order::first();

        $this->actingAs($admin)->patch("/admin/orders/{$o->id}/status", ['status' => 'diproses'])
            ->assertRedirect(route('admin.orders.show', $o));
        $this->assertSame('diproses', $o->fresh()->status);
        $this->patch("/admin/orders/{$o->id}/status", ['status' => 'ngawur'])->assertSessionHasErrors('status');

        $this->get('/admin/orders')->assertOk()->assertSee('Diproses');
        $this->get("/admin/orders/{$o->id}")->assertOk();
        $this->actingAs($u)->get('/orders')->assertSee('Diproses');
    }

    public function test_user_cannot_see_other_users_orders(): void
    {
        $u1 = User::factory()->create(['name' => 'Satu']);
        $u2 = User::factory()->create(['name' => 'Dua']);
        $m = $this->menu();
        $this->actingAs($u1)->withSession(['cart' => [$m->id => 1]])->post('/orders', ['metode_pembayaran' => 'cod', 'alamat' => 'alamat-rahasia-u1']);
        $this->actingAs($u2)->get('/orders')->assertDontSee('alamat-rahasia-u1');
    }

    public function test_admin_menu_crud(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post('/admin/menus', [
            'nama' => 'Soto', 'harga' => 12000, 'kategori' => 'Makanan', 'tersedia' => '1',
        ])->assertRedirect(route('admin.menus.index'));
        $m = Menu::where('nama', 'Soto')->first();
        $this->assertNotNull($m);
        $this->put("/admin/menus/{$m->id}", ['nama' => 'Soto Ayam', 'harga' => 13000, 'kategori' => 'Makanan']);
        $this->assertSame('Soto Ayam', $m->fresh()->nama);
        $this->assertFalse((bool) $m->fresh()->tersedia);
        $this->delete("/admin/menus/{$m->id}");
        $this->assertDatabaseMissing('menus', ['id' => $m->id]);
    }

    public function test_admin_is_redirected_from_user_dashboard(): void
    {
        $this->actingAs($this->admin())->get('/dashboard')->assertRedirect(route('admin.dashboard'));
    }

    public function test_navigation_differs_for_admin_and_user(): void
    {
        $this->actingAs($this->admin())->get('/admin/dashboard')
            ->assertSee('Kelola Menu')->assertSee('Pesanan Masuk')->assertDontSee('Keranjang');

        $this->actingAs(User::factory()->create())->get('/dashboard')
            ->assertSee('Keranjang')->assertDontSee('Kelola Menu')->assertDontSee('Pesanan Masuk');
    }

    public function test_cart_drops_menus_deleted_from_database(): void
    {
        $u = User::factory()->create();
        $this->actingAs($u)->withSession(['cart' => [999 => 2]])->get('/cart')->assertOk();
        $this->assertEmpty(session('cart', []));
    }

    public function test_checkout_is_blocked_when_cart_has_deleted_menu(): void
    {
        $u = User::factory()->create();
        $m = $this->menu();
        $this->actingAs($u)->withSession(['cart' => [$m->id => 1, 999 => 1]])
            ->post('/orders', ['metode_pembayaran' => 'cod', 'alamat' => 'x'])->assertRedirect(route('cart.index'))->assertSessionHas('error');
        $this->assertSame(0, Order::count());
    }

    public function test_checkout_button_disabled_when_cart_has_unavailable_item(): void
    {
        $u = User::factory()->create();
        $m = $this->menu(['tersedia' => false]);
        $this->actingAs($u)->withSession(['cart' => [$m->id => 1]])->get('/cart')->assertSee('disabled', false);
    }

    public function test_user_dashboard_lists_recent_orders_with_status_label(): void
    {
        $u = User::factory()->create();
        $m = $this->menu();
        $this->actingAs($u)->withSession(['cart' => [$m->id => 1]])->post('/orders', ['metode_pembayaran' => 'cod', 'alamat' => 'x']);
        $this->get('/dashboard')->assertOk()->assertSee('Pesanan #1')->assertSee('Menunggu');
    }
}
