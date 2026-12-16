<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemasok', function (Blueprint $table) {
            $table->integer('id_pemasok')->autoIncrement();
            $table->string('nama_pemasok', 100);
            $table->string('alamat', 255)->nullable();
            $table->string('telepon', 20)->nullable();
            $table->string('email', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemasok');
    }
};
