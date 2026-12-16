<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // cod = bayar di tempat, transfer = transfer bank manual
            $table->string('metode_pembayaran')->default('cod')->after('catatan');

            // belum_bayar, menunggu_verifikasi, lunas, ditolak
            $table->string('status_pembayaran')->default('belum_bayar')->after('metode_pembayaran');

            // path file bukti transfer (storage/app/public/bukti-pembayaran)
            $table->string('bukti_pembayaran')->nullable()->after('status_pembayaran');

            // waktu pembayaran dinyatakan lunas oleh admin
            $table->timestamp('dibayar_at')->nullable()->after('bukti_pembayaran');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'metode_pembayaran',
                'status_pembayaran',
                'bukti_pembayaran',
                'dibayar_at',
            ]);
        });
    }
};
