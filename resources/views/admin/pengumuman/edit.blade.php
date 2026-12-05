
@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">

    <h2 class="mb-4">Edit Pengumuman</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.pengumuman.update', $pengumuman->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Judul Pengumuman</label>
                    <input
                        type="text"
                        name="judul"
                        class="form-control"
                        value="{{ old('judul', $pengumuman->judul) }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Isi Pengumuman</label>
                    <textarea
                        name="isi"
                        class="form-control"
                        rows="5"
                        required
                    >{{ old('isi', $pengumuman->isi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Pengumuman</label>
                    <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        value="{{ old('tanggal', $pengumuman->tanggal->format('Y-m-d')) }}"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label">Status Publikasi</label>

                    <select name="status" class="form-select" required>
                        <option value="draft"
                            {{ old('status', $pengumuman->status) === 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>

                        <option value="published"
                            {{ old('status', $pengumuman->status) === 'published' ? 'selected' : '' }}>
                            Dipublikasikan
                        </option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">Lampiran PDF (Opsional)</label>

                    @if ($pengumuman->file_pdf)
                        <div class="alert alert-light border mb-3">
                            <div class="mb-2">
                                <i class="bi bi-file-earmark-pdf text-danger"></i>
                                <strong>PDF saat ini:</strong>
                            </div>

                            <a href="{{ asset('storage/' . $pengumuman->file_pdf) }}"
                               target="_blank"
                               rel="noopener"
                               class="text-success text-decoration-none">
                                <i class="bi bi-eye"></i>
                                Lihat Lampiran PDF
                            </a>
                        </div>
                    @else
                        <p class="text-muted small">
                            Belum ada lampiran PDF pada pengumuman ini.
                        </p>
                    @endif

                    <input
                        type="file"
                        name="file_pdf"
                        id="file_pdf"
                        class="form-control"
                        accept=".pdf,application/pdf"
                    >

                    <small class="text-muted">
                        Format file PDF, maksimal 5 MB.
                        Kosongkan jika tidak ingin mengganti lampiran.
                    </small>

                    @error('file_pdf')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.pengumuman.index') }}"
                   class="btn btn-secondary">
                    Batal
                </a>

            </form>

        </div>
    </div>
</div>
@endsection
