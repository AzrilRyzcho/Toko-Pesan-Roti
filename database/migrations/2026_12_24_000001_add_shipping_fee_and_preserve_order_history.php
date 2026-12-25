<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('allergens')->nullable()->after('description');
        });

        // Pesanan lama tidak pernah ditagih ongkir, jadi nilainya memang 0.
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('shipping_fee', 12, 2)->default(0)->after('total_amount');
        });
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('product_name')->default('')->after('product_id');
        });
        DB::table('order_items')->update([
            'product_name' => DB::raw('(select name from products where products.id = order_items.product_id)'),
        ]);

        // Hapus akun/produk/kategori tidak boleh lagi ikut menghapus riwayat penjualan.
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->unsignedBigInteger('product_id')->nullable()->change();
            $table->foreign('product_id')->references('id')->on('products')->nullOnDelete();
        });
    }

    // user_id/product_id tetap nullable: mengembalikan cascade akan membuang riwayat yang sudah diselamatkan.
    public function down(): void
    {
        Schema::table('order_items', fn (Blueprint $table) => $table->dropColumn('product_name'));
        Schema::table('orders', fn (Blueprint $table) => $table->dropColumn('shipping_fee'));
        Schema::table('products', fn (Blueprint $table) => $table->dropColumn('allergens'));
    }
};
