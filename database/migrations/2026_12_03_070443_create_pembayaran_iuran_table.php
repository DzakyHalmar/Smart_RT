<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran_iuran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('warga_id')
                ->constrained('warga')
                ->cascadeOnDelete();

            $table->string('no_kk', 16);
            $table->unsignedTinyInteger('bulan');
            $table->unsignedSmallInteger('tahun');

            $table->decimal('nominal', 12, 2);

            $table->string('metode_pembayaran')->default('QRIS GoPay');

            $table->string('bukti_pembayaran')->nullable();

            $table->enum('status', [
                'menunggu_verifikasi',
                'diterima',
                'ditolak'
            ])->default('menunggu_verifikasi');

            $table->text('catatan_admin')->nullable();

            $table->foreignId('iuran_id')
                ->nullable()
                ->constrained('iuran')
                ->nullOnDelete();

            $table->foreignId('diverifikasi_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('tanggal_verifikasi')->nullable();

            $table->timestamps();

            $table->index(['no_kk', 'tahun', 'bulan']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran_iuran');
    }
};
