<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    private function checkout(User $user, string $metode = 'transfer'): Order
    {
        $menu = Menu::create(['nama' => 'Nasi Goreng', 'harga' => 15000, 'kategori' => 'Makanan', 'tersedia' => true]);
        $this->actingAs($user)->withSession(['cart' => [$menu->id => 2]])
            ->post('/orders', ['alamat' => 'Jepara', 'metode_pembayaran' => $metode]);

        return Order::latest('id')->first();
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_checkout_saves_payment_method_and_default_status(): void
    {
        $order = $this->checkout(User::factory()->create(), 'transfer');

        $this->assertSame('transfer', $order->metode_pembayaran);
        $this->assertSame('belum_bayar', $order->status_pembayaran);
        $this->assertNull($order->bukti_pembayaran);
    }

    public function test_checkout_requires_valid_payment_method(): void
    {
        $u = User::factory()->create();
        $m = Menu::create(['nama' => 'A', 'harga' => 1000, 'kategori' => 'x', 'tersedia' => true]);

        $this->actingAs($u)->withSession(['cart' => [$m->id => 1]])
            ->post('/orders', ['alamat' => 'x'])->assertSessionHasErrors('metode_pembayaran');
        $this->post('/orders', ['alamat' => 'x', 'metode_pembayaran' => 'bitcoin'])
            ->assertSessionHasErrors('metode_pembayaran');
        $this->assertSame(0, Order::count());
    }

    public function test_cart_page_offers_both_payment_methods(): void
    {
        $u = User::factory()->create();
        $m = Menu::create(['nama' => 'A', 'harga' => 1000, 'kategori' => 'x', 'tersedia' => true]);
        $this->actingAs($u)->withSession(['cart' => [$m->id => 1]])->get('/cart')
            ->assertSee('Bayar di Tempat (COD)')->assertSee('Transfer Bank');
    }

    public function test_user_sees_bank_instructions_for_transfer_order(): void
    {
        $u = User::factory()->create();
        $this->checkout($u, 'transfer');
        $this->get('/orders')->assertOk()
            ->assertSee(config('gofood.bank.nomor'))->assertSee('Unggah bukti transfer');
    }

    public function test_cod_order_has_no_upload_form(): void
    {
        $u = User::factory()->create();
        $this->checkout($u, 'cod');
        $this->get('/orders')->assertOk()->assertDontSee('Unggah bukti transfer')->assertSee('Siapkan uang tunai');
    }

    public function test_user_uploads_proof_and_status_changes(): void
    {
        Storage::fake('public');
        $u = User::factory()->create();
        $order = $this->checkout($u);

        $this->post("/orders/{$order->id}/bukti", ['bukti' => UploadedFile::fake()->create('bukti.jpg', 100, 'image/jpeg')])
            ->assertSessionHas('success');

        $order->refresh();
        $this->assertSame('menunggu_verifikasi', $order->status_pembayaran);
        Storage::disk('public')->assertExists($order->bukti_pembayaran);
    }

    public function test_reupload_replaces_old_file(): void
    {
        Storage::fake('public');
        $u = User::factory()->create();
        $order = $this->checkout($u);
        $this->post("/orders/{$order->id}/bukti", ['bukti' => UploadedFile::fake()->create('a.jpg', 100, 'image/jpeg')]);
        $old = $order->fresh()->bukti_pembayaran;

        $order->update(['status_pembayaran' => 'ditolak']);
        $this->post("/orders/{$order->id}/bukti", ['bukti' => UploadedFile::fake()->create('b.jpg', 100, 'image/jpeg')]);

        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($order->fresh()->bukti_pembayaran);
        $this->assertSame('menunggu_verifikasi', $order->fresh()->status_pembayaran);
    }

    public function test_upload_rejects_non_image_and_missing_file(): void
    {
        Storage::fake('public');
        $order = $this->checkout(User::factory()->create());

        $this->post("/orders/{$order->id}/bukti", ['bukti' => UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')])
            ->assertSessionHasErrors('bukti', null, "bukti_{$order->id}");
        $this->post("/orders/{$order->id}/bukti", [])->assertSessionHasErrors('bukti', null, "bukti_{$order->id}");
        $this->assertSame('belum_bayar', $order->fresh()->status_pembayaran);
    }

    public function test_cannot_upload_proof_for_someone_elses_order(): void
    {
        Storage::fake('public');
        $order = $this->checkout(User::factory()->create());
        $other = User::factory()->create();

        $this->actingAs($other)->post("/orders/{$order->id}/bukti", ['bukti' => UploadedFile::fake()->create('b.jpg', 100, 'image/jpeg')])
            ->assertForbidden();
        $this->assertNull($order->fresh()->bukti_pembayaran);
    }

    public function test_cannot_upload_proof_for_cod_paid_or_cancelled_orders(): void
    {
        Storage::fake('public');
        $u = User::factory()->create();

        $cod = $this->checkout($u, 'cod');
        $this->post("/orders/{$cod->id}/bukti", ['bukti' => UploadedFile::fake()->create('b.jpg', 100, 'image/jpeg')])
            ->assertSessionHas('error');
        $this->assertNull($cod->fresh()->bukti_pembayaran);

        $paid = $this->checkout($u, 'transfer');
        $paid->update(['status_pembayaran' => 'lunas']);
        $this->post("/orders/{$paid->id}/bukti", ['bukti' => UploadedFile::fake()->create('b.jpg', 100, 'image/jpeg')])
            ->assertSessionHas('error');

        $cancelled = $this->checkout($u, 'transfer');
        $cancelled->update(['status' => 'dibatalkan']);
        $this->post("/orders/{$cancelled->id}/bukti", ['bukti' => UploadedFile::fake()->create('b.jpg', 100, 'image/jpeg')])
            ->assertSessionHas('error');
        $this->assertNull($cancelled->fresh()->bukti_pembayaran);
    }

    public function test_admin_sees_proof_and_confirms_payment(): void
    {
        Storage::fake('public');
        $u = User::factory()->create();
        $order = $this->checkout($u);
        $this->post("/orders/{$order->id}/bukti", ['bukti' => UploadedFile::fake()->create('b.jpg', 100, 'image/jpeg')]);

        $this->actingAs($this->admin())->get("/admin/orders/{$order->id}")
            ->assertOk()->assertSee('Bukti pembayaran dari pelanggan')->assertSee('Menunggu Verifikasi');
        $this->get('/admin/orders')->assertOk()->assertSee('Menunggu Verifikasi');

        $this->patch("/admin/orders/{$order->id}/payment", ['status_pembayaran' => 'lunas'])
            ->assertRedirect(route('admin.orders.show', $order));
        $order->refresh();
        $this->assertSame('lunas', $order->status_pembayaran);
        $this->assertNotNull($order->dibayar_at);

        $this->actingAs($u)->get('/orders')->assertSee('Lunas');
    }

    public function test_admin_rejects_proof_and_user_can_reupload(): void
    {
        Storage::fake('public');
        $u = User::factory()->create();
        $order = $this->checkout($u);
        $this->post("/orders/{$order->id}/bukti", ['bukti' => UploadedFile::fake()->create('b.jpg', 100, 'image/jpeg')]);

        $this->actingAs($this->admin())->patch("/admin/orders/{$order->id}/payment", ['status_pembayaran' => 'ditolak']);
        $this->assertNull($order->fresh()->dibayar_at);

        $this->actingAs($u)->get('/orders')->assertSee('ditolak admin')->assertSee('Unggah bukti transfer');
        $this->post("/orders/{$order->id}/bukti", ['bukti' => UploadedFile::fake()->create('c.jpg', 100, 'image/jpeg')]);
        $this->assertSame('menunggu_verifikasi', $order->fresh()->status_pembayaran);
    }

    public function test_marking_not_paid_again_clears_paid_time(): void
    {
        $order = $this->checkout(User::factory()->create(), 'cod');
        $admin = $this->admin();
        $this->actingAs($admin)->patch("/admin/orders/{$order->id}/payment", ['status_pembayaran' => 'lunas']);
        $this->assertNotNull($order->fresh()->dibayar_at);
        $this->patch("/admin/orders/{$order->id}/payment", ['status_pembayaran' => 'belum_bayar']);
        $this->assertNull($order->fresh()->dibayar_at);
    }

    public function test_admin_payment_validation_and_access_control(): void
    {
        $u = User::factory()->create();
        $order = $this->checkout($u);

        $this->actingAs($u)->patch("/admin/orders/{$order->id}/payment", ['status_pembayaran' => 'lunas'])
            ->assertForbidden();
        $this->assertSame('belum_bayar', $order->fresh()->status_pembayaran);

        $this->actingAs($this->admin())->patch("/admin/orders/{$order->id}/payment", ['status_pembayaran' => 'ngawur'])
            ->assertSessionHasErrors('status_pembayaran');
    }

    public function test_guest_cannot_upload_proof(): void
    {
        $order = $this->checkout(User::factory()->create());
        auth()->logout();
        $this->post("/orders/{$order->id}/bukti")->assertRedirect('/login');
    }
}
