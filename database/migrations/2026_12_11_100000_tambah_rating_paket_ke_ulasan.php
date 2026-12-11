<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('ulasan', 'rating_paket')) {
            Schema::table('ulasan', function (Blueprint $table) {
                // rating = nilai untuk guide (sudah ada), rating_paket = nilai untuk wisatanya
                $table->unsignedTinyInteger('rating_paket')->nullable()->after('rating');
            });

            // Ulasan lama: nilai wisata disamakan dulu dengan nilai guide supaya tidak kosong
            DB::table('ulasan')->update(['rating_paket' => DB::raw('rating')]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('ulasan', 'rating_paket')) {
            Schema::table('ulasan', function (Blueprint $table) {
                $table->dropColumn('rating_paket');
            });
        }
    }
};