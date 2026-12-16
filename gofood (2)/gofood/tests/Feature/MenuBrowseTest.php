<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuBrowseTest extends TestCase
{
    use RefreshDatabase;

    private function menu(string $nama, string $kategori, array $o = []): Menu
    {
        return Menu::create(array_merge([
            'nama' => $nama, 'harga' => 10000, 'kategori' => $kategori, 'tersedia' => true,
        ], $o));
    }

    private function user(): User
    {
        return User::factory()->create();
    }

    public function test_category_buttons_come_from_available_menus_only(): void
    {
        $this->menu('Nasi Goreng', 'Makanan');
        $this->menu('Es Teh', 'Minuman');
        $this->menu('Rahasia', 'KategoriHabis', ['tersedia' => false]);

        $this->actingAs($this->user())->get('/menus')
            ->assertOk()->assertSee('Makanan')->assertSee('Minuman')->assertSee('Semua')
            ->assertDontSee('KategoriHabis');
    }

    public function test_filter_by_category(): void
    {
        $this->menu('Nasi Goreng', 'Makanan');
        $this->menu('Es Teh', 'Minuman');

        $this->actingAs($this->user())->get('/menus?kategori=Minuman')
            ->assertOk()->assertSee('Es Teh')->assertDontSee('Nasi Goreng');
    }

    public function test_search_by_name_is_partial(): void
    {
        $this->menu('Nasi Goreng', 'Makanan');
        $this->menu('Mie Goreng', 'Makanan');
        $this->menu('Es Teh', 'Minuman');

        $this->actingAs($this->user())->get('/menus?q=goreng')
            ->assertOk()->assertSee('Nasi Goreng')->assertSee('Mie Goreng')->assertDontSee('Es Teh');
    }

    public function test_category_and_search_combine(): void
    {
        $this->menu('Nasi Goreng', 'Makanan');
        $this->menu('Teh Hangat', 'Minuman');
        $this->menu('Teh Tarik', 'Minuman');

        $this->actingAs($this->user())->get('/menus?kategori=Minuman&q=tarik')
            ->assertOk()->assertSee('Teh Tarik')->assertDontSee('Teh Hangat')->assertDontSee('Nasi Goreng');
    }

    public function test_unavailable_menu_never_shown_even_when_searched(): void
    {
        $this->menu('Sate Habis', 'Makanan', ['tersedia' => false]);
        $this->actingAs($this->user())->get('/menus?q=Sate')
            ->assertOk()->assertDontSee('Sate Habis')->assertSee('Menu tidak ditemukan');
    }

    public function test_unknown_category_shows_empty_state_with_reset_link(): void
    {
        $this->menu('Nasi Goreng', 'Makanan');
        $this->actingAs($this->user())->get('/menus?kategori=Tidakada')
            ->assertOk()->assertSee('Menu tidak ditemukan')->assertSee('Tampilkan semua menu');
    }

    public function test_category_with_space_and_ampersand_works(): void
    {
        $this->menu('Burger', 'Fast & Food');
        $this->menu('Es Teh', 'Minuman');

        $this->actingAs($this->user())->get('/menus?kategori=' . urlencode('Fast & Food'))
            ->assertOk()->assertSee('Burger')->assertDontSee('Es Teh');
        $this->get('/menus')->assertSee('kategori=Fast%20%26%20Food', false);
    }

    public function test_search_input_is_escaped(): void
    {
        $this->actingAs($this->user())->get('/menus?q=' . urlencode('<script>alert(1)</script>'))
            ->assertOk()->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_banner_shows_available_menus_with_images_max_five(): void
    {
        for ($i = 1; $i <= 7; $i++) {
            $this->menu("Menu $i", 'Makanan', ['gambar' => "menus/m$i.jpg"]);
        }
        $this->menu('Tanpa Gambar', 'Makanan');
        $this->menu('Habis Bergambar', 'Makanan', ['gambar' => 'menus/habis.jpg', 'tersedia' => false]);

        $html = $this->actingAs($this->user())->get('/menus')->assertOk()->getContent();

        $this->assertSame(5, substr_count($html, 'Menu Spesial'));
        $this->assertStringNotContainsString('menus/habis.jpg', $html);
    }

    public function test_banner_hidden_when_no_menu_has_image(): void
    {
        $this->menu('Nasi Goreng', 'Makanan');
        $this->actingAs($this->user())->get('/menus')->assertOk()->assertDontSee('Menu Spesial');
    }

    public function test_banner_hidden_while_filtering_or_searching(): void
    {
        $this->menu('Nasi Goreng', 'Makanan', ['gambar' => 'menus/a.jpg']);
        $u = $this->user();

        $this->actingAs($u)->get('/menus')->assertSee('Menu Spesial');
        $this->get('/menus?kategori=Makanan')->assertDontSee('Menu Spesial');
        $this->get('/menus?q=nasi')->assertDontSee('Menu Spesial');
    }

    public function test_banner_order_button_adds_to_cart(): void
    {
        $m = $this->menu('Nasi Goreng', 'Makanan', ['gambar' => 'menus/a.jpg']);
        $this->actingAs($this->user())->get('/menus')->assertSee(route('cart.add', $m), false);
        $this->post(route('cart.add', $m));
        $this->assertSame(1, session('cart')[$m->id]);
    }

    public function test_guest_cannot_browse_menus(): void
    {
        $this->get('/menus?kategori=Makanan')->assertRedirect('/login');
    }
}
