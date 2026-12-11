
@extends('layouts.app')

@section('title', 'Pembayaran QRIS')

@push('styles')
<style>
    .qris-page {
        background: #f7faf8;
        padding: 45px 0 75px;
        min-height: 650px;
    }

    .qris-container {
        width: min(900px, calc(100% - 32px));
        margin: auto;
    }

    .qris-heading {
        text-align: center;
        margin-bottom: 30px;
    }

    .qris-label {
        display: inline-block;
        background: #e8f5ee;
        color: #168568;
        padding: 8px 16px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 800;
        margin-bottom: 14px;
    }

    .qris-heading h1 {
        color: #183d32;
        font-size: 30px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .qris-heading p {
        color: #7b8983;
        font-size: 13px;
    }

    .qris-card {
        background: white;
        border: 1px solid #e7eee9;
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 5px 20px rgba(24,61,50,.04);
    }

    .qris-section-title {
        color: #183d32;
        font-size: 17px;
        font-weight: 800;
        margin-bottom: 20px;
    }

    .resident-summary {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .resident-avatar {
        width: 52px;
        height: 52px;
        border-radius: 15px;
        background: #e8f5ee;
        color: #168568;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }

    .resident-summary h3 {
        font-size: 16px;
        font-weight: 800;
        color: #183d32;
        margin-bottom: 5px;
    }

    .resident-summary p {
        color: #87938d;
        font-size: 12px;
        margin: 0;
    }

    .qris-form-group {
        margin-bottom: 18px;
    }

    .qris-form-group label {
        display: block;
        color: #344b40;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .qris-form-group select,
    .qris-form-group input {
        width: 100%;
        border: 1px solid #dce7df;
        border-radius: 10px;
        padding: 12px 14px;
        background: #fff;
        color: #344b40;
        font-size: 13px;
        outline: none;
    }

    .qris-form-group select:focus,
    .qris-form-group input:focus {
        border-color: #168568;
        box-shadow: 0 0 0 3px rgba(22,133,104,.10);
    }

    .amount-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #edf8f1;
        border: 1px solid #d7eddf;
        border-radius: 13px;
        padding: 17px 20px;
        margin: 20px 0;
    }

    .amount-box span {
        color: #557467;
        font-size: 13px;
        font-weight: 600;
    }

    .amount-box strong {
        color: #168568;
        font-size: 22px;
        font-weight: 800;
    }

    .qris-payment {
        text-align: center;
    }

    .qris-image {
        width: 100%;
        max-width: 300px;
        height: auto;
        display: block;
        margin: 15px auto;
        border: 1px solid #e5eae6;
        border-radius: 12px;
        padding: 10px;
        background: white;
    }

    .qris-caption {
        color: #7b8983;
        font-size: 12px;
        line-height: 1.7;
    }

    .instruction-list {
        padding-left: 20px;
        margin-bottom: 0;
        color: #687b71;
        font-size: 13px;
        line-height: 2;
    }

    .upload-info {
        background: #f1f7f3;
        border-radius: 12px;
        padding: 14px;
        color: #62786b;
        font-size: 12px;
        line-height: 1.7;
        margin-bottom: 18px;
    }

    .qris-submit {
        width: 100%;
        border: none;
        border-radius: 11px;
        padding: 14px;
        background: #168568;
        color: white;
        font-size: 14px;
        font-weight: 800;
        transition: .2s;
    }

    .qris-submit:hover {
        background: #116b52;
    }

    .qris-back {
        display: inline-block;
        text-decoration: none;
        color: #168568;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .qris-back:hover {
        color: #116b52;
    }

    .btn-download-qris {
        background-color: #168568;
        color: #fff;
        border: 1px solid #168568;
        transition: .2s ease;
    }

    .btn-download-qris:hover {
        background-color: #126b55;
        border-color: #126b55;
        color: #fff;
    }

    @media(max-width: 600px) {
        .qris-heading h1 {
            font-size: 25px;
        }

        .qris-card {
            padding: 19px;
        }

        .amount-box strong {
            font-size: 18px;
        }
    }
</style>
@endpush

@section('content')

<section class="qris-page">
    <div class="qris-container">

        <a href="{{ route('pembayaran-iuran.index') }}" class="qris-back">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Warga
        </a>

        <div class="qris-heading">
            <span class="qris-label">
                <i class="bi bi-qr-code"></i> PEMBAYARAN DIGITAL
            </span>

            <h1>Pembayaran Iuran QRIS</h1>

            <p>
                Lengkapi pembayaran iuran bulanan melalui QRIS GoPay
                dan unggah bukti pembayaran.
            </p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- Identitas warga --}}
        <div class="qris-card">
            <h2 class="qris-section-title">
                <i class="bi bi-person-circle" style="color:#168568;"></i>
                Informasi Kepala Keluarga
            </h2>

            <div class="resident-summary">
                <div class="resident-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div>
                    <h3>{{ $warga->nama }}</h3>
                    <p>
                        <i class="bi bi-geo-alt"></i>
                        {{ $warga->alamat ?: 'Alamat belum tersedia' }}
                    </p>
                    <p style="margin-top:5px;">
                        Kepala Keluarga
                    </p>
                </div>
            </div>
        </div>

        {{-- Form pembayaran --}}
        <form action="{{ route('pembayaran-iuran.store', $warga->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="qris-card">

                <h2 class="qris-section-title">
                    <i class="bi bi-calendar-check" style="color:#168568;"></i>
                    Pilih Periode Pembayaran
                </h2>

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="qris-form-group">
                            <label for="bulan">Bulan Pembayaran</label>

                            <select name="bulan" id="bulan" required>
                                <option value="">-- Pilih Bulan --</option>

                                @forelse($bulanBelumBayar as $angka)
                                    <option value="{{ $angka }}"
                                        {{ old('bulan') == $angka ? 'selected' : '' }}>
                                        {{ $bulanList[$angka] }}
                                    </option>
                                @empty
                                    <option value="" disabled>
                                        Tidak ada tunggakan iuran
                                    </option>
                                @endforelse
                            </select>

                            @if($bulanBelumBayar->isEmpty())
                                <small class="text-success">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Semua iuran tahun {{ $tahun }} sudah lunas.
                                </small>
                            @endif

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="qris-form-group">
                            <label for="tahun">Tahun Pembayaran</label>

                            <select name="tahun" id="tahun" required>
                                <option value="{{ $tahun }}"
                                    {{ old('tahun', $tahun) == $tahun ? 'selected' : '' }}>
                                    {{ $tahun }}
                                </option>
                            </select>

                            @error('tahun')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                </div>

                <div class="amount-box">
                    <span>Total Iuran Bulanan</span>
                    <strong>Rp25.000</strong>
                </div>


                {{-- Status Pembayaran QRIS --}}
                <div class="mt-4">
                    <h2 class="qris-section-title">
                        <i class="bi bi-clipboard-check" style="color:#168568;"></i>
                        Status Pembayaran
                    </h2>

                    @forelse($statusPembayaran as $item)

                        <div style="
                            border:1px solid #e7eee9;
                            border-radius:12px;
                            padding:16px;
                            margin-bottom:12px;
                            background:#fff;
                        ">

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                                <div>
                                    <strong style="color:#183d32;">
                                        {{ $bulanList[$item->bulan] ?? 'Bulan tidak diketahui' }}
                                        {{ $item->tahun }}
                                    </strong>

                                    <div style="font-size:12px;color:#87938d;margin-top:5px;">
                                        {{ $item->metode_pembayaran }}
                                    </div>
                                </div>

                                <div>
                                    @if($item->status === 'menunggu_verifikasi')
                                        <span class="badge bg-warning text-dark">
                                            Menunggu Verifikasi
                                        </span>

                                    @elseif($item->status === 'diterima')
                                        <span class="badge bg-success">
                                            Sudah Diverifikasi
                                        </span>

                                    @elseif($item->status === 'ditolak')
                                        <span class="badge bg-danger">
                                            Ditolak
                                        </span>
                                    @endif
                                </div>

                            </div>

                            <div style="
                                font-size:13px;
                                color:#687b71;
                                margin-top:12px;
                            ">
                                Nominal:
                                <strong>
                                    Rp{{ number_format($item->nominal, 0, ',', '.') }}
                                </strong>
                            </div>

                            @if($item->status === 'menunggu_verifikasi')
                                <div class="alert alert-warning mt-3 mb-0" style="font-size:12px;">
                                    Bukti pembayaran berhasil dikirim.
                                    Silakan tunggu pemeriksaan admin RT.
                                </div>

                            @elseif($item->status === 'diterima')
                                <div class="alert alert-success mt-3 mb-0" style="font-size:12px;">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Pembayaran telah diverifikasi dan diterima oleh admin RT.

                                    @if($item->tanggal_verifikasi)
                                        <br>
                                        Tanggal verifikasi:
                                        {{ $item->tanggal_verifikasi->format('d-m-Y H:i') }}
                                    @endif
                                </div>

                            @elseif($item->status === 'ditolak')
                                <div class="alert alert-danger mt-3 mb-0" style="font-size:12px;">
                                    <i class="bi bi-x-circle-fill"></i>
                                    Bukti pembayaran ditolak oleh admin RT.

                                    @if($item->catatan_admin)
                                        <br><strong>Catatan Admin:</strong>
                                        {{ $item->catatan_admin }}
                                    @endif

                                    <br>
                                    Silakan periksa kembali bukti pembayaran dan kirim ulang.
                                </div>
                            @endif

                        </div>

                    @empty
                        <div class="alert alert-info" style="font-size:13px;">
                            <i class="bi bi-info-circle"></i>
                            Belum ada pembayaran yang dikirim untuk tahun {{ $tahun }}.
                        </div>
                    @endforelse
                </div>


            </div>

            {{-- QRIS --}}
            <div class="qris-card qris-payment">

                <h2 class="qris-section-title">
                    <i class="bi bi-qr-code-scan" style="color:#168568;"></i>
                    Scan QRIS GoPay
                </h2>

                <p class="qris-caption">
                    Scan kode QR di bawah menggunakan aplikasi pembayaran
                    yang mendukung QRIS.
                </p>

                <img
                    src="{{ asset('images/qris-gopay.jpeg') }}"
                    alt="QRIS GoPay RT"
                    class="qris-image"
                >

                <div class="btn btn-download-qris px-4 py-2 rounded-3">
                    <a href="{{ asset('images/qris-gopay.jpeg') }}"
                        download="QRIS-Gopay-SmartRT.jpeg"
                        class="btn btn-success px-4 py-2 rounded-3">
                        <i class="bi bi-download me-2"></i>
                        Download QRIS
                    </a>
                </div>

                <p class="qris-caption">
                    Pastikan nominal pembayaran sesuai dengan jumlah iuran.
                </p>

            </div>

            {{-- Petunjuk pembayaran --}}
            <div class="qris-card">

                <h2 class="qris-section-title">
                    <i class="bi bi-list-check" style="color:#168568;"></i>
                    Petunjuk Pembayaran
                </h2>

                <ol class="instruction-list">
                    <li>Pilih bulan dan tahun pembayaran.</li>
                    <li>Buka aplikasi GoPay atau aplikasi pembayaran QRIS lainnya.</li>
                    <li>Scan kode QRIS yang tersedia.</li>
                    <li>Masukkan nominal pembayaran sebesar Rp25.000.</li>
                    <li>Selesaikan pembayaran dan simpan bukti transaksi.</li>
                    <li>Unggah bukti transaksi pada formulir di bawah.</li>
                </ol>

            </div>

            {{-- Upload bukti --}}
            <div class="qris-card">

                <h2 class="qris-section-title">
                    <i class="bi bi-cloud-arrow-up" style="color:#168568;"></i>
                    Unggah Bukti Pembayaran
                </h2>

                <div class="upload-info">
                    <i class="bi bi-info-circle-fill"></i>
                    Unggah screenshot atau foto bukti pembayaran yang
                    menunjukkan transaksi berhasil. Format JPG, JPEG,
                    atau PNG dengan ukuran maksimal 5 MB.
                </div>

                <div class="qris-form-group">
                    <label for="bukti_pembayaran">
                        Foto Bukti Pembayaran <span class="text-danger">*</span>
                    </label>

                    <input
                        type="file"
                        name="bukti_pembayaran"
                        id="bukti_pembayaran"
                        accept=".jpg,.jpeg,.png"
                        required
                    >

                    @error('bukti_pembayaran')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="qris-submit">
                    <i class="bi bi-send-fill"></i>
                    Kirim Bukti Pembayaran
                </button>

                <p class="qris-caption" style="margin-top:14px;">
                    Pembayaran akan berstatus menunggu verifikasi
                    sampai diperiksa oleh admin RT.
                </p>

            </div>

        </form>

    </div>
</section>

@endsection
