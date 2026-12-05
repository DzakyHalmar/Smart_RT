
@extends('layouts.app')

@section('title', 'Pembayaran Iuran Warga')

@push('styles')
<style>
    .payment-page {
        background: #f7faf8;
        padding: 55px 0 80px;
        min-height: 650px;
    }

    .payment-container {
        width: min(1120px, calc(100% - 40px));
        margin: auto;
    }

    .payment-heading {
        text-align: center;
        margin-bottom: 38px;
    }

    .payment-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 17px;
        border-radius: 30px;
        background: #e8f5ee;
        color: #168568;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .5px;
        margin-bottom: 17px;
    }

    .payment-heading h1 {
        color: #183d32;
        font-size: clamp(27px, 4vw, 38px);
        font-weight: 800;
        margin: 0 0 12px;
    }

    .payment-heading p {
        color: #77847f;
        font-size: 15px;
        line-height: 1.7;
        max-width: 620px;
        margin: auto;
    }

    .payment-info {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        background: #ffffff;
        border: 1px solid #e5eee8;
        border-radius: 18px;
        padding: 25px 30px;
        margin-bottom: 42px;
        box-shadow: 0 5px 20px rgba(24, 61, 50, .04);
    }

    .payment-info-left {
        display: flex;
        align-items: center;
        gap: 17px;
    }

    .payment-info-icon {
        width: 55px;
        height: 55px;
        flex-shrink: 0;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e8f5ee;
        color: #168568;
        font-size: 25px;
    }

    .payment-info h3 {
        font-size: 16px;
        font-weight: 800;
        color: #183d32;
        margin: 0 0 6px;
    }

    .payment-info p {
        margin: 0;
        color: #7b8983;
        font-size: 13px;
    }

    .payment-amount {
        color: #168568;
        font-size: 23px;
        font-weight: 800;
        white-space: nowrap;
    }

    .resident-heading {
        margin-bottom: 20px;
    }

    .resident-heading h2 {
        font-size: 21px;
        font-weight: 800;
        color: #183d32;
        margin-bottom: 7px;
    }

    .resident-heading p {
        color: #89958f;
        font-size: 13px;
        margin: 0;
    }

    .resident-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .resident-card {
        background: #ffffff;
        border: 1px solid #e8eee9;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 5px 18px rgba(24, 61, 50, .04);
        transition: .25s ease;
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .resident-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(24, 61, 50, .09);
        border-color: #c5e4d3;
    }

    .resident-top {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 20px;
    }

    .resident-icon {
        width: 53px;
        height: 53px;
        flex-shrink: 0;
        border-radius: 15px;
        background: #eaf6ef;
        color: #168568;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .resident-name {
        color: #183d32;
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 6px;
        overflow-wrap: anywhere;
    }

    .resident-role {
        display: inline-block;
        color: #168568;
        background: #edf8f1;
        border-radius: 20px;
        padding: 4px 10px;
        font-size: 10px;
        font-weight: 700;
    }

    .resident-address {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        color: #84918b;
        font-size: 12px;
        line-height: 1.6;
        min-height: 40px;
        margin-bottom: 22px;
    }

    .resident-address i {
        color: #168568;
        font-size: 15px;
        margin-top: 1px;
    }

    .resident-button {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 9px;
        width: 100%;
        margin-top: auto;
        padding: 12px 15px;
        border-radius: 10px;
        background: #168568;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s ease;
    }

    .resident-button:hover {
        background: #116b52;
        color: #ffffff;
        transform: translateY(-1px);
    }

    .empty-resident {
        text-align: center;
        background: #ffffff;
        border: 1px solid #e8eee9;
        border-radius: 18px;
        padding: 55px 20px;
    }

    .empty-resident i {
        font-size: 45px;
        color: #a5b5ac;
    }

    .empty-resident h3 {
        color: #183d32;
        font-size: 18px;
        font-weight: 800;
        margin: 15px 0 8px;
    }

    .empty-resident p {
        color: #89958f;
        font-size: 13px;
        margin: 0;
    }

    .payment-note {
        text-align: center;
        color: #98a59e;
        font-size: 12px;
        margin-top: 35px;
    }

    .payment-alert {
        padding: 14px 18px;
        border-radius: 12px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .payment-alert.success {
        background: #e8f7ee;
        color: #16734f;
        border: 1px solid #ccebd8;
    }

    .payment-alert.error {
        background: #fff0f0;
        color: #b42318;
        border: 1px solid #f5cccc;
    }

    @media (max-width: 900px) {
        .resident-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .payment-page {
            padding: 38px 0 55px;
        }

        .payment-container {
            width: min(100% - 28px, 500px);
        }

        .payment-info {
            align-items: flex-start;
            flex-direction: column;
            padding: 21px;
        }

        .payment-amount {
            padding-left: 72px;
        }

        .resident-grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .resident-card {
            padding: 20px;
        }

        .resident-heading h2 {
            font-size: 19px;
        }
    }
</style>
@endpush

@section('content')

<section class="payment-page">
    <div class="payment-container">

        {{-- Header --}}
        <div class="payment-heading">
            <span class="payment-label">
                <i class="bi bi-wallet2"></i>
                LAYANAN PEMBAYARAN WARGA
            </span>

            <h1>Pembayaran Iuran RT</h1>

            <p>
                Bayar iuran bulanan lingkungan dengan mudah dan praktis
                melalui QRIS. Silakan pilih nama Kepala Keluarga
                yang terdaftar.
            </p>
        </div>

        {{-- Notifikasi --}}
        @if(session('success'))
            <div class="payment-alert success">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="payment-alert error">
                <strong>Pembayaran belum dapat diproses.</strong>
                <ul style="margin: 7px 0 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Informasi nominal --}}
        <div class="payment-info">
            <div class="payment-info-left">
                <div class="payment-info-icon">
                    <i class="bi bi-info-circle-fill"></i>
                </div>

                <div>
                    <h3>Informasi Iuran Bulanan</h3>
                    <p>
                        Iuran wajib untuk setiap Kepala Keluarga
                        setiap bulannya.
                    </p>
                </div>
            </div>

            <div class="payment-amount">
                Rp25.000 <span style="font-size: 12px; font-weight: 600;">/ bulan</span>
            </div>
        </div>

        {{-- Daftar Kepala Keluarga --}}
        <div class="resident-heading">
            <h2>
                <i class="bi bi-people-fill" style="color: #168568;"></i>
                Pilih Kepala Keluarga
            </h2>

            <p>
                Pilih nama sesuai dengan data keluarga yang terdaftar di RT.
            </p>
        </div>

        @if($warga->isEmpty())

            <div class="empty-resident">
                <i class="bi bi-person-x"></i>
                <h3>Belum Ada Data Kepala Keluarga</h3>
                <p>
                    Silakan hubungi pengurus RT untuk informasi lebih lanjut.
                </p>
            </div>

        @else

            <div class="resident-grid">

                @foreach($warga as $item)

                    <div class="resident-card">

                        <div class="resident-top">
                            <div class="resident-icon">
                                <i class="bi bi-person-fill"></i>
                            </div>

                            <div>
                                <h3 class="resident-name">
                                    {{ $item->nama }}
                                </h3>

                                <span class="resident-role">
                                    <i class="bi bi-house-fill"></i>
                                    Kepala Keluarga
                                </span>
                            </div>
                        </div>

                        <div class="resident-address">
                            <i class="bi bi-geo-alt-fill"></i>
                            <span>
                                {{ $item->alamat ?: 'Alamat belum tersedia' }}
                            </span>
                        </div>

                        <a href="{{ route('pembayaran-iuran.show', $item->id) }}"
                           class="resident-button">
                            Pilih & Bayar
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                @endforeach

            </div>

        @endif

        <div class="payment-note">
            <i class="bi bi-shield-check"></i>
            Pastikan nama yang dipilih sesuai dengan data Kepala Keluarga.
        </div>

    </div>
</section>

@endsection
