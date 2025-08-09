<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HeaderBackgroundController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // Hanya admin yang dapat mengakses
    }

    /**
     * Menampilkan daftar gambar latar belakang.
     */
    public function index()
    {
        $backgrounds = DB::table('header_backgrounds')->get();
        return view('content.pengaturan', compact('backgrounds'));
    }

    /**
     * Menampilkan form untuk mengunggah gambar baru.
     */
    public function create()
    {
        $pages = ['tentang', 'sdit', 'tkit', 'kbit'];
        return view('content.pengaturan.create', compact('pages'));
    }

    /**
     * Menyimpan gambar baru ke database dan storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'page' => 'required|in:tentang,sdit,tkit,kbit',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Generate nama file unik berdasarkan timestamp
        $timestamp = now()->format('YmdHis');
        $page = $request->page;
        $fileName = "{$page}-{$timestamp}.{$request->file('image')->extension()}";
        $imagePath = $request->file('image')->storeAs("public/headers/{$page}", $fileName);

        // Mengubah is_active menjadi 0 untuk semua gambar di halaman yang sama
        DB::table('header_backgrounds')
            ->where('page', $page)
            ->update(['is_active' => 0]);

        // Menyimpan data gambar baru
        DB::table('header_backgrounds')->insert([
            'page' => $page,
            'image_path' => str_replace('public/', '', $imagePath),
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('content.pengaturan')
            ->with('success', 'Gambar latar belakang berhasil diunggah.');
    }

    /**
     * Menampilkan form untuk mengedit gambar.
     */
    public function edit($id)
    {
        $background = DB::table('header_backgrounds')->find($id);
        if (!$background) {
            return redirect()->route('content.pengaturan')
                ->with('error', 'Gambar tidak ditemukan.');
        }
        $pages = ['tentang', 'sdit', 'tkit', 'kbit'];
        return view('admin.pengaturan.edit', compact('background', 'pages'));
    }

    /**
     * Memperbarui gambar di database dan storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'page' => 'required|in:tentang,sdit,tkit,kbit',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $background = DB::table('header_backgrounds')->find($id);
        if (!$background) {
            return redirect()->route('content.pengaturan')
                ->with('error', 'Gambar tidak ditemukan.');
        }

        $data = [
            'page' => $request->page,
            'updated_at' => now(),
        ];

        if ($request->hasFile('image')) {
            // Hapus gambar lama dari storage
            Storage::delete('public/' . $background->image_path);

            // Simpan gambar baru
            $timestamp = now()->format('YmdHis');
            $fileName = "{$request->page}-{$timestamp}.{$request->file('image')->extension()}";
            $imagePath = $request->file('image')->storeAs("public/headers/{$request->page}", $fileName);
            $data['image_path'] = str_replace('public/', '', $imagePath);
        }

        // Nonaktifkan semua gambar untuk halaman yang sama jika page berubah
        if ($background->page !== $request->page) {
            DB::table('header_backgrounds')
                ->where('page', $request->page)
                ->update(['is_active' => 0]);
            $data['is_active'] = 1;
        }

        DB::table('header_backgrounds')
            ->where('id', $id)
            ->update($data);

        return redirect()->route('content.pengaturan')
            ->with('success', 'Gambar latar belakang berhasil diperbarui.');
    }

    /**
     * Menghapus gambar dari database dan storage.
     */
    public function destroy($id)
    {
        $background = DB::table('header_backgrounds')->find($id);
        if ($background) {
            // Hapus gambar dari storage
            Storage::delete('public/' . $background->image_path);

            // Hapus entri dari database
            DB::table('header_backgrounds')->where('id', $id)->delete();

            return redirect()->route('content.pengaturan')
                ->with('success', 'Gambar latar belakang berhasil dihapus.');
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
        if ($background) {
            // Nonaktifkan semua gambar untuk halaman yang sama
            DB::table('header_backgrounds')
                ->where('page', $background->page)
                ->update(['is_active' => 0]);

            // Aktifkan gambar yang dipilih
            DB::table('header_backgrounds')
                ->where('id', $id)
                ->update(['is_active' => 1]);

            return redirect()->route('content.pengaturan')
                ->with('success', 'Gambar latar belakang telah diaktifkan.');
        }

        return redirect()->route('content.pengaturan')
            ->with('error', 'Gambar tidak ditemukan.');
    }
}