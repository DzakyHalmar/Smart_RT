<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Iuran;
use App\Models\Pengeluaran;

class KeuanganController extends Controller
{
    public function index()
    {
        // Total pemasukan dari iuran yang sudah lunas
        $totalPemasukan = Iuran::where('status', 'lunas')
            ->sum('nominal');

        // Total seluruh pengeluaran RT
        $totalPengeluaran = Pengeluaran::sum('nominal');

        // Saldo kas merupakan pemasukan dikurangi pengeluaran
        $saldoKas = $totalPemasukan - $totalPengeluaran;

        return view('admin.keuangan.index', compact(
            'totalPemasukan',
            'totalPengeluaran',
            'saldoKas'
        ));
    }
}
