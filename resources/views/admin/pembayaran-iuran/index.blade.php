
@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran QRIS')

@section('content')
<div class="container-fluid py-4">

    {{-- Judul halaman --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Verifikasi Pembayaran QRIS</h2>
            <p class="text-muted mb-0">
                Periksa bukti pembayaran iuran warga RT 001/RW 012.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-outline-success">
            Kembali ke Dashboard
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-2">Menunggu Verifikasi</p>
                    <h3 class="fw-bold text-warning mb-0">
                        {{ $jumlahMenunggu }}
                    </h3>
                    <small class="text-muted">Pembayaran perlu diperiksa</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel pembayaran --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h5 class="fw-bold mb-0">Daftar Pembayaran Warga</h5>
                <span class="text-muted small">
                    Total data: {{ $pembayaran->total() }}
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Warga</th>
                            <th>Nomor KK</th>
                            <th>Periode</th>
                            <th>Nominal</th>
                            <th>Bukti Pembayaran</th>
                            <th>Status</th>
                            <th style="min-width: 230px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pembayaran as $index => $item)
                            <tr>
                                <td>
                                    {{ $pembayaran->firstItem() + $index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $item->warga?->nama ?? 'Data warga tidak ditemukan' }}
                                </td>

                                <td>
                                    {{ $item->no_kk }}
                                </td>

                                <td>
                                    @php
                                        $namaBulan = [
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
                                    @endphp

                                    {{ $namaBulan[$item->bulan] ?? '-' }}
                                    {{ $item->tahun }}
                                </td>

                                <td class="fw-semibold">
                                    Rp{{ number_format((float) $item->nominal, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if($item->bukti_pembayaran)
                                        <a href="{{ asset('storage/' . $item->bukti_pembayaran) }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="btn btn-sm btn-outline-primary">
                                            Lihat Bukti
                                        </a>
                                    @else
                                        <span class="text-muted">Tidak tersedia</span>
                                    @endif
                                </td>

                                <td>
                                    @if($item->status === 'menunggu_verifikasi')
                                        <span class="badge bg-warning text-dark">
                                            Menunggu Verifikasi
                                        </span>
                                    @elseif($item->status === 'diterima')
                                        <span class="badge bg-success">
                                            Diterima
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Ditolak
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($item->status === 'menunggu_verifikasi')

                                        <div class="d-flex flex-column gap-2">

                                            {{-- Tombol Terima --}}
                                            <form method="POST"
                                                  action="{{ route('admin.pembayaran-iuran.terima', $item->id) }}"
                                                  onsubmit="return confirm('Terima pembayaran ini dan catat iuran sebagai lunas?')">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-sm btn-success w-100">
                                                    Terima Pembayaran
                                                </button>
                                            </form>

                                            {{-- Form Tolak --}}
                                            <form method="POST"
                                                  action="{{ route('admin.pembayaran-iuran.tolak', $item->id) }}"
                                                  onsubmit="return confirm('Yakin ingin menolak pembayaran ini?')">

                                                @csrf
                                                @method('PATCH')

                                                <textarea name="catatan_admin"
                                                          class="form-control form-control-sm mb-2"
                                                          rows="2"
                                                          maxlength="1000"
                                                          placeholder="Alasan penolakan..."
                                                          required></textarea>

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger w-100">
                                                    Tolak Pembayaran
                                                </button>
                                            </form>

                                        </div>

                                    @else

                                        <div class="small text-muted">
                                            @if($item->tanggal_verifikasi)
                                                Diverifikasi:
                                                {{ $item->tanggal_verifikasi->format('d-m-Y H:i') }}
                                            @endif

                                            @if($item->catatan_admin)
                                                <div class="mt-1">
                                                    Catatan: {{ $item->catatan_admin }}
                                                </div>
                                            @endif
                                        </div>

                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    Belum ada data pembayaran QRIS.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $pembayaran->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
