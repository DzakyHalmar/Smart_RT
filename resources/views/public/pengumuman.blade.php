
@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')
<section class="container" style="padding: 48px 0 64px;">

    <span class="section-kicker">INFORMASI LINGKUNGAN</span>

    <h1>Pengumuman Warga</h1>

    <p>
        Informasi terbaru mengenai kegiatan dan agenda
        lingkungan RT 005 / RW 003.
    </p>

    @forelse ($pengumuman as $item)

        <div class="panel" style="margin-top: 16px;">

            <div class="announcement">

                <div class="announcement-icon">
                    <i class="bi bi-megaphone"></i>
                </div>

                <div class="announcement-copy">

                    <strong>{{ $item->judul }}</strong>

                    <span>
                        {{ $item->tanggal->translatedFormat('d F Y') }}
                    </span>

                    <p>{{ $item->isi }}</p>

                    {{-- Lampiran PDF --}}
                    @if ($item->file_pdf)

                        <div style="
                            margin-top: 18px;
                            padding: 15px;
                            background: #f4f7f6;
                            border-radius: 8px;
                        ">

                            <div style="
                                margin-bottom: 12px;
                                font-weight: bold;
                                color: #176b55;
                            ">
                                <i class="bi bi-file-earmark-pdf text-danger"></i>
                                Lampiran Dokumen PDF
                            </div>

                            <div style="
                                display: flex;
                                flex-wrap: wrap;
                                gap: 10px;
                            ">

                                {{-- Tombol Lihat PDF --}}
                                <a
                                    href="{{ asset('storage/' . $item->file_pdf) }}"
                                    target="_blank"
                                    rel="noopener"
                                    style="
                                        display: inline-block;
                                        padding: 9px 15px;
                                        background: #176b55;
                                        color: white;
                                        border-radius: 6px;
                                        text-decoration: none;
                                        font-size: 14px;
                                    "
                                >
                                    <i class="bi bi-eye"></i>
                                    Lihat PDF
                                </a>

                                {{-- Tombol Unduh PDF --}}
                                <a
                                    href="{{ asset('storage/' . $item->file_pdf) }}"
                                    download
                                    style="
                                        display: inline-block;
                                        padding: 9px 15px;
                                        background: #e5eae8;
                                        color: #263238;
                                        border-radius: 6px;
                                        text-decoration: none;
                                        font-size: 14px;
                                    "
                                >
                                    <i class="bi bi-download"></i>
                                    Unduh PDF
                                </a>

                            </div>
                        </div>

                    @endif

                </div>
            </div>
        </div>

    @empty

        <div class="panel" style="margin-top: 28px; padding: 24px;">
            <p>Belum ada pengumuman yang diterbitkan.</p>
        </div>

    @endforelse

</section>
@endsection
