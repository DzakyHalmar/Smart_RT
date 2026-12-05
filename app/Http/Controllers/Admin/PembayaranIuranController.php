<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Iuran;
use App\Models\PembayaranIuran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PembayaranIuranController extends Controller
{
    /**
     * Menampilkan daftar pembayaran QRIS.
     */
    public function index()
    {
        $pembayaran = PembayaranIuran::with('warga', 'admin')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $jumlahMenunggu = PembayaranIuran::where(
            'status',
            'menunggu_verifikasi'
        )->count();

        return view(
            'admin.pembayaran-iuran.index',
            compact('pembayaran', 'jumlahMenunggu')
        );
    }

    /**
     * Menerima pembayaran QRIS.
     */
    public function terima(PembayaranIuran $pembayaranIuran)
    {
        DB::transaction(function () use ($pembayaranIuran) {
            // Kunci data pembayaran agar tidak diproses bersamaan.
            $pembayaran = PembayaranIuran::whereKey($pembayaranIuran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pembayaran->status !== 'menunggu_verifikasi') {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Pembayaran ini sudah pernah diproses.',
                ]);
            }

            // Cari catatan iuran berdasarkan KK, bulan, dan tahun.
            $iuran = Iuran::where('no_kk', $pembayaran->no_kk)
                ->where('bulan', $pembayaran->bulan)
                ->where('tahun', $pembayaran->tahun)
                ->lockForUpdate()
                ->first();

            // Periksa apakah iuran sudah lunas.
            if ($iuran && $iuran->status === 'lunas') {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Iuran bulan tersebut sudah tercatat lunas. Periksa kartu iuran terlebih dahulu.',
                ]);
            }

            // Perbarui catatan iuran jika sudah tersedia.
            if ($iuran) {
                $iuran->update([
                    'warga_id' => $pembayaran->warga_id,
                    'jenis_iuran' => 'Iuran Bulanan',
                    'nominal' => $pembayaran->nominal,
                    'tanggal_iuran' => now()->toDateString(),
                    'status' => 'lunas',
                ]);
            } else {
                // Buat catatan iuran baru jika belum tersedia.
                $iuran = Iuran::create([
                    'warga_id' => $pembayaran->warga_id,
                    'no_kk' => $pembayaran->no_kk,
                    'bulan' => $pembayaran->bulan,
                    'tahun' => $pembayaran->tahun,
                    'jenis_iuran' => 'Iuran Bulanan',
                    'nominal' => $pembayaran->nominal,
                    'tanggal_iuran' => now()->toDateString(),
                    'status' => 'lunas',
                ]);
            }

            // Tandai pembayaran QRIS sebagai diterima.
            $pembayaran->update([
                'status' => 'diterima',
                'iuran_id' => $iuran->id,
                'diverifikasi_oleh' => auth()->id(),
                'tanggal_verifikasi' => now(),
                'catatan_admin' => null,
            ]);
        });

        return redirect()
            ->route('admin.pembayaran-iuran.index')
            ->with(
                'success',
                'Pembayaran QRIS berhasil diterima dan iuran sudah tercatat lunas.'
            );
    }

    /**
     * Menolak pembayaran QRIS.
     */
    public function tolak(
        Request $request,
        PembayaranIuran $pembayaranIuran
    ) {
        $validated = $request->validate([
            'catatan_admin' => [
                'required',
                'string',
                'max:1000',
            ],
        ], [
            'catatan_admin.required' => 'Catatan penolakan wajib diisi.',
            'catatan_admin.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        DB::transaction(function () use (
            $pembayaranIuran,
            $validated
        ) {
            $pembayaran = PembayaranIuran::whereKey($pembayaranIuran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pembayaran->status !== 'menunggu_verifikasi') {
                throw ValidationException::withMessages([
                    'pembayaran' => 'Pembayaran ini sudah pernah diproses.',
                ]);
            }

            $pembayaran->update([
                'status' => 'ditolak',
                'catatan_admin' => $validated['catatan_admin'],
                'diverifikasi_oleh' => auth()->id(),
                'tanggal_verifikasi' => now(),
            ]);
        });

        return redirect()
            ->route('admin.pembayaran-iuran.index')
            ->with('success', 'Pembayaran berhasil ditolak.');
    }
}
