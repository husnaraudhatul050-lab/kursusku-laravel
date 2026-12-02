<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            // Tambah kolom foto (nullable dulu agar tidak error jika ada data lama)
            $table->string('foto')->nullable()->after('phone');
            // Tambah kolom status dengan default 'Aktif'
            $table->string('status')->default('Aktif')->after('foto');
        });
    }

    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn(['foto', 'status']);
        });
    }
};