<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('iuran', function (Blueprint $table) {
            $table->string('no_kk', 16)->nullable()->after('warga_id');
        });

        // Hubungkan catatan iuran dengan nomor KK warga.
        DB::statement("
            UPDATE iuran
            INNER JOIN warga ON iuran.warga_id = warga.id
            SET iuran.no_kk = warga.no_kk
            WHERE iuran.no_kk IS NULL
        ");

        Schema::table('iuran', function (Blueprint $table) {
            // Buat index khusus agar foreign key tetap terlindungi.
            $table->index('warga_id', 'iuran_warga_id_index');

            // Hapus unique index lama.
            $table->dropUnique('iuran_warga_tahun_bulan_unique');

            // Buat unique index berdasarkan nomor KK.
            $table->unique(
                ['no_kk', 'tahun', 'bulan'],
                'iuran_no_kk_tahun_bulan_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('iuran', function (Blueprint $table) {
            $table->dropUnique('iuran_no_kk_tahun_bulan_unique');

            // Kembalikan unique index lama.
            $table->unique(
                ['warga_id', 'tahun', 'bulan'],
                'iuran_warga_tahun_bulan_unique'
            );

            // Index khusus tidak lagi diperlukan.
            $table->dropIndex('iuran_warga_id_index');

            $table->dropColumn('no_kk');
        });
    }
};
