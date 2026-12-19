<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->string('email', 100)->nullable()->after('username');
            $table->string('no_hp', 20)->nullable()->after('email');
            $table->string('foto', 255)->nullable()->after('no_hp');
        });
    }

    public function down(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->dropColumn(['email', 'no_hp', 'foto']);
        });
    }
};
