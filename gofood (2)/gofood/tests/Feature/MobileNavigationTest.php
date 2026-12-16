<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MobileNavigationTest extends TestCase
{
    use RefreshDatabase;

    private function bottomNav(string $html): string
    {
        $this->assertMatchesRegularExpression('/aria-label="Menu utama"/', $html, 'bilah bawah tidak ada');
        preg_match('/Bilah menu bawah.*?<\/nav>/s', $html, $m);

        return $m[0] ?? '';
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_user_bottom_nav_has_five_labelled_items(): void
    {
        $html = $this->actingAs(User::factory()->create())->get('/dashboard')->assertOk()->getContent();
        $nav = $this->bottomNav($html);

        foreach (['Beranda', 'Menu', 'Keranjang', 'Pesanan', 'Akun'] as $label) {
            $this->assertStringContainsString(">{$label}</span>", $nav, "label {$label} hilang");
        }
        foreach ([route('dashboard'), route('menus.index'), route('cart.index'), route('orders.index'), route('profile.edit')] as $url) {
            $this->assertStringContainsString('href="' . $url . '"', $nav);
        }
    }

    public function test_admin_bottom_nav_has_admin_items_and_no_cart(): void
    {
        $html = $this->actingAs($this->admin())->get('/admin/dashboard')->assertOk()->getContent();
        $nav = $this->bottomNav($html);

        foreach (['Beranda', 'Menu', 'Pesanan', 'Akun'] as $label) {
            $this->assertStringContainsString(">{$label}</span>", $nav);
        }
        $this->assertStringNotContainsString('Keranjang', $nav);
        $this->assertStringContainsString('href="' . route('admin.menus.index') . '"', $nav);
        $this->assertStringContainsString('href="' . route('admin.orders.index') . '"', $nav);
        $this->assertStringNotContainsString('href="' . route('menus.index') . '"', $nav);
    }

    public function test_hamburger_menu_is_gone(): void
    {
        $this->actingAs(User::factory()->create())->get('/dashboard')
            ->assertDontSee('M4 6h16M4 12h16M4 18h16', false)
            ->assertDontSee('Responsive Navigation Menu', false);
    }

    public function test_exactly_one_item_is_marked_active(): void
    {
        $u = User::factory()->create();
        $cases = ['/dashboard' => 'Beranda', '/menus' => 'Menu', '/cart' => 'Keranjang', '/orders' => 'Pesanan', '/profile' => 'Akun'];

        foreach ($cases as $url => $label) {
            $nav = $this->bottomNav($this->actingAs($u)->get($url)->assertOk()->getContent());
            $this->assertSame(1, substr_count($nav, 'aria-current="page"'), "aktif ganda di {$url}");
            $this->assertMatchesRegularExpression('/aria-current="page".*?>' . $label . '<\/span>/s', $nav, "{$label} tidak aktif di {$url}");
        }
    }

    public function test_cart_badge_shows_total_quantity(): void
    {
        $u = User::factory()->create();
        $nav = $this->bottomNav($this->actingAs($u)->withSession(['cart' => [1 => 2, 2 => 3]])
            ->get('/dashboard')->getContent());

        $this->assertMatchesRegularExpression('/bg-rose-500 px-1[^>]*>\s*5\s*</', $nav);
    }

    public function test_cart_badge_hidden_when_cart_empty_and_capped_at_99(): void
    {
        $u = User::factory()->create();
        $kosong = $this->bottomNav($this->actingAs($u)->get('/dashboard')->getContent());
        $this->assertStringNotContainsString('bg-rose-500 px-1', $kosong);

        $penuh = $this->bottomNav($this->withSession(['cart' => [1 => 99, 2 => 50]])->get('/dashboard')->getContent());
        $this->assertMatchesRegularExpression('/bg-rose-500 px-1[^>]*>\s*99\+\s*</', $penuh);
    }

    public function test_badge_updates_after_adding_item(): void
    {
        $u = User::factory()->create();
        $m = Menu::create(['nama' => 'A', 'harga' => 1000, 'kategori' => 'x', 'tersedia' => true]);
        $this->actingAs($u)->post(route('cart.add', $m));
        $this->post(route('cart.add', $m));

        $nav = $this->bottomNav($this->get('/menus')->getContent());
        $this->assertMatchesRegularExpression('/bg-rose-500 px-1[^>]*>\s*2\s*</', $nav);
    }

    public function test_page_content_leaves_room_for_bottom_nav(): void
    {
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertSee('pb-20 sm:pb-0', false);
    }

    public function test_account_page_has_mobile_logout_button(): void
    {
        $u = User::factory()->create(['name' => 'Budi Tes', 'email' => 'budi@tes.test']);
        $this->actingAs($u)->get('/profile')->assertOk()
            ->assertSee('Keluar')->assertSee('budi@tes.test')->assertSee(route('logout'), false);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_desktop_navigation_still_present(): void
    {
        $this->actingAs(User::factory()->create())->get('/dashboard')
            ->assertSee('hidden space-x-8 sm:-my-px sm:ms-10 sm:flex', false)->assertSee('Log Out');
    }

    public function test_guest_pages_have_no_bottom_nav(): void
    {
        $this->get('/login')->assertOk()->assertDontSee('Menu utama');
    }
}
