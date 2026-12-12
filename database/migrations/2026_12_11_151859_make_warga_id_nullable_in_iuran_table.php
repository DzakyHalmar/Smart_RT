<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('iuran', function (Blueprint $table) {
            $table->dropForeign(['warga_id']);
        });

        Schema::table('iuran', function (Blueprint $table) {
            $table->unsignedBigInteger('warga_id')->nullable()->change();
        });

        Schema::table('iuran', function (Blueprint $table) {
            $table->foreign('warga_id')
                ->references('id')
                ->on('warga')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('iuran', function (Blueprint $table) {
            $table->dropForeign(['warga_id']);
        });

        Schema::table('iuran', function (Blueprint $table) {
            $table->unsignedBigInteger('warga_id')->nullable(false)->change();
        });

        Schema::table('iuran', function (Blueprint $table) {
            $table->foreign('warga_id')
                ->references('id')
                ->on('warga')
                ->onDelete('cascade');
        });
    }
};
