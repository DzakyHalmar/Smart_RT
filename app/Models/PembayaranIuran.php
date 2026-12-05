<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembayaranIuran extends Model
{
    protected $table = 'pembayaran_iuran';

    protected $fillable = [
        'warga_id',
        'no_kk',
        'bulan',
        'tahun',
        'nominal',
        'metode_pembayaran',
        'bukti_pembayaran',
        'status',
        'catatan_admin',
        'iuran_id',
        'diverifikasi_oleh',
        'tanggal_verifikasi',
    ];

    protected function casts(): array
    {
        return [
            'bulan' => 'integer',
            'tahun' => 'integer',
            'nominal' => 'decimal:2',
            'tanggal_verifikasi' => 'datetime',
        ];
    }

    public function warga(): BelongsTo
    {
        return $this->belongsTo(Warga::class);
    }

    public function iuran(): BelongsTo
    {
        return $this->belongsTo(Iuran::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}