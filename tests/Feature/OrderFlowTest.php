<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Services\ReportService;
use App\Services\SettingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    private const ADDRESS = [
        'first_name' => 'Sari', 'last_name' => 'Dewi', 'shipping_address' => 'Jl. Panjang No. 10',
        'city' => 'Bandung', 'postal_code' => '40123', 'phone' => '081200001111',
    ];

    private User $customer;
    private User $admin;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
        SettingService::setMany(['shipping_fee' => 12000]);

        $this->customer = User::factory()->create(['role' => 'customer'])->fresh();
        $this->admin = User::factory()->create(['role' => 'admin'])->fresh();
        $category = Category::create(['name' => 'Roti', 'slug' => 'roti']);
        $this->product = Product::create(['category_id' => $category->id, 'name' => 'Croissant', 'slug' => 'croissant', 'price' => 25000, 'stock' => 10]);
    }

    private function checkout(string $type = 'delivery'): Order
    {
        $this->actingAs($this->customer)->post('/cart', ['product_id' => $this->product->id, 'quantity' => 2]);
        $address = $type === 'delivery' ? self::ADDRESS : [];
        $this->post('/checkout', ['delivery_type' => $type] + $address)->assertSessionHasNoErrors();

        return Order::latest('id')->firstOrFail();
    }

    private function uploadProof(Order $order)
    {
        return $this->actingAs($this->customer)->post("/orders/{$order->id}/proof", ['payment_proof' => UploadedFile::fake()->image('bukti.jpg')]);
    }

    private function verify(Order $order, string $action)
    {
        return $this->actingAs($this->admin)->post("/admin/orders/{$order->id}/verify-payment", ['action' => $action]);
    }

    public function test_billed_total_matches_what_cart_and_checkout_show(): void
    {
        $this->actingAs($this->customer)->post('/cart', ['product_id' => $this->product->id, 'quantity' => 2]);
        $this->get('/cart')->assertSee('Rp 50.000')->assertDontSee('Pajak');
        $this->get('/checkout')->assertSee('Rp 62.000');
        CartItem::query()->delete();

        $this->assertEquals(62000, $this->checkout()->total_amount);

        $pickup = $this->checkout('pickup');
        $this->assertEquals(50000, $pickup->total_amount);
        $this->assertStringStartsWith('Ambil di toko', $pickup->shipping_address);
    }

    public function test_customer_cannot_touch_another_customers_cart(): void
    {
        $this->actingAs($this->customer)->post('/cart', ['product_id' => $this->product->id, 'quantity' => 2]);
        $item = CartItem::firstOrFail();

        $this->actingAs(User::factory()->create(['role' => 'customer'])->fresh());
        $this->patch("/cart/{$item->id}", ['quantity' => 5]);
        $this->delete("/cart/{$item->id}");
        $this->assertSame(2, $item->fresh()?->quantity);

        $this->actingAs($this->customer)->patch("/cart/{$item->id}", ['quantity' => 3]);
        $this->assertSame(3, $item->fresh()->quantity);
        $this->delete("/cart/{$item->id}");
        $this->assertNull($item->fresh());
    }

    public function test_paid_order_stays_paid_after_another_upload(): void
    {
        $order = $this->checkout();
        $this->uploadProof($order);
        $this->verify($order, 'approve');
        $this->uploadProof($order)->assertSessionHas('error');

        $this->assertSame('paid', $order->fresh()->payment_status);
    }

    public function test_rejected_payment_can_be_uploaded_again(): void
    {
        $order = $this->checkout();
        $this->uploadProof($order);
        $this->verify($order, 'reject')->assertSessionHasNoErrors();
        $this->assertSame('unpaid', $order->fresh()->payment_status);

        $this->uploadProof($order);
        $this->assertSame('waiting_verification', $order->fresh()->payment_status);
        $this->assertCount(1, Storage::disk('public')->files('payment_proofs'));
    }

    public function test_cancelled_order_cannot_be_approved_or_paid(): void
    {
        $order = $this->checkout();
        $this->uploadProof($order);
        $this->actingAs($this->admin)->post("/admin/orders/{$order->id}/status", ['status' => 'cancelled']);
        $this->verify($order, 'approve')->assertSessionHas('error');
        $this->uploadProof($order)->assertSessionHas('error');

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(10, $this->product->fresh()->stock);
        $this->get("/orders/{$order->id}")->assertOk()->assertSee('telah dibatalkan');
    }

    public function test_sales_history_survives_deleting_category_and_account(): void
    {
        $order = $this->checkout();
        $this->uploadProof($order);
        $this->verify($order, 'approve');

        $this->delete("/admin/products/{$this->product->id}");
        $this->delete("/admin/categories/{$this->product->category_id}")->assertSessionHas('success');
        $this->customer->delete();

        $this->assertNull($this->product->fresh());
        $this->assertSame('Croissant', OrderItem::firstOrFail()->product_name);
        $this->get("/admin/orders/{$order->id}")->assertOk()->assertSee('Croissant')->assertSee('Akun dihapus');
        foreach (['/admin/orders', '/admin/orders?export=csv', '/admin/verify-payments', '/admin/dashboard'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/admin/reports')->assertOk()->assertSee('Croissant')->assertSee('Rp 62.000');
    }

    public function test_report_counts_only_paid_orders_inside_the_period(): void
    {
        $this->travelTo(today()->setTime(23, 59));
        $make = function (int $amount, $at, array $extra = []) {
            $order = Order::create($extra + ['user_id' => $this->customer->id, 'order_code' => uniqid(), 'total_amount' => $amount, 'shipping_address' => 'x', 'status' => 'completed', 'payment_status' => 'paid']);
            $order->forceFill(['created_at' => $at])->save();
        };
        $make(300, now());
        $make(100, today()->subDays(6));
        $make(200, today()->subDays(7));
        $make(999, now(), ['payment_status' => 'unpaid']);
        $make(999, now(), ['status' => 'cancelled']);

        $report = app(ReportService::class)->summary('mingguan');
        $this->assertEquals(400, $report['revenue']);
        $this->assertEquals([100, 0, 0, 0, 0, 0, 300], $report['values']);
        $this->assertEquals(100.0, $report['revenueChange']);
        $this->assertEquals(300, app(ReportService::class)->summary('harian')['values'][7]);
        $this->assertEquals(600, app(ReportService::class)->summary('bulanan')['values'][3] + app(ReportService::class)->summary('bulanan')['values'][2]);
    }

    public function test_empty_shop_reports_zero(): void
    {
        foreach (['harian', 'mingguan', 'bulanan', 'ngawur'] as $period) {
            $this->actingAs($this->admin)->get("/admin/reports?period={$period}")->assertOk()->assertSee('Belum ada penjualan');
        }
    }

    public function test_delivery_order_keeps_every_checkout_field(): void
    {
        $this->assertSame('Sari Dewi (081200001111), Jl. Panjang No. 10, Bandung 40123', $this->checkout()->shipping_address);

        $this->post('/cart', ['product_id' => $this->product->id, 'quantity' => 1]);
        $this->from('/checkout')->followingRedirects()
            ->post('/checkout', ['delivery_type' => 'delivery', 'shipping_address' => 'Jl. Panjang No. 10', 'postal_code' => 'abc'])
            ->assertSee('Nama depan penerima wajib diisi.')->assertSee('Kota / kabupaten wajib diisi.')
            ->assertSee('Kode pos harus 5 angka.')->assertSee('Nomor telepon penerima wajib diisi.');
    }

    public function test_status_page_follows_the_real_order_state(): void
    {
        $order = $this->checkout();
        $this->uploadProof($order);
        $this->get("/orders/{$order->id}")->assertSee('Menunggu Verifikasi Pembayaran')->assertSee('Alamat Pengiriman')
            ->assertDontSee('Andi Kurniawan')->assertDontSee('Estimasi Tiba');

        $this->verify($order, 'approve');
        $this->actingAs($this->customer)->get("/orders/{$order->id}")->assertSee('Sedang Diproses');

        $pickup = $this->checkout('pickup');
        $this->get("/orders/{$pickup->id}/status-tracking")->assertSee('Lokasi Pengambilan')->assertDontSee('Alamat Pengiriman');
    }

    public function test_payment_page_shows_only_configured_methods(): void
    {
        $order = $this->checkout();
        $this->get("/orders/{$order->id}")->assertOk()->assertSee('belum diatur')->assertDontSee('SCAN QRIS');

        $form = SettingService::defaults();
        unset($form['maintenance_mode']);
        $this->actingAs($this->admin)->post('/admin/settings', array_merge($form, [
            'bank_name' => 'BNI', 'bank_account_number' => '99887766', 'bank_account_name' => 'Toko', 'qris_image' => UploadedFile::fake()->image('qris.png'),
        ]))->assertSessionHasNoErrors();
        $this->post('/admin/settings', array_merge($form, ['bank_name' => 'BNI', 'bank_account_number' => '99887766', 'bank_account_name' => 'Toko', 'qris_image' => null]));
        $this->get('/admin/settings')->assertOk();

        $this->actingAs($this->customer)->get("/orders/{$order->id}")->assertSee('99887766')->assertSee('SCAN QRIS')->assertDontSee('belum diatur');
    }

    public function test_catalog_search_respects_category_availability_and_sort(): void
    {
        $other = Category::create(['name' => 'Kue', 'slug' => 'kue']);
        $make = fn (string $name, array $extra = []) => Product::create($extra + ['category_id' => $this->product->category_id, 'name' => $name, 'slug' => \Illuminate\Support\Str::slug($name), 'price' => 10000, 'stock' => 5]);
        $make('Roti Mentega', ['description' => 'Mirip croissant']);
        $make('Croissant Kue', ['category_id' => $other->id]);
        $make('Croissant Nonaktif', ['is_available' => false]);
        $make('Donat');

        $names = fn (string $query) => $this->get("/shop?{$query}")->assertOk()->viewData('products')->pluck('name')->all();

        $this->assertSame(['Roti Mentega', 'Croissant'], $names('category=roti&search=croissant&sort=price_low'));
        $this->assertSame(['Croissant', 'Roti Mentega'], $names('category=roti&search=croissant&sort=price_high'));
        $this->get('/shop?search=zzz')->assertSee('Tidak ada produk yang cocok');
    }

    public function test_home_shows_store_profile_and_contact_from_settings(): void
    {
        SettingService::setMany(['store_name' => 'Roti Bu Ani', 'store_description' => 'Roti rumahan sejak 1998.', 'whatsapp_number' => '0813-2222-3333', 'contact_email' => 'ani@contoh.test', 'store_address' => 'Jl. Mawar 5', 'shipping_notes' => null]);

        $this->get('/')->assertOk()->assertSee('Tentang Roti Bu Ani')->assertSee('Roti rumahan sejak 1998.')->assertSee('Jl. Mawar 5')
            ->assertSee('https://wa.me/6281322223333')->assertSee('mailto:ani@contoh.test')->assertDontSee('>Pengiriman<', false);
        $this->get('/shop')->assertSee('https://wa.me/6281322223333');
    }

    public function test_opening_hours_are_saved_and_shown(): void
    {
        $this->get('/')->assertDontSee('Jam Buka');

        $form = SettingService::defaults();
        unset($form['maintenance_mode'], $form['qris_image']);
        $form['opening_hours'] = array_fill_keys(SettingService::DAYS, ['open' => '07:30', 'close' => '19:00']);
        $form['opening_hours']['Minggu'] = ['open' => '', 'close' => ''];

        $this->actingAs($this->admin)->post('/admin/settings', $form)->assertSessionHasNoErrors();
        $this->get('/admin/settings')->assertOk()->assertSee('07:30');
        $this->get('/')->assertSee('Jam Buka')->assertSee('07:30 - 19:00')->assertSee('Tutup');

        $form['opening_hours']['Senin'] = ['open' => '20:00', 'close' => '08:00'];
        $form['opening_hours']['Selasa'] = ['open' => '08:00', 'close' => ''];
        $this->from('/admin/settings')->followingRedirects()->post('/admin/settings', $form)
            ->assertSee('Jam tutup Senin harus setelah jam buka.')->assertSee('Jam tutup Selasa wajib diisi.');
        $this->assertSame('07:30', SettingService::get('opening_hours')['Senin']['open']);
    }

    public function test_only_buyers_with_completed_order_can_review_once(): void
    {
        $this->customer->update(['name' => 'Budi Santoso']);
        $this->get('/shop/croissant')->assertSee('Belum ada ulasan')->assertSee('untuk menulis ulasan')->assertDontSee('Tulis Ulasan');

        $url = "/products/{$this->product->id}/review";
        $order = $this->checkout();
        $this->get('/shop/croissant')->assertSee('setelah pesanan Anda untuk produk ini selesai')->assertDontSee('Tulis Ulasan');
        $this->from('/shop/croissant')->post($url, ['rating' => 5])->assertSessionHas('error');
        $this->assertSame(0, $this->product->reviews()->count());

        $order->update(['status' => 'completed']);
        $this->get('/shop/croissant')->assertSee('Tulis Ulasan');
        $this->actingAs($this->admin)->post($url, ['rating' => 1])->assertSessionHas('error');
        $this->actingAs($this->customer)->from('/shop/croissant')->post($url, ['rating' => 5, 'comment' => '<b>Renyah</b>'])->assertRedirect('/shop/croissant#ulasan');
        $this->post($url, ['rating' => 4, 'comment' => '<b>Enak</b>']);
        $this->assertSame(1, $this->product->reviews()->count());

        $this->actingAs($this->admin)->get('/shop/croissant')->assertSee('4,0 dari 5 (1 ulasan)')->assertSee('<b>Enak</b>')
            ->assertDontSee('<b>Enak</b>', false)->assertDontSee('Santoso');

        $this->actingAs($this->customer)->from('/shop/croissant')->followingRedirects()->post($url, ['rating' => 9])->assertSee('Pilih nilai dari 1 sampai 5.');
    }

    public function test_only_admin_can_delete_reviews(): void
    {
        $review = $this->product->reviews()->create(['user_id' => $this->customer->id, 'rating' => 1, 'comment' => 'Spam promo']);

        $this->actingAs($this->customer)->delete("/admin/reviews/{$review->id}");
        $this->assertModelExists($review);

        $this->actingAs($this->admin)->get('/admin/reviews')->assertOk()->assertSee('Spam promo')->assertSee('Croissant');
        $this->from('/admin/reviews')->delete("/admin/reviews/{$review->id}")->assertRedirect('/admin/reviews');
        $this->assertModelMissing($review);
        $this->get('/shop/croissant')->assertDontSee('Spam promo');
    }

    public function test_store_name_from_settings_is_used_everywhere(): void
    {
        SettingService::setMany(['store_name' => 'Roti Bu Ani']);

        foreach (['/', '/shop', '/login', '/register', '/forgot-password', '/admin/login'] as $url) {
            $this->get($url)->assertOk()->assertSee('Roti Bu Ani')->assertDontSee('Toko Pesan Roti');
        }
        $this->get('/shop')->assertSee('<title>Katalog Produk - Roti Bu Ani</title>', false);
        $this->actingAs($this->customer)->get('/cart')->assertSee('Roti Bu Ani')->assertDontSee('Toko Pesan Roti');
        $this->actingAs($this->admin)->get('/admin/dashboard')->assertSee('<title>Roti Bu Ani - Admin Panel</title>', false);
    }

    public function test_customer_can_cancel_only_own_unpaid_order(): void
    {
        $order = $this->checkout();
        $this->assertSame(8, $this->product->fresh()->stock);

        $this->actingAs(User::factory()->create(['role' => 'customer'])->fresh())->post("/orders/{$order->id}/cancel")->assertNotFound();
        $this->assertSame('pending', $order->fresh()->status);

        $this->actingAs($this->customer)->get("/orders/{$order->id}")->assertSee('Batalkan Pesanan');
        $this->post("/orders/{$order->id}/cancel")->assertSessionHas('success');
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->post("/orders/{$order->id}/cancel")->assertSessionHas('error');
        $this->assertSame(10, $this->product->fresh()->stock);

        // Bukti pernah diunggah, termasuk yang ditolak: tidak bisa batal sendiri
        $paid = $this->checkout();
        $this->uploadProof($paid);
        $this->post("/orders/{$paid->id}/cancel")->assertSessionHas('error');
        $this->verify($paid, 'reject');
        $this->actingAs($this->customer)->get("/orders/{$paid->id}")->assertDontSee('Batalkan Pesanan');
        $this->post("/orders/{$paid->id}/cancel")->assertSessionHas('error');
        $this->assertSame(8, $this->product->fresh()->stock);
    }

    public function test_theme_toggle_is_on_every_layout(): void
    {
        foreach (['/', '/login', '/admin/login'] as $url) {
            $this->get($url)->assertSee('data-theme-toggle', false)->assertSee("localStorage.getItem('theme')", false);
        }
        $this->actingAs($this->customer)->get('/cart')->assertSee('data-theme-toggle', false);
        $this->actingAs($this->admin)->get('/admin/dashboard')->assertSee('data-theme-toggle', false);
    }

    public function test_admin_can_add_and_reduce_stock_without_going_below_zero(): void
    {
        $url = "/admin/stock/{$this->product->id}";
        $this->actingAs($this->customer)->post($url, ['quantity' => 5, 'action' => 'add']);
        $this->assertSame(10, $this->product->fresh()->stock);

        $this->actingAs($this->admin)->get('/admin/stock')->assertOk()->assertSee('Croissant')->assertSee($url, false);
        $this->from('/admin/stock')->post($url, ['quantity' => 5, 'action' => 'add'])->assertRedirect('/admin/stock')->assertSessionHas('success');
        $this->post($url, ['quantity' => 15, 'action' => 'reduce'])->assertSessionHas('success');
        $this->assertSame(0, $this->product->fresh()->stock);

        $this->post($url, ['quantity' => 1, 'action' => 'reduce'])->assertSessionHas('error');
        $this->post($url, ['quantity' => -5, 'action' => 'reduce'])->assertSessionHasErrors('quantity');
        $this->assertSame(0, $this->product->fresh()->stock);
        $this->assertTrue($this->product->fresh()->is_available);
    }

    public function test_order_statuses_are_shown_in_indonesian(): void
    {
        $order = $this->checkout();
        $this->get('/orders')->assertSee('Menunggu')->assertSee('Belum Dibayar')->assertDontSee('PENDING')->assertDontSee('Unpaid');
        $this->actingAs($this->admin)->get("/admin/orders/{$order->id}")->assertSee('Belum Dibayar')->assertDontSee('PENDING')->assertDontSee('COMPLETED');

        $this->actingAs($this->customer)->post("/orders/{$order->id}/cancel");
        $this->get('/orders')->assertSee('Dibatalkan')->assertDontSee('CANCELLED');
        $this->actingAs($this->admin)->get('/admin/orders')->assertSee('• Dibatalkan')->assertDontSee('• Menunggu Pembayaran');
        $this->get('/admin/orders?status=unpaid')->assertDontSee($order->order_code);
    }

    public function test_dates_menus_and_order_export_are_indonesian(): void
    {
        $order = $this->checkout();
        $order->forceFill(['created_at' => '2026-12-25 10:00:00'])->save();
        $this->get('/orders')->assertSee('25 Des 2026')->assertSee('Profil Saya')->assertSee('Keluar')->assertDontSee('Logout');

        $csv = $this->actingAs($this->admin)->get('/admin/orders?export=csv')->streamedContent();
        $this->assertStringContainsString('Belum Dibayar', $csv);
        $this->assertStringContainsString('Menunggu', $csv);
        $this->assertStringNotContainsString('pending', $csv);
    }

    public function test_form_errors_are_indonesian_and_always_shown(): void
    {
        $this->from('/register')->followingRedirects()
            ->post('/register', ['name' => '', 'email' => $this->customer->email, 'password' => 'abc', 'password_confirmation' => 'xyz'])
            ->assertSee('Nama wajib diisi.')->assertSee('Email sudah dipakai.')->assertSee('Konfirmasi password tidak cocok.');

        $this->actingAs($this->customer)->from('/profile')->followingRedirects()
            ->patch('/profile', ['name' => 'Budi', 'email' => 'salah'])->assertSee('Email harus berupa alamat email yang benar');

        $this->actingAs($this->admin)->from('/admin/products/create')->followingRedirects()
            ->post('/admin/products', ['name' => 'X', 'price' => -1, 'stock' => 'a'])
            ->assertSee('Kategori wajib diisi.')->assertSee('Harga minimal 0.')->assertSee('Stok harus berupa angka bulat.');
        $this->from('/admin/categories')->followingRedirects()->post('/admin/categories', ['name' => ''])->assertSee('Nama wajib diisi.');
    }

    // Aturan baru tanpa terjemahan akan tampil dalam bahasa Inggris ke pengguna
    public function test_every_validation_rule_in_use_is_translated(): void
    {
        $code = '';
        foreach (['Http/Requests', 'Http/Controllers'] as $dir) {
            foreach (\Illuminate\Support\Facades\File::allFiles(app_path($dir)) as $file) {
                $code .= $file->getContents();
            }
        }
        $known = require lang_path('id/validation.php');
        $all = array_keys(require base_path('vendor/laravel/framework/src/Illuminate/Translation/lang/en/validation.php'));
        preg_match_all("/['|]([a-z_]+)(?=[|:'])/", $code, $m);
        $used = array_diff(array_intersect($all, $m[1]), ['password', 'custom', 'attributes', 'date', 'url']);
        $this->assertSame([], array_values(array_diff($used, array_keys($known))));
    }

    public function test_duplicate_names_are_rejected_with_a_message(): void
    {
        $product = ['category_id' => $this->product->category_id, 'price' => 1000, 'stock' => 5, 'is_available' => 1];
        $this->actingAs($this->admin);

        $this->post('/admin/products', ['name' => 'croissant!'] + $product)->assertSessionHasErrors('name');
        $this->post('/admin/products', ['name' => '???'] + $product)->assertSessionHasErrors('name');
        $this->post('/admin/categories', ['name' => 'Roti'])->assertSessionHasErrors('name');

        // Menyimpan ulang dengan nama sendiri tetap boleh
        $this->put("/admin/products/{$this->product->id}", ['name' => 'Croissant'] + $product)->assertSessionHasNoErrors();
        $this->put("/admin/categories/{$this->product->category_id}", ['name' => 'Roti'])->assertSessionHasNoErrors();
        $this->post('/admin/products', ['name' => 'Donat'] + $product)->assertSessionHasNoErrors();
        $this->put('/admin/products/' . Product::where('slug', 'donat')->value('id'), ['name' => 'Croissant'] + $product)->assertSessionHasErrors('name');
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $this->actingAs($this->admin)->delete("/admin/categories/{$this->product->category_id}")->assertSessionHas('error');
        $this->assertModelExists($this->product);
        $this->assertModelExists($this->product->category);
    }

    public function test_blocked_customer_is_logged_out_on_next_request(): void
    {
        $this->actingAs($this->customer)->get('/orders')->assertOk();
        $this->customer->forceFill(['is_active' => false])->save();

        $this->get('/orders')->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_seeder_never_uses_a_known_password_in_production(): void
    {
        User::query()->delete();
        $this->app['env'] = 'production';
        try {
            (new \Database\Seeders\UserSeeder)->run();
            $this->fail('Seeder harus berhenti tanpa ADMIN_PASSWORD.');
        } catch (\RuntimeException) {
            $this->assertSame(0, User::count());
        }

        config(['app.admin_password' => 'rahasia-panjang']);
        (new \Database\Seeders\UserSeeder)->run();
        $this->assertSame(['admin@tokopesanroti.com'], User::pluck('email')->all());
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('rahasia-panjang', User::first()->password));
    }

    public function test_customer_spending_counts_only_paid_orders(): void
    {
        $make = fn (int $amount, array $extra) => Order::create($extra + ['user_id' => $this->customer->id, 'order_code' => uniqid(), 'total_amount' => $amount, 'shipping_address' => 'x', 'status' => 'pending', 'payment_status' => 'unpaid']);
        $make(70000, ['status' => 'completed', 'payment_status' => 'paid']);
        $make(11000, ['status' => 'cancelled', 'payment_status' => 'paid']);
        $make(22000, []);
        User::factory()->create(['role' => 'customer', 'name' => 'Belum Pesan']);

        $this->actingAs($this->admin)->get('/admin/customers')->assertOk()->assertSee('Rp 70.000')->assertSee('3 Pesanan')->assertDontSee('Rp 103.000');
        $csv = $this->get('/admin/customers/export?order_filter=has_orders')->streamedContent();
        $this->assertStringContainsString('70.000', $csv);
        $this->assertStringNotContainsString('Belum Pesan', $csv);
    }

    public function test_every_category_page_is_reachable(): void
    {
        foreach (range(1, 10) as $i) {
            Category::create(['name' => "Kategori {$i}", 'slug' => "kategori-{$i}"]);
        }
        $this->actingAs($this->admin)->get('/admin/categories')->assertSee('page=2', false);
        $this->get('/admin/categories?page=2')->assertOk()->assertSee('Kategori 10');
    }

    public function test_low_stock_means_the_same_on_every_admin_page(): void
    {
        $this->product->update(['stock' => Product::LOW_STOCK]);
        $this->actingAs($this->admin);

        $this->get('/admin/products?stock_status=low')->assertSee('Croissant')->assertSee('Menipis (10)');
        $this->get('/admin/products?stock_status=available')->assertDontSee('Croissant');
        $this->get('/admin/stock?filter=low')->assertSee('Croissant');
        $this->get('/admin/dashboard')->assertSee('Croissant');
    }

    // Web harus tampil utuh tanpa internet, termasuk setelah dipasang dari nol
    public function test_pages_and_seed_data_load_nothing_from_other_sites(): void
    {
        $this->seed();
        $this->product->update(['image' => null]);
        $external = '/(?:src|srcset)="https?:\/\/(?!localhost)|<link[^>]+href="https?:\/\/(?!localhost)/';

        foreach (['/', '/shop', '/shop/croissant', '/login'] as $url) {
            $this->assertDoesNotMatchRegularExpression($external, $this->get($url)->assertOk()->getContent(), $url);
        }
        $this->actingAs($this->admin);
        foreach (['/admin/dashboard', '/admin/products', '/admin/reports', '/admin/categories'] as $url) {
            $this->assertDoesNotMatchRegularExpression($external, $this->get($url)->assertOk()->getContent(), $url);
        }
    }

    public function test_product_page_shows_own_allergens(): void
    {
        $this->get('/shop/croissant')->assertOk()->assertDontSee('VEGAN')->assertSee('Belum ada informasi');
        $this->product->update(['allergens' => 'Gluten, susu']);
        $this->get('/shop/croissant')->assertSee('Gluten, susu');
    }
}
