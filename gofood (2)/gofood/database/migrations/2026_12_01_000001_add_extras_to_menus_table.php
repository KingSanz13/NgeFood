<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->unsignedInteger('prep_time')->default(15)->after('tersedia');
            $table->boolean('is_featured')->default(false)->after('prep_time');
            $table->string('badge', 40)->nullable()->after('is_featured');
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn(['prep_time', 'is_featured', 'badge']);
        });
    }
};
