<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('booking', 'bukti_bayar')) {
            Schema::table('booking', function (Blueprint $table) {
                $table->string('bukti_bayar')->nullable()->after('nominal_dibayar');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('booking', 'bukti_bayar')) {
            Schema::table('booking', function (Blueprint $table) {
                $table->dropColumn('bukti_bayar');
            });
        }
    }
};