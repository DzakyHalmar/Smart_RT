
@extends('layouts.admin')

@section('content')

<div class="container" style="padding-top:30px;padding-bottom:40px;">

    <div style="margin-bottom:28px;">
        <span style="
            color:#168568;
            font-size:13px;
            font-weight:700;
            letter-spacing:1px;
        ">
            KEUANGAN RT
        </span>

        <h1 style="margin-top:8px;font-weight:700;">
            Rekap Keuangan RT
        </h1>

        <p style="color:#64748b;">
            Ringkasan pemasukan, pengeluaran, dan saldo kas
            berdasarkan transaksi keuangan RT.
        </p>
    </div>

    {{-- RINGKASAN KEUANGAN --}}
    <div style="
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
        gap:20px;
        margin-top:24px;
    ">

        {{-- TOTAL PEMASUKAN --}}
        <div style="
            background:#ecfdf5;
            padding:25px;
            border-radius:14px;
            border:1px solid #d1fae5;
        ">
            <div style="display:flex;align-items:center;gap:12px;">
                <div style="
                    background:#d1fae5;
                    color:#168568;
                    width:45px;
                    height:45px;
                    border-radius:10px;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    font-size:21px;
                ">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>

                <span style="color:#475569;">
                    Total Pemasukan
                </span>
            </div>

            <h2 style="
                margin-top:20px;
                color:#166534;
                font-weight:700;
            ">
                Rp {{ number_format((float)$totalPemasukan, 0, ',', '.') }}
            </h2>

            <small style="color:#64748b;">
                Dari iuran warga yang sudah lunas
            </small>
        </div>


        {{-- TOTAL PENGELUARAN --}}
        <div style="
            background:#fff7ed;
            padding:25px;
            border-radius:14px;
            border:1px solid #fed7aa;
        ">
            <div style="display:flex;align-items:center;gap:12px;">
                <div style="
                    background:#ffedd5;
                    color:#c2410c;
                    width:45px;
                    height:45px;
                    border-radius:10px;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    font-size:21px;
                ">
                    <i class="bi bi-graph-down-arrow"></i>
                </div>

                <span style="color:#475569;">
                    Total Pengeluaran
                </span>
            </div>

            <h2 style="
                margin-top:20px;
                color:#c2410c;
                font-weight:700;
            ">
                Rp {{ number_format((float)$totalPengeluaran, 0, ',', '.') }}
            </h2>

            <small style="color:#64748b;">
                Total dana yang telah dikeluarkan
            </small>
        </div>


        {{-- SALDO KAS --}}
        <div style="
            background:#eff6ff;
            padding:25px;
            border-radius:14px;
            border:1px solid #bfdbfe;
        ">
            <div style="display:flex;align-items:center;gap:12px;">
                <div style="
                    background:#dbeafe;
                    color:#2563eb;
                    width:45px;
                    height:45px;
                    border-radius:10px;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    font-size:21px;
                ">
                    <i class="bi bi-wallet2"></i>
                </div>

                <span style="color:#475569;">
                    Saldo Kas
                </span>
            </div>

            <h2 style="
                margin-top:20px;
                color:#1d4ed8;
                font-weight:700;
            ">
                Rp {{ number_format((float)$saldoKas, 0, ',', '.') }}
            </h2>

            <small style="color:#64748b;">
                Pemasukan dikurangi pengeluaran
            </small>
        </div>

    </div>


    {{-- KETERANGAN --}}
    <div style="
        background:#ffffff;
        padding:24px;
        border-radius:12px;
        margin-top:25px;
        border:1px solid #e5e7eb;
    ">
        <h4 style="font-weight:700;margin-bottom:12px;">
            <i class="bi bi-info-circle" style="color:#168568;"></i>
            Informasi Rekap Keuangan
        </h4>

        <p style="color:#64748b;margin-bottom:8px;">
            Rekap keuangan ini menampilkan kondisi keuangan RT
            berdasarkan transaksi yang tercatat di database.
        </p>

        <ul style="color:#64748b;margin-bottom:0;">
            <li>Pemasukan dihitung dari iuran warga yang sudah lunas.</li>
            <li>Pengeluaran dihitung dari seluruh transaksi pengeluaran RT.</li>
            <li>Saldo kas merupakan selisih antara pemasukan dan pengeluaran.</li>
        </ul>
    </div>


    {{-- TOMBOL KEMBALI --}}
    <div style="margin-top:25px;">
        <a href="{{ route('admin.dashboard') }}"
           style="
                display:inline-block;
                background:#166534;
                color:white;
                padding:12px 20px;
                border-radius:8px;
                text-decoration:none;
                font-weight:600;
           ">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Dashboard
        </a>
    </div>

</div>

@endsection
