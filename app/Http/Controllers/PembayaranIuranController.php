<?php

namespace App\Http\Controllers;

use App\Models\Iuran;
use App\Models\PembayaranIuran;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class PembayaranIuranController extends Controller
{
    private const NOMINAL_BULANAN = 25000;

    private function namaBulan(): array
    {
        return [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
    }

    public function index()
    {
        $warga = Warga::query()
            ->where('status', 'aktif')
            ->where('status_keluarga', 'Kepala Keluarga')
            ->whereNotNull('no_kk')
            ->where('no_kk', '<>', '')
            ->orderBy('nama')
            ->get();

        return view('public.pembayaran-iuran.index', compact('warga'));
    }


    public function show(Warga $warga)
    {
        abort_if(
            $warga->status !== 'aktif'
            || $warga->status_keluarga !== 'Kepala Keluarga'
            || empty($warga->no_kk),
            404
        );

        $bulanList = $this->namaBulan();
        $tahun = now()->year;

        // Ambil bulan yang sudah lunas dari kartu iuran admin.
        $bulanLunas = Iuran::query()
            ->where('no_kk', $warga->no_kk)
            ->where('jenis_iuran', 'Iuran Bulanan')
            ->where('tahun', $tahun)
            ->where('status', 'lunas')
            ->pluck('bulan')
            ->map(fn ($bulan) => (int) $bulan)
            ->unique()
            ->toArray();

        // Ambil bulan yang sedang menunggu verifikasi QRIS.
        $bulanMenunggu = PembayaranIuran::query()
            ->where('no_kk', $warga->no_kk)
            ->where('tahun', $tahun)
            ->where('status', 'menunggu_verifikasi')
            ->pluck('bulan')
            ->map(fn ($bulan) => (int) $bulan)
            ->unique()
            ->toArray();

        // Tampilkan bulan yang belum lunas dan belum menunggu verifikasi.
        $bulanBelumBayar = collect(range(1, 12))
            ->reject(function ($bulan) use ($bulanLunas, $bulanMenunggu) {
                return in_array($bulan, $bulanLunas)
                    || in_array($bulan, $bulanMenunggu);
            })
            ->values();


        // Ambil status pembayaran QRIS untuk tahun berjalan.
        // Jika ada pengiriman ulang, tampilkan status pembayaran yang paling baru.
        $statusPembayaran = PembayaranIuran::query()
            ->where('no_kk', $warga->no_kk)
            ->where('tahun', $tahun)
            ->with('admin')
            ->orderByDesc('created_at')
            ->get()
            ->unique('bulan')
            ->values();



        return view(
            'public.pembayaran-iuran.show',
            compact(
                'warga',
                'bulanList',
                'bulanBelumBayar',
                'tahun',
                'statusPembayaran'
            )
        );

    }


    public function store(Request $request, Warga $warga)
    {

        abort_if(
            $warga->status !== 'aktif'
            || $warga->status_keluarga !== 'Kepala Keluarga'
            || empty($warga->no_kk),
            404
        );

        $validated = $request->validate([
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'between:2000,2100'],
            'bukti_pembayaran' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        $bulan = (int) $validated['bulan'];
        $tahun = (int) $validated['tahun'];

        $sudahLunas = Iuran::query()
            ->where('no_kk', $warga->no_kk)
            ->where('jenis_iuran', 'Iuran Bulanan')
            ->where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->where('status', 'lunas')
            ->exists();

        if ($sudahLunas) {
            throw ValidationException::withMessages([
                'bulan' => 'Iuran bulan tersebut sudah lunas.',
            ]);
        }

        $masihMenunggu = PembayaranIuran::query()
            ->where('no_kk', $warga->no_kk)
            ->where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->where('status', 'menunggu_verifikasi')
            ->exists();

        if ($masihMenunggu) {
            throw ValidationException::withMessages([
                'bulan' => 'Pembayaran bulan tersebut masih menunggu verifikasi admin.',
            ]);
        }

        $path = null;

        try {
            $path = $request->file('bukti_pembayaran')
                ->store('bukti-pembayaran', 'public');

            if (!$path) {
                throw new \RuntimeException('File bukti pembayaran gagal disimpan.');
            }

            PembayaranIuran::create([
                'warga_id' => $warga->id,
                'no_kk' => $warga->no_kk,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'nominal' => self::NOMINAL_BULANAN,
                'metode_pembayaran' => 'QRIS GoPay',
                'bukti_pembayaran' => $path,
                'status' => 'menunggu_verifikasi',
            ]);

            return redirect()
            ->route('pembayaran-iuran.show', $warga->id)
            ->with(
                'success',
                'Bukti pembayaran berhasil dikirim. Silakan tunggu verifikasi admin.'
            );

        } catch (Throwable $e) {

            if ($path) {
                Storage::disk('public')->delete($path);
            }

            Log::error('Gagal menyimpan pembayaran QRIS', [
                'warga_id' => $warga->id,
                'pesan' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Bukti pembayaran gagal dikirim. Silakan coba kembali.'
                );
        }
    }
}
