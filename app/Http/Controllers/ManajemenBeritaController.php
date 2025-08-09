<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\GaleriBerita;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ManajemenBeritaController extends Controller
{
    /**
     * Display a listing of the berita.
     */
    public function index()
    {
        $berita = Berita::with('program')->orderBy('tanggal_publikasi', 'desc')->paginate(12);
        return view('content.berita', compact('berita'));
    }

    /**
     * Show the form for creating a new berita.
     */
    public function create()
    {
        $programs = Program::all();
        return view('content.berita.create', compact('programs'));
    }

    /**
     * Store a newly created berita in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi_berita' => 'required|string',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'kategori' => 'required|in:Kegiatan,Dokumentasi,Pengumuman',
            'tanggal_publikasi' => 'required|date',
            'link' => 'nullable|url|max:255',
            'id_program' => 'required|exists:program,id_program',
            'galeri' => 'nullable|array',
            'galeri.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $uniqueCode = Str::uuid()->toString();
        $program = Program::findOrFail($request->id_program);
        $programFolder = strtolower($program->nama_program);

        $berita = Berita::create([
            'judul' => $request->judul,
            'isi_berita' => $request->isi_berita,
            'kategori' => $request->kategori,
            'tanggal_publikasi' => $request->tanggal_publikasi,
            'link' => $request->link,
            'id_program' => $request->id_program,
        ]);

        if ($request->hasFile('gambar')) {
            $image = $request->file('gambar');
            $imageName = 'main_' . $berita->id_berita . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs("berita/{$programFolder}/{$uniqueCode}_{$berita->id_berita}", $imageName, 'public');
            $berita->update(['gambar' => $path]);
        }

        if ($request->hasFile('galeri')) {
            foreach ($request->file('galeri') as $index => $galleryImage) {
                $galleryImageName = "gallery_{$berita->id_berita}_{$index}." . $galleryImage->getClientOriginalExtension();
                $galleryPath = $galleryImage->storeAs("berita/{$programFolder}/{$uniqueCode}_{$berita->id_berita}", $galleryImageName, 'public');
                GaleriBerita::create([
                    'id_berita' => $berita->id_berita,
                    'gambar' => $galleryPath,
                ]);
            }
        }

        return redirect()->route('content.berita')->with('success', 'Berita berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified berita.
     */
    public function edit($id_berita)
    {
        $berita = Berita::with('galeriBerita')->findOrFail($id_berita);
        $programs = Program::all();
        return view('content.berita.edit', compact('berita', 'programs'));
    }

    /**
     * Update the specified berita in storage.
     */
    public function update(Request $request, $id_berita)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi_berita' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'kategori' => 'required|in:Kegiatan,Dokumentasi,Pengumuman',
            'tanggal_publikasi' => 'required|date',
            'link' => 'nullable|url|max:255',
            'id_program' => 'required|exists:program,id_program',
            'galeri' => 'nullable|array',
            'galeri.*' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $berita = Berita::findOrFail($id_berita);
        $program = Program::findOrFail($request->id_program);
        $programFolder = strtolower($program->nama_program);

        $berita->update([
            'judul' => $request->judul,
            'isi_berita' => $request->isi_berita,
            'kategori' => $request->kategori,
            'tanggal_publikasi' => $request->tanggal_publikasi,
            'link' => $request->link,
            'id_program' => $request->id_program,
        ]);

        if ($request->hasFile('gambar')) {
            if ($berita->gambar) {
                Storage::disk('public')->delete($berita->gambar);
            }
            $image = $request->file('gambar');
            $uniqueCode = explode('_', basename(dirname($berita->gambar ?? "berita/{$programFolder}/dummy")))[0] ?? Str::uuid()->toString();
            $imageName = 'main_' . $berita->id_berita . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs("berita/{$programFolder}/{$uniqueCode}_{$berita->id_berita}", $imageName, 'public');
            $berita->update(['gambar' => $path]);
        }

        if ($request->hasFile('galeri')) {
            foreach ($berita->galeriBerita as $gallery) {
                Storage::disk('public')->delete($gallery->gambar);
                $gallery->delete();
            }
            $uniqueCode = explode('_', basename(dirname($berita->gambar ?? "berita/{$programFolder}/dummy")))[0] ?? Str::uuid()->toString();
            foreach ($request->file('galeri') as $index => $galleryImage) {
                $galleryImageName = "gallery_{$berita->id_berita}_{$index}." . $galleryImage->getClientOriginalExtension();
                $galleryPath = $galleryImage->storeAs("berita/{$programFolder}/{$uniqueCode}_{$berita->id_berita}", $galleryImageName, 'public');
                GaleriBerita::create([
                    'id_berita' => $berita->id_berita,
                    'gambar' => $galleryPath,
                ]);
            }
        }

        return redirect()->route('content.berita')->with('success', 'Berita berhasil diperbarui.');
    }

    /**
     * Remove the specified berita from storage.
     */
    public function destroy($id_berita)
    {
        $berita = Berita::findOrFail($id_berita);

        if ($berita->gambar) {
            $folderPath = dirname($berita->gambar);
            Storage::disk('public')->deleteDirectory($folderPath);
        }

        $berita->delete();

        return redirect()->route('content.berita')->with('success', 'Berita berhasil dihapus.');
    }

    /**
     * Remove a specific gallery image from storage.
     */
    public function destroyGaleri($id_galeri)
    {
        $galeri = GaleriBerita::findOrFail($id_galeri);

        if ($galeri->gambar) {
            Storage::disk('public')->delete($galeri->gambar);
        }

        $galeri->delete();

        return redirect()->route('content.berita')->with('success', 'Gambar galeri berhasil dihapus.');
    }
}