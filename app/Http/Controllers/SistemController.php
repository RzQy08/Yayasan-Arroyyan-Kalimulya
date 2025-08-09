<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Gallery;
use App\Models\GaleriFoto;
use App\Models\YayasanTujuan;
use App\Models\YayasanStrategi;
use App\Models\YayasanPengurus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Str;

class SistemController extends Controller
{
    /**
     * Display the system management dashboard.
     */
    public function index()
    {
        // Fetch gallery data with program name and parse dates using Eloquent
        $galleryImages = Gallery::with(['program', 'fotos'])
            ->orderBy('tanggal_upload', 'desc')
            ->get()
            ->map(function ($gallery) {
                $gallery->tanggal_upload = Carbon::parse($gallery->tanggal_upload);
                return $gallery;
            });

        $programs = Program::select('id_program', 'nama_program')->get();

        // Dynamically fetch data from all tentang_ tables
        $tentangData = [];
        foreach ($programs as $program) {
            $tableName = 'tentang_' . strtolower($program->nama_program);
            if (DB::getSchemaBuilder()->hasTable($tableName)) {
                $tentangData[$program->nama_program] = DB::table($tableName)
                    ->orderBy('urutan')
                    ->get();
            }
        }

        // Fetch data from yayasan_ tables
        $profil = DB::table('yayasan_profil')->first();
        $sejarah = DB::table('yayasan_sejarah')->orderBy('urutan')->get();
        $misi = DB::table('yayasan_misi')->orderBy('urutan')->get();
        $tujuan = YayasanTujuan::orderBy('urutan')->get();
        $strategi = YayasanStrategi::orderBy('urutan')->get();
        $pengurus = YayasanPengurus::orderBy('urutan')->get();
        $pendiri = DB::table('yayasan_pendiri')->orderBy('urutan')->get();

        return view('content.sistem', compact(
            'galleryImages',
            'programs',
            'tentangData',
            'profil',
            'sejarah',
            'misi',
            'tujuan',
            'strategi',
            'pengurus',
            'pendiri'
        ));
    }

    /**
     * Show the form for creating a new gallery.
     */
    public function createGallery()
    {
        $programs = Program::select('id_program', 'nama_program')->get();
        return view('content.sistem.gallery.create', compact('programs'));
    }

    /**
     * Store a new gallery image or multiple images.
     */
    public function store(Request $request)
    {
        $uploadType = $request->input('upload_type');

        $rules = [
            'id_program' => 'required|exists:program,id_program',
            'kategori' => 'required|in:Kegiatan,Dokumentasi,Pengumuman',
            'judul' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'tanggal_upload' => 'nullable|date',
            'link_asli' => 'nullable|url',
            'gambar_utama' => 'required|image|mimes:jpeg,png,jpg|max:12048',
        ];

        if ($uploadType === 'bundle') {
            $rules['gambar_bundle.*'] = 'nullable|image|mimes:jpeg,png,jpg|max:22048';
        }

        $request->validate($rules);

        DB::beginTransaction();
        try {
            // Prepare gallery data
            $galeriData = [
                'id_program' => $request->id_program,
                'kategori' => $request->kategori,
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'tanggal_upload' => $request->tanggal_upload ?? now(),
                'link_asli' => $request->link_asli,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // Map program ID to folder
            $program = Program::findOrFail($request->id_program);
            $programFolder = strtolower($program->nama_program);
            $kategori = strtolower($request->kategori);
            $uniqueCode = Str::uuid()->toString();
            $basePath = "gallery/{$programFolder}/{$kategori}/{$uniqueCode}";

            // Create directory
            Storage::disk('public')->makeDirectory($basePath, 0755, true);

            // Create gallery record to get ID for filename
            $gallery = Gallery::create($galeriData);
            $id_galeri = $gallery->id_galeri;

            // Generate filename prefix (use judul or first sentence of deskripsi)
            $filenamePrefix = Str::slug($request->judul);
            if (empty($filenamePrefix) && !empty($request->deskripsi)) {
                $firstSentence = strtok($request->deskripsi, '.');
                $filenamePrefix = Str::slug($firstSentence);
            }
            $filenamePrefix = $filenamePrefix ?: 'gallery';

            // Store main image
            if ($request->hasFile('gambar_utama')) {
                $file = $request->file('gambar_utama');
                $extension = $file->getClientOriginalExtension();
                $filename = "{$filenamePrefix}_{$id_galeri}.{$extension}";
                $galeriData['gambar'] = $file->storeAs($basePath, $filename, 'public');
                $gallery->update(['gambar' => $galeriData['gambar']]);
            }

            // Store additional images (bundle)
            if ($uploadType === 'bundle' && $request->hasFile('gambar_bundle')) {
                $files = $request->file('gambar_bundle');
                if (count($files) > 6) {
                    DB::rollBack();
                    return redirect()->back()->withErrors(['gambar_bundle' => 'Maksimal 6 gambar tambahan.']);
                }
                foreach ($files as $index => $file) {
                    if ($file->isValid()) {
                        $extension = $file->getClientOriginalExtension();
                        $filename = "{$filenamePrefix}_{$id_galeri}_" . ($index + 1) . ".{$extension}";
                        $path = $file->storeAs($basePath, $filename, 'public');
                        GaleriFoto::create([
                            'id_galeri' => $id_galeri,
                            'gambar' => $path,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('content.sistem')->with('success', 'Gambar berhasil diunggah.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in store: {$e->getMessage()}");
            return redirect()->route('content.sistem')->with('error', 'Terjadi kesalahan saat mengunggah gambar: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing a gallery.
     */
    public function editGallery($id_galeri)
    {
        $gallery = Gallery::with('fotos')->findOrFail($id_galeri);
        $programs = Program::select('id_program', 'nama_program')->get();
        return view('content.sistem.gallery.edit', compact('gallery', 'programs'));
    }

    /**
     * Update a gallery and its photos.
     */
    public function updateGallery(Request $request, $id_galeri)
    {
        $request->validate([
            'id_program' => 'required|exists:program,id_program',
            'judul' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'kategori' => 'required|in:Kegiatan,Dokumentasi,Pengumuman',
            'tanggal_upload' => 'nullable|date',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:12048',
            'gambar_bundle.*' => 'nullable|image|mimes:jpeg,png,jpg|max:12048',
            'link_asli' => 'nullable|url',
        ]);

        DB::beginTransaction();
        try {
            $gallery = Gallery::findOrFail($id_galeri);
            $program = Program::findOrFail($request->id_program);
            $programFolder = strtolower($program->nama_program);

            $kategori = strtolower($request->kategori);
            $pathParts = $gallery->gambar ? explode('/', $gallery->gambar) : [];
            $uniqueCode = isset($pathParts[3]) ? $pathParts[3] : Str::uuid()->toString();
            $basePath = "gallery/{$programFolder}/{$kategori}/{$uniqueCode}";

            Storage::disk('public')->makeDirectory($basePath, 0755, true);

            $filenamePrefix = Str::slug($request->judul);
            if (empty($filenamePrefix) && !empty($request->deskripsi)) {
                $firstSentence = strtok($request->deskripsi, '.');
                $filenamePrefix = Str::slug($firstSentence);
            }
            $filenamePrefix = $filenamePrefix ?: 'gallery';

            $data = [
                'id_program' => $request->id_program,
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'tanggal_upload' => $request->filled('tanggal_upload') ? Carbon::parse($request->tanggal_upload) : $gallery->tanggal_upload,
                'kategori' => $request->kategori,
                'link_asli' => $request->link_asli,
                'updated_at' => now(),
            ];

            if ($request->hasFile('gambar')) {
                if ($gallery->gambar && Storage::disk('public')->exists($gallery->gambar)) {
                    Storage::disk('public')->delete($gallery->gambar);
                }
                $file = $request->file('gambar');
                $extension = $file->getClientOriginalExtension();
                $filename = "{$filenamePrefix}_{$id_galeri}.{$extension}";
                $data['gambar'] = $file->storeAs($basePath, $filename, 'public');
            }

            $gallery->update($data);

            if ($request->hasFile('gambar_bundle')) {
                $existingFotos = GaleriFoto::where('id_galeri', $id_galeri)->count();
                $newFiles = $request->file('gambar_bundle');
                if ($existingFotos + count($newFiles) > 6) {
                    DB::rollBack();
                    return redirect()->back()->withErrors(['gambar_bundle' => 'Total gambar tambahan tidak boleh melebihi 6.']);
                }
                foreach ($newFiles as $index => $file) {
                    $extension = $file->getClientOriginalExtension();
                    $filename = "{$filenamePrefix}_{$id_galeri}_" . ($existingFotos + $index + 1) . ".{$extension}";
                    $path = $file->storeAs($basePath, $filename, 'public');
                    GaleriFoto::create([
                        'id_galeri' => $id_galeri,
                        'gambar' => $path,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('content.sistem')->with('success', 'Galeri berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in updateGallery: {$e->getMessage()}");
            return redirect()->route('content.sistem')->with('error', 'Terjadi kesalahan saat memperbarui galeri: ' . $e->getMessage());
        }
    }

    /**
     * Delete a gallery image and its associated photos.
     */
    public function destroyGallery($id_galeri)
    {
        DB::beginTransaction();
        try {
            $gallery = Gallery::findOrFail($id_galeri);

            if ($gallery->gambar) {
                $pathParts = explode('/', $gallery->gambar);
                $folderPath = implode('/', array_slice($pathParts, 0, 4));
                if (Storage::disk('public')->exists($folderPath)) {
                    Storage::disk('public')->deleteDirectory($folderPath);
                }
            }

            GaleriFoto::where('id_galeri', $id_galeri)->delete();
            $gallery->delete();

            DB::commit();
            return redirect()->route('content.sistem')->with('success', 'Gambar galeri berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in destroyGallery: {$e->getMessage()}");
            return redirect()->route('content.sistem')->with('error', 'Terjadi kesalahan saat menghapus gambar galeri: ' . $e->getMessage());
        }
    }

    /**
     * Delete a single photo from gallery.
     */
    public function destroyGalleryFoto($id_foto)
    {
        DB::beginTransaction();
        try {
            $foto = GaleriFoto::findOrFail($id_foto);

            if ($foto->gambar && Storage::disk('public')->exists($foto->gambar)) {
                Storage::disk('public')->delete($foto->gambar);
            }

            $foto->delete();

            DB::commit();
            return redirect()->back()->with('success', 'Foto galeri berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in destroyGalleryFoto: {$e->getMessage()}");
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus foto galeri: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing a tentang record.
     */
    public function editTentang($program, $id)
    {
        $tableName = 'tentang_' . strtolower($program);
        if (!DB::getSchemaBuilder()->hasTable($tableName)) {
            return redirect()->route('content.sistem')->with('error', 'Tabel untuk program ' . $program . ' tidak ditemukan.');
        }

        $item = DB::table($tableName)->where('id', $id)->first();
        if (!$item) {
            return redirect()->route('content.sistem')->with('error', 'Data tidak ditemukan.');
        }

        return view('content.sistem.tentang.edit', compact('item', 'program'));
    }

    /**
     * Update a tentang record.
     */
    public function updateTentang(Request $request, $program, $id)
    {
        $tableName = 'tentang_' . strtolower($program);
        if (!DB::getSchemaBuilder()->hasTable($tableName)) {
            return redirect()->route('content.sistem')->with('error', 'Tabel untuk program ' . $program . ' tidak ditemukan.');
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:12048',
            'urutan' => 'required|integer|min:0',
        ]);

        DB::beginTransaction();
        try {
            $data = $request->only(['judul', 'deskripsi', 'urutan']);
            $item = DB::table($tableName)->where('id', $id)->first();

            if ($request->hasFile('gambar')) {
                if ($item->gambar) {
                    Storage::disk('public')->delete($item->gambar);
                }
                $data['gambar'] = $request->file('gambar')->store('tentang/' . strtolower($program), 'public');
            }

            DB::table($tableName)->where('id', $id)->update($data);

            DB::commit();
            return redirect()->route('content.sistem')->with('success', 'Data ' . $program . ' berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in updateTentang ($program): {$e->getMessage()}");
            return redirect()->route('content.sistem')->with('error', 'Terjadi kesalahan saat memperbarui data ' . $program . ': ' . $e->getMessage());
        }
    }

    /**
     * Delete a tentang record.
     */
    public function destroyTentang($program, $id)
    {
        $tableName = 'tentang_' . strtolower($program);
        if (!DB::getSchemaBuilder()->hasTable($tableName)) {
            return redirect()->route('content.sistem')->with('error', 'Tabel untuk program ' . $program . ' tidak ditemukan.');
        }

        DB::beginTransaction();
        try {
            $item = DB::table($tableName)->where('id', $id)->first();
            if ($item->gambar) {
                Storage::disk('public')->delete($item->gambar);
            }
            DB::table($tableName)->where('id', $id)->delete();

            DB::commit();
            return redirect()->route('content.sistem')->with('success', 'Data ' . $program . ' berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in destroyTentang ($program): {$e->getMessage()}");
            return redirect()->route('content.sistem')->with('error', 'Terjadi kesalahan saat menghapus data ' . $program . ': ' . $e->getMessage());
        }
    }

    /**
     * Store a tentang record.
     */
    public function storeTentang(Request $request, $program)
    {
        $tableName = 'tentang_' . strtolower($program);
        if (!DB::getSchemaBuilder()->hasTable($tableName)) {
            return redirect()->route('content.sistem')->with('error', 'Tabel untuk program ' . $program . ' tidak ditemukan.');
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:12048',
            'urutan' => 'required|integer|min:0',
        ]);

        DB::beginTransaction();
        try {
            $data = $request->only(['judul', 'deskripsi', 'urutan']);
            if ($request->hasFile('gambar')) {
                $data['gambar'] = $request->file('gambar')->store('tentang/' . strtolower($program), 'public');
            }
            $data['created_at'] = now();
            $data['updated_at'] = now();

            DB::table($tableName)->insert($data);

            DB::commit();
            return redirect()->route('content.sistem')->with('success', 'Data ' . $program . ' berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in storeTentang ($program): {$e->getMessage()}");
            return redirect()->route('content.sistem')->with('error', 'Terjadi kesalahan saat menambahkan data ' . $program . ': ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new Yayasan Profil.
     */
    public function createProfil()
    {
        return view('content.yayasan.create_profil');
    }

    /**
     * Update Yayasan Profil.
     */
    public function updateProfil(Request $request)
    {
        $request->validate([
            'nama_yayasan' => 'required|string|max:255',
            'slogan' => 'nullable|string',
            'akte_notaris' => 'required|string|max:255',
            'sk_menhukham' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'lingkungan' => 'required|string|max:255',
            'visi' => 'required|string',
            'deskripsi' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:12048',
            'gambar_latar' => 'nullable|image|mimes:jpeg,png,jpg|max:12048',
        ]);

        DB::beginTransaction();
        try {
            $data = $request->only([
                'nama_yayasan',
                'slogan',
                'akte_notaris',
                'sk_menhukham',
                'email',
                'telepon',
                'alamat',
                'lingkungan',
                'visi',
                'deskripsi'
            ]);

            $profil = DB::table('yayasan_profil')->first();

            // Handle logo upload
            if ($request->hasFile('logo')) {
                if ($profil && $profil->logo && Storage::disk('public')->exists($profil->logo)) {
                    Storage::disk('public')->delete($profil->logo);
                }
                $data['logo'] = $request->file('logo')->store('profil', 'public');
            }

            // Handle gambar_latar upload
            if ($request->hasFile('gambar_latar')) {
                if ($profil && $profil->gambar_latar && Storage::disk('public')->exists($profil->gambar_latar)) {
                    Storage::disk('public')->delete($profil->gambar_latar);
                }
                $data['gambar_latar'] = $request->file('gambar_latar')->store('profil', 'public');
            }

            if ($profil) {
                DB::table('yayasan_profil')->where('id', $profil->id)->update(array_merge($data, ['updated_at' => now()]));
            } else {
                $data['created_at'] = now();
                $data['updated_at'] = now();
                DB::table('yayasan_profil')->insert($data);
            }

            DB::commit();
            return redirect()->route('content.sistem')->with('success', 'Profil yayasan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in updateProfil: {$e->getMessage()}");
            return redirect()->route('content.sistem')->with('error', 'Terjadi kesalahan saat memperbarui profil yayasan: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing Yayasan Profil.
     */
    public function editProfil()
    {
        $profil = DB::table('yayasan_profil')->first();
        return view('content.yayasan.edit_profil', compact('profil'));
    }

    /**
     * Show the form for creating a new Yayasan Sejarah.
     */
    public function createSejarah()
    {
        return view('content.yayasan.create_sejarah');
    }

    /**
     * Store a new Yayasan Sejarah.
     */
    public function storeSejarah(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'urutan' => 'required|integer',
        ]);

        $data = [
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'tanggal' => $validated['tanggal'],
            'urutan' => $validated['urutan'],
        ];

        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('sejarah', 'public');
            $data['gambar'] = $gambarPath;
        }

        DB::table('yayasan_sejarah')->insert($data);

        return redirect()->route('content.sistem')->with('success', 'Sejarah berhasil ditambahkan!');
    }

    /**
     * Show the form for editing a Yayasan Sejarah.
     */
    public function editSejarah($id)
    {
        $sejarah = DB::table('yayasan_sejarah')->where('id', $id)->first();
        if (!$sejarah) {
            return redirect()->route('content.sistem')->with('error', 'Data sejarah tidak ditemukan.');
        }
        return view('content.yayasan.edit_sejarah', compact('sejarah'));
    }

    /**
     * Update a Yayasan Sejarah.
     */
    public function updateSejarah(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|date',
            'urutan' => 'required|integer|min:0',
        ]);

        DB::beginTransaction();
        try {
            $data = [
                'judul' => $request->judul,
                'deskripsi' => $request->deskripsi,
                'tanggal' => $request->tanggal,
                'urutan' => $request->urutan,
                'updated_at' => now(),
            ];

            DB::table('yayasan_sejarah')->where('id', $id)->update($data);

            DB::commit();
            return redirect()->route('content.sistem')->with('success', 'Sejarah yayasan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in updateSejarah: {$e->getMessage()}");
            return redirect()->route('content.sistem')->with('error', 'Terjadi kesalahan saat memperbarui sejarah yayasan: ' . $e->getMessage());
        }
    }

    /**
     * Delete a Yayasan Sejarah.
     */
    public function destroySejarah($id)
    {
        DB::beginTransaction();
        try {
            DB::table('yayasan_sejarah')->where('id', $id)->delete();

            DB::commit();
            return redirect()->route('content.sistem')->with('success', 'Sejarah yayasan berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in destroySejarah: {$e->getMessage()}");
            return redirect()->route('content.sistem')->with('error', 'Terjadi kesalahan saat menghapus sejarah yayasan: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new Yayasan Misi.
     */
    public function createMisi()
    {
        $nextUrutan = DB::table('yayasan_misi')->max('urutan') + 1 ?: 1;
        return view('content.yayasan.create_misi', compact('nextUrutan'));
    }

    /**
     * Store a new Yayasan Misi.
     */
    public function storeMisi(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'icon_select' => 'required|string',
            'icon' => 'required_if:icon_select,custom|string|max:50',
            'deskripsi' => 'required|string',
            'urutan' => 'required|integer|min:1',
        ]);

        $icon = $request->icon_select === 'custom' ? $request->icon : $request->icon_select;

        DB::table('yayasan_misi')->insert([
            'judul' => $validated['judul'],
            'icon' => $icon,
            'deskripsi' => $validated['deskripsi'],
            'urutan' => $validated['urutan'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('content.sistem')->with('success', 'Misi berhasil ditambahkan!');
    }

    /**
     * Show the form for editing a Yayasan Misi.
     */
    public function editMisi($id)
    {
        $misi = DB::table('yayasan_misi')->where('id', $id)->first();
        if (!$misi) {
            return redirect()->route('content.sistem')->with('error', 'Data misi tidak ditemukan.');
        }
        return view('content.yayasan.edit_misi', compact('misi'));
    }

    /**
     * Update a Yayasan Misi.
     */
    public function updateMisi(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'icon_select' => 'required|string',
            'icon' => 'required_if:icon_select,custom|string|max:50',
            'deskripsi' => 'required|string',
            'urutan' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $icon = $request->icon_select === 'custom' ? $request->icon : $request->icon_select;
            $data = [
                'judul' => $request->judul,
                'icon' => $icon,
                'deskripsi' => $request->deskripsi,
                'urutan' => $request->urutan,
                'updated_at' => now(),
            ];

            DB::table('yayasan_misi')->where('id', $id)->update($data);

            DB::commit();
            return redirect()->route('content.sistem')->with('success', 'Misi yayasan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in updateMisi: {$e->getMessage()}");
            return redirect()->route('content.sistem')->with('error', 'Terjadi kesalahan saat memperbarui misi yayasan: ' . $e->getMessage());
        }
    }

    /**
     * Delete a Yayasan Misi.
     */
    public function destroyMisi($id)
    {
        DB::beginTransaction();
        try {
            DB::table('yayasan_misi')->where('id', $id)->delete();

            DB::commit();
            return redirect()->route('content.sistem')->with('success', 'Misi yayasan berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in destroyMisi: {$e->getMessage()}");
            return redirect()->route('content.sistem')->with('error', 'Terjadi kesalahan saat menghapus misi yayasan: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new Yayasan Tujuan.
     */
    public function createTujuan()
    {
        $nextUrutan = YayasanTujuan::max('urutan') + 1 ?: 1;
        return view('content.yayasan.create_tujuan', compact('nextUrutan'));
    }

    /**
     * Store a new Yayasan Tujuan.
     */
    public function storeTujuan(Request $request)
    {
        $request->validate([
            'deskripsi' => 'required|string',
            'urutan' => 'required|integer|min:1|unique:yayasan_tujuan,urutan',
        ]);

        DB::beginTransaction();
        try {
            YayasanTujuan::create([
                'deskripsi' => $request->deskripsi,
                'urutan' => $request->urutan,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();
            return redirect()->route('content.sistem')->with('success', 'Tujuan yayasan berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in storeTujuan: {$e->getMessage()}");
            return redirect()->route('content.sistem')->with('error', 'Terjadi kesalahan saat menambahkan tujuan yayasan: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing a Yayasan Tujuan.
     */
    public function editTujuan($id)
    {
        $tujuan = YayasanTujuan::findOrFail($id);
        return view('content.yayasan.edit_tujuan', compact('tujuan'));
    }

    /**
     * Update a Yayasan Tujuan.
     */
    public function updateTujuan(Request $request, $id)
    {
        $request->validate([
            'deskripsi' => 'required|string',
            'urutan' => 'required|integer|min:1|unique:yayasan_tujuan,urutan,' . $id,
        ]);

        DB::beginTransaction();
        try {
            $tujuan = YayasanTujuan::findOrFail($id);
            $tujuan->update([
                'deskripsi' => $request->deskripsi,
                'urutan' => $request->urutan,
                'updated_at' => now(),
            ]);

            DB::commit();
            return redirect()->route('content.sistem')->with('success', 'Tujuan yayasan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in updateTujuan: {$e->getMessage()}");
            return redirect()->route('content.sistem')->with('error', 'Terjadi kesalahan saat memperbarui tujuan yayasan: ' . $e->getMessage());
        }
    }

    /**
     * Delete a Yayasan Tujuan.
     */
    public function destroyTujuan($id)
    {
        DB::beginTransaction();
        try {
            $tujuan = YayasanTujuan::findOrFail($id);
            $tujuan->delete();

            DB::commit();
            return redirect()->route('content.sistem')->with('success', 'Tujuan yayasan berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in destroyTujuan: {$e->getMessage()}");
            return redirect()->route('content.sistem')->with('error', 'Terjadi kesalahan saat menghapus tujuan yayasan: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new Yayasan Strategi.
     */
    public function createStrategi()
    {
        $nextUrutan = YayasanStrategi::max('urutan') + 1 ?: 1;
        return view('content.yayasan.create_strategi', compact('nextUrutan'));
    }

    /**
     * Store a new Yayasan Strategi.
     */
    public function storeStrategi(Request $request)
    {
        $request->validate([
            'deskripsi' => 'required|string',
            'urutan' => 'required|integer|min:1|unique:yayasan_strategi,urutan',
        ]);

        DB::beginTransaction();
        try {
            YayasanStrategi::create([
                'deskripsi' => $request->deskripsi,
                'urutan' => $request->urutan,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();
            return redirect()->route('content.sistem')->with('success', 'Strategi yayasan berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in storeStrategi: {$e->getMessage()}");
            return redirect()->route('content.sistem')->with('error', 'Terjadi kesalahan saat menambahkan strategi yayasan: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing a Yayasan Strategi.
     */
    public function editStrategi($id)
    {
        $strategi = YayasanStrategi::findOrFail($id);
        return view('content.yayasan.edit_strategi', compact('strategi'));
    }

    /**
     * Update a Yayasan Strategi.
     */
    public function updateStrategi(Request $request, $id)
    {
        $request->validate([
            'deskripsi' => 'required|string',
            'urutan' => 'required|integer|min:1|unique:yayasan_strategi,urutan,' . $id,
        ]);

        DB::beginTransaction();
        try {
            $strategi = YayasanStrategi::findOrFail($id);
            $strategi->update([
                'deskripsi' => $request->deskripsi,
                'urutan' => $request->urutan,
                'updated_at' => now(),
            ]);

            DB::commit();
            return redirect()->route('content.sistem')->with('success', 'Strategi yayasan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in updateStrategi: {$e->getMessage()}");
            return redirect()->route('content.sistem')->with('error', 'Terjadi kesalahan saat memperbarui strategi yayasan: ' . $e->getMessage());
        }
    }

    /**
     * Delete a Yayasan Strategi.
     */
    public function destroyStrategi($id)
    {
        DB::beginTransaction();
        try {
            $strategi = YayasanStrategi::findOrFail($id);
            $strategi->delete();

            DB::commit();
            return redirect()->route('content.sistem')->with('success', 'Strategi yayasan berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in destroyStrategi: {$e->getMessage()}");
            return redirect()->route('content.sistem')->with('error', 'Terjadi kesalahan saat menghapus strategi yayasan: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing a Yayasan Pengurus.
     */
    public function editPengurus($id)
    {
        $pengurus = YayasanPengurus::findOrFail($id);
        return view('content.yayasan.edit_pengurus', compact('pengurus'));
    }

    /**
     * Update a Yayasan Pengurus.
     */
    public function updatePengurus(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'status_aktif' => 'required|in:aktif,tidak_aktif',
            'urutan' => 'required|integer|min:1|unique:yayasan_pengurus,urutan,' . $id,
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:12048',
            'kutipan' => 'nullable|string',
            'bio' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $pengurus = YayasanPengurus::findOrFail($id);
            $data = [
                'nama' => $request->nama,
                'jabatan' => $request->jabatan,
                'status_aktif' => $request->status_aktif,
                'urutan' => $request->urutan,
                'kutipan' => $request->kutipan,
                'bio' => $request->bio,
                'updated_at' => now(),
            ];

            if ($request->hasFile('foto')) {
                if ($pengurus->foto) {
                    Storage::disk('public')->delete($pengurus->foto);
                }
                $data['foto'] = $request->file('foto')->store('pengurus', 'public');
            }

            $pengurus->update($data);

            DB::commit();
            return redirect()->route('content.sistem')->with('success', 'Pengurus yayasan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in updatePengurus: {$e->getMessage()}");
            return redirect()->route('content.sistem')->with('error', 'Terjadi kesalahan saat memperbarui pengurus yayasan: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing a Yayasan Pendiri.
     */
    public function editPendiri($id)
    {
        $pendiri = DB::table('yayasan_pendiri')->where('id', $id)->first();
        if (!$pendiri) {
            return redirect()->route('content.sistem')->with('error', 'Data pendiri tidak ditemukan.');
        }
        return view('content.yayasan.edit_pendiri', compact('pendiri'));
    }

    /**
     * Update a Yayasan Pendiri.
     */
    public function updatePendiri(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'urutan' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:12048',
        ]);

        DB::beginTransaction();
        try {
            $data = [
                'nama' => $request->nama,
                'deskripsi' => $request->deskripsi,
                'urutan' => $request->urutan,
                'updated_at' => now(),
            ];

            $pendiri = DB::table('yayasan_pendiri')->where('id', $id)->first();

            if ($request->hasFile('foto')) {
                if ($pendiri->foto) {
                    Storage::disk('public')->delete($pendiri->foto);
                }
                $data['foto'] = $request->file('foto')->store('pendiri', 'public');
            }

            DB::table('yayasan_pendiri')->where('id', $id)->update($data);

            DB::commit();
            return redirect()->route('content.sistem')->with('success', 'Pendiri yayasan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error in updatePendiri: {$e->getMessage()}");
            return redirect()->route('content.sistem')->with('error', 'Terjadi kesalahan saat memperbarui pendiri yayasan: ' . $e->getMessage());
        }
    }
}