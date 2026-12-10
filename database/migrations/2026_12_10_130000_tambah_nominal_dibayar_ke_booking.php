<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('booking', 'nominal_dibayar')) {
            Schema::table('booking', function (Blueprint $table) {
                $table->unsignedInteger('nominal_dibayar')->nullable()->after('tanggal_bayar');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('booking', 'nominal_dibayar')) {
            Schema::table('booking', function (Blueprint $table) {
                $table->dropColumn('nominal_dibayar');
            });
        }
    }
};