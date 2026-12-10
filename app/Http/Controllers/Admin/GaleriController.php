<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Throwable;

class GaleriController extends Controller
{
    public function index()
    {
        $galeri = Galeri::latest()->get();

        return view('admin.galeri.index', compact('galeri'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'foto.required' => 'Silakan pilih foto terlebih dahulu.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $file = $request->file('foto');
        $folder = public_path('galeri');

        try {
            // Pastikan folder tersedia.
            if (!File::isDirectory($folder)) {
                File::makeDirectory($folder, 0755, true);
            }

            // Buat nama file unik.
            $filename = Str::uuid() . '.' .
                strtolower($file->getClientOriginalExtension());

            // Simpan foto ke public/galeri.
            $file->move($folder, $filename);

            $path = 'galeri/' . $filename;

            try {
                Galeri::create([
                    'nama_file' => $file->getClientOriginalName(),
                    'path_file' => $path,
                ]);
            } catch (Throwable $e) {
                report($e);

                // Hapus file jika penyimpanan database gagal.
                if (File::exists(public_path($path))) {
                    File::delete(public_path($path));
                }

                return back()->with(
                    'error',
                    'Foto tersimpan, tetapi data database gagal disimpan.'
                );
            }

        } catch (Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Upload foto gagal. Periksa izin folder public/galeri pada server.'
            );
        }

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    
    public function destroy(Galeri $galeri)
    {
        $path = $galeri->path_file;

        // Validasi lokasi file.
        if (
            !is_string($path) ||
            !Str::startsWith($path, 'galeri/') ||
            str_contains($path, '..')
        ) {
            return back()->with(
                'error',
                'Lokasi foto tidak valid.'
            );
        }

        $filePath = public_path($path);
        $fileDeleted = true;

        try {
            // Coba hapus file fisik terlebih dahulu.
            if (File::exists($filePath)) {
                $fileDeleted = File::delete($filePath);
            }

            // Hapus data galeri dari database.
            // Foto akan hilang dari halaman Galeri dan Profil RT.
            $galeri->delete();

            if (!$fileDeleted || File::exists($filePath)) {
                return redirect()
                    ->route('admin.galeri.index')
                    ->with(
                        'success',
                        'Foto berhasil dihapus dari galeri. Namun, file fisik masih tersimpan di server.'
                    );
            }

            return redirect()
                ->route('admin.galeri.index')
                ->with('success', 'Foto galeri berhasil dihapus.');

        } catch (Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Terjadi kesalahan saat menghapus data galeri.'
            );
        }
    }
}