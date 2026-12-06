<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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

        // Lokasi folder penyimpanan
        $folder = public_path('galeri');

        // Buat folder jika belum tersedia
        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        // Buat nama file unik
        $filename = \Illuminate\Support\Str::uuid()
            . '.' . strtolower($file->getClientOriginalExtension());

        // Path relatif yang disimpan ke database
        $path = 'galeri/' . $filename;

        // Simpan foto ke public/galeri
        $file->move($folder, $filename);

        try {

            // Simpan informasi foto ke database
            Galeri::create([
                'nama_file' => $file->getClientOriginalName(),
                'path_file' => $path,
            ]);

        } catch (\Throwable $e) {

            // Hapus file jika penyimpanan database gagal
            if (file_exists(public_path($path))) {
                unlink(public_path($path));
            }

            throw $e;
        }

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function destroy(Galeri $galeri)
    {
        // Ambil lokasi file
        $filePath = public_path($galeri->path_file);

        // Hapus file foto jika tersedia
        if (is_file($filePath)) {
            unlink($filePath);
        }

        // Hapus data dari database
        $galeri->delete();

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }

}
