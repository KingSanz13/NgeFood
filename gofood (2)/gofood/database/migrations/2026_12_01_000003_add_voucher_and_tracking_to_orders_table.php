<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('subtotal', 12, 2)->default(0)->after('user_id');
            $table->string('voucher_code', 40)->nullable()->after('subtotal');
            $table->decimal('diskon', 12, 2)->default(0)->after('voucher_code');
            $table->unsignedInteger('estimasi_menit')->default(25)->after('dibayar_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['subtotal', 'voucher_code', 'diskon', 'estimasi_menit']);
        });
    }
};
