<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    /**
     * Mendapatkan daftar halaman secara dinamis dari tabel program dan halaman statis.
     */
    private function getPages()
    {
        // Halaman statis
        $staticPages = ['beranda', 'tentang', 'galeri', 'berita', 'struktur'];

        // Ambil nama program dari tabel program
        $programs = DB::table('program')
            ->pluck('nama_program')
            ->map(function ($program) {
                return strtolower(str_replace(' ', '-', $program)); // Ubah ke format slug
            })->toArray();

        // Gabungkan halaman statis dengan program
        return array_merge($staticPages, $programs);
    }

    /**
     * Menampilkan daftar gambar latar belakang, form unggah, dan form edit.
     */
    public function index(Request $request)
    {
        $backgrounds = DB::table('header_backgrounds')->get();
        $pages = $this->getPages();
        $editBackground = null;
        $editId = $request->query('edit_id');

        if ($editId) {
            $editBackground = DB::table('header_backgrounds')->find($editId);
            if (!$editBackground) {
                return redirect()->route('content.pengaturan')
                    ->with('error', 'Gambar tidak ditemukan.');
            }
        }

        return view('content.pengaturan', compact('backgrounds', 'pages', 'editBackground', 'editId'));
    }

    /**
     * Menyimpan gambar baru dan data header ke database dan storage.
     */
    public function store(Request $request)
    {
        $pages = $this->getPages();

        $request->validate([
            'page' => 'required|in:' . implode(',', $pages),
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'font_size' => 'nullable|numeric|min:0',
            'font_size_subtitle' => 'nullable|numeric|min:0',
        ]);

        // Generate nama file unik berdasarkan timestamp
        $timestamp = now()->format('YmdHis');
        $page = $request->page;
        $fileName = "{$page}-{$timestamp}.{$request->file('image')->extension()}";
        $imagePath = $request->file('image')->storeAs("headers/{$page}", $fileName, 'public');

        // Mulai transaction
        DB::beginTransaction();

        try {
            // Nonaktifkan gambar aktif saat ini untuk halaman yang sama (jika ada)
            DB::table('header_backgrounds')
                ->where('page', $page)
                ->where('is_active', 1)
                ->update(['is_active' => 0]);

            // Menyimpan data gambar baru
            DB::table('header_backgrounds')->insert([
                'page' => $page,
                'image_path' => "headers/{$page}/{$fileName}",
                'title' => $request->title,
                'subtitle' => $request->subtitle,
                'font_size' => $request->font_size ? $request->font_size . 'rem' : null,
                'font_size_subtitle' => $request->font_size_subtitle ? $request->font_size_subtitle . 'rem' : null,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Commit transaction
            DB::commit();

            return redirect()->route('content.pengaturan')
                ->with('success', 'Gambar latar belakang dan data header berhasil diunggah.');
        } catch (\Exception $e) {
            // Rollback transaction jika terjadi error
            DB::rollBack();
            \Log::error('Error in store: ' . $e->getMessage());
            return redirect()->route('content.pengaturan')
                ->with('error', 'Terjadi kesalahan saat mengunggah gambar: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan form untuk mengedit gambar dalam tab di pengaturan.
     */
    public function edit($id)
    {
        return redirect()->route('content.pengaturan', ['edit_id' => $id]);
    }

    /**
     * Memperbarui gambar dan data header di database dan storage.
     */
    public function update(Request $request, $id)
    {
        $pages = $this->getPages();

        $request->validate([
            'page' => 'required|in:' . implode(',', $pages),
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'font_size' => 'nullable|numeric|min:0',
            'font_size_subtitle' => 'nullable|numeric|min:0',
        ]);

        $background = DB::table('header_backgrounds')->find($id);
        if (!$background) {
            return redirect()->route('content.pengaturan')
                ->with('error', 'Gambar tidak ditemukan.');
        }

        // Mulai transaction
        DB::beginTransaction();

        try {
            $data = [
                'page' => $request->page,
                'title' => $request->title,
                'subtitle' => $request->subtitle,
                'font_size' => $request->font_size ? $request->font_size . 'rem' : null,
                'font_size_subtitle' => $request->font_size_subtitle ? $request->font_size_subtitle . 'rem' : null,
                'updated_at' => now(),
            ];

            if ($request->hasFile('image')) {
                // Hapus gambar lama dari storage
                Storage::disk('public')->delete($background->image_path);

                // Simpan gambar baru
                $timestamp = now()->format('YmdHis');
                $fileName = "{$request->page}-{$timestamp}.{$request->file('image')->extension()}";
                $imagePath = $request->file('image')->storeAs("headers/{$request->page}", $fileName, 'public');
                $data['image_path'] = "headers/{$request->page}/{$fileName}";
            }

            // Nonaktifkan semua gambar untuk halaman yang sama jika page berubah
            if ($background->page !== $request->page) {
                DB::table('header_backgrounds')
                    ->where('page', $request->page)
                    ->where('is_active', 1)
                    ->update(['is_active' => 0]);
                $data['is_active'] = 1;
            }

            // Update record
            $updated = DB::table('header_backgrounds')
                ->where('id', $id)
                ->update($data);

            if ($updated === 0) {
                throw new \Exception('Gagal memperbarui gambar. Tidak ada baris yang diperbarui.');
            }

            // Commit transaction
            DB::commit();

            return redirect()->route('content.pengaturan')
                ->with('success', 'Gambar latar belakang dan data header berhasil diperbarui.');
        } catch (\Exception $e) {
            // Rollback transaction jika terjadi error
            DB::rollBack();
            \Log::error('Error in update: ' . $e->getMessage());
            return redirect()->route('content.pengaturan')
                ->with('error', 'Terjadi kesalahan saat memperbarui gambar: ' . $e->getMessage());
        }
    }

    /**
     * Menghapus gambar dari database dan storage.
     */
    public function destroy($id)
    {
        $background = DB::table('header_backgrounds')->find($id);
        if ($background) {
            // Mulai transaction
            DB::beginTransaction();

            try {
                // Hapus gambar dari storage
                Storage::disk('public')->delete($background->image_path);

                // Hapus entri dari database
                DB::table('header_backgrounds')->where('id', $id)->delete();

                // Commit transaction
                DB::commit();

                return redirect()->route('content.pengaturan')
                    ->with('success', 'Gambar latar belakang berhasil dihapus.');
            } catch (\Exception $e) {
                // Rollback transaction jika terjadi error
                DB::rollBack();
                \Log::error('Error in destroy: ' . $e->getMessage());
                return redirect()->route('content.pengaturan')
                    ->with('error', 'Terjadi kesalahan saat menghapus gambar: ' . $e->getMessage());
            }
        }

        return redirect()->route('content.pengaturan')
            ->with('error', 'Gambar tidak ditemukan.');
    }

    /**
     * Mengubah status aktif gambar.
     */
    public function setActive($id)
    {
        $background = DB::table('header_backgrounds')->find($id);
        if (!$background) {
            return redirect()->route('content.pengaturan')
                ->with('error', 'Gambar tidak ditemukan.');
        }

        // Jika gambar sudah aktif, tidak perlu perubahan
        if ($background->is_active) {
            return redirect()->route('content.pengaturan')
                ->with('success', 'Gambar sudah aktif.');
        }

        // Mulai transaction
        DB::beginTransaction();

        try {
            // Cari gambar aktif saat ini untuk halaman yang sama
            $currentActive = DB::table('header_backgrounds')
                ->where('page', $background->page)
                ->where('is_active', 1)
                ->first();

            // Jika ada gambar aktif, nonaktifkan
            if ($currentActive && $currentActive->id != $id) {
                DB::table('header_backgrounds')
                    ->where('id', $currentActive->id)
                    ->update(['is_active' => 0]);
            }

            // Aktifkan gambar yang dipilih
            $updated = DB::table('header_backgrounds')
                ->where('id', $id)
                ->update([
                    'is_active' => 1,
                    'updated_at' => now()
                ]);

            if ($updated === 0) {
                throw new \Exception('Gagal mengaktifkan gambar. Tidak ada baris yang diperbarui.');
            }

            // Commit transaction
            DB::commit();

            return redirect()->route('content.pengaturan')
                ->with('success', 'Gambar latar belakang telah diaktifkan.');
        } catch (\Exception $e) {
            // Rollback transaction jika terjadi error
            DB::rollBack();

            // Log error untuk debugging
            \Log::error('Error in setActive: ' . $e->getMessage());

            return redirect()->route('content.pengaturan')
                ->with('error', 'Terjadi kesalahan saat mengaktifkan gambar: ' . $e->getMessage());
        }
    }
}