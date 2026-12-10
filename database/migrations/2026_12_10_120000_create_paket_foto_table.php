<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('paket_foto')) {
            return;
        }

        Schema::create('paket_foto', function (Blueprint $table) {
            $table->increments('id_foto');
            $table->unsignedInteger('id_paket')->index();
            $table->string('foto', 255);
            $table->unsignedTinyInteger('urutan')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paket_foto');
    }
};