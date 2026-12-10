<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('guide', function (Blueprint $table) {
            if (! Schema::hasColumn('guide', 'jam_layanan_mulai')) {
                $table->time('jam_layanan_mulai')->default('08:00:00');
            }
            if (! Schema::hasColumn('guide', 'jam_layanan_selesai')) {
                $table->time('jam_layanan_selesai')->default('17:00:00');
            }
        });
    }

    public function down(): void
    {
        Schema::table('guide', function (Blueprint $table) {
            if (Schema::hasColumn('guide', 'jam_layanan_mulai')) {
                $table->dropColumn('jam_layanan_mulai');
            }
            if (Schema::hasColumn('guide', 'jam_layanan_selesai')) {
                $table->dropColumn('jam_layanan_selesai');
            }
        });
    }
};