<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('guide', 'jadwal_otomatis')) {
            Schema::table('guide', function (Blueprint $table) {
                $table->boolean('jadwal_otomatis')->default(false);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('guide', 'jadwal_otomatis')) {
            Schema::table('guide', function (Blueprint $table) {
                $table->dropColumn('jadwal_otomatis');
            });
        }
    }
};