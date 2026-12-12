
@extends('layouts.app')

@section('title', 'Pengurus RT')

@section('content')
<section class="container" style="padding: 48px 0 64px;">

    <span class="section-kicker">KENALI LINGKUNGAN</span>

    <h1>Struktur Pengurus RT</h1>

    <p>
        Pengurus RT berperan dalam melayani warga dan menjaga
        lingkungan agar tetap aman, tertib, dan nyaman.
    </p>

    <div class="dashboard-grid" style="margin-top: 28px;">

        @forelse ($pengurus as $orang)

            @php
                $jabatan = strtolower($orang->jabatan);

                if (str_contains($jabatan, 'ketua')) {
                    $icon = 'bi-person-fill-check';
                } elseif (str_contains($jabatan, 'wakil')) {
                    $icon = 'bi-person-badge-fill';
                } elseif (str_contains($jabatan, 'sekretaris')) {
                    $icon = 'bi-journal-text';
                } elseif (str_contains($jabatan, 'bendahara')) {
                    $icon = 'bi-wallet-fill';
                } elseif (str_contains($jabatan, 'keamanan')) {
                    $icon = 'bi-shield-fill-check';
                } elseif (str_contains($jabatan, 'kebersihan')) {
                    $icon = 'bi-recycle';
                } elseif (str_contains($jabatan, 'humas')) {
                    $icon = 'bi-people-fill';
                } else {
                    $icon = 'bi-person-fill';
                }
            @endphp

            <article class="panel">

                <div style="
                    width: 72px;
                    height: 72px;
                    border-radius: 50%;
                    background: #DDF3E9;
                    color: #168568;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    margin-bottom: 18px;
                    font-size: 30px;
                ">
                    <i class="bi {{ $icon }}"></i>
                </div>

                <p class="official-role">{{ $orang->jabatan }}</p>

                <h3>{{ $orang->nama }}</h3>

                @if ($orang->no_telepon)
                    <p>
                        <i class="bi bi-telephone"></i>
                        {{ $orang->no_telepon }}
                    </p>
                @endif

                @if ($orang->alamat)
                    <p>
                        <i class="bi bi-geo-alt"></i>
                        {{ $orang->alamat }}
                    </p>
                @endif

            </article>

        @empty

            <div class="panel">
                <h3>Data pengurus belum tersedia</h3>
                <p>
                    Informasi pengurus akan ditampilkan setelah
                    admin menambahkan data pengurus.
                </p>
            </div>

        @endforelse

    </div>
</section>
@endsection
