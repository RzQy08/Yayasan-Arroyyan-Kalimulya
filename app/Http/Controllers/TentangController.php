<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\YayasanProfil;
use App\Models\YayasanSejarah;
use App\Models\YayasanMisi;
use App\Models\YayasanTujuan;
use App\Models\YayasanStrategi;
use App\Models\YayasanPengurus;
use App\Models\YayasanPendiri;
use App\Models\YayasanPencapaian;
use App\Models\YayasanDokumentasi;
use Illuminate\Support\Facades\DB;

class TentangController extends Controller
{
    /**
     * Menampilkan halaman tentang kami
     */
    public function index()
    {
        // Ambil semua data dari database
        
        $profil = YayasanProfil::first();
        $sejarah = YayasanSejarah::orderBy('urutan', 'asc')->get();
        $misi = YayasanMisi::orderBy('urutan', 'asc')->get();
        $tujuan = YayasanTujuan::orderBy('urutan', 'asc')->get();
        $strategi = YayasanStrategi::orderBy('urutan', 'asc')->get();
        $pengurus = YayasanPengurus::where('status_aktif', 'aktif')
                                  ->orderBy('urutan', 'asc')
                                  ->get();
        $pendiri = YayasanPendiri::orderBy('urutan', 'asc')->get();
        $pencapaian = YayasanPencapaian::orderBy('urutan', 'asc')->get();
        $dokumentasi = YayasanDokumentasi::orderBy('tanggal', 'desc')
                                        ->take(6)
                                        ->get();
        $background = DB::table('header_backgrounds')
            ->where('page', 'tentang')
            ->where('is_active', 1)
            ->select('image_path', 'title', 'subtitle', 'font_size', 'font_size_subtitle')
            ->first();
        // Data yang akan dikirim ke view
        $data = [
            'title' => 'Tentang Kami - ' . ($profil->nama_yayasan ?? 'Yayasan Ar-Royyan Kalimulya'),
            'breadcrumb' => [
                ['name' => 'Beranda', 'url' => route('#')],
                ['name' => 'Tentang Kami', 'url' => route('tentang'), 'active' => true]
            ],
            'profil' => $profil,
            'sejarah' => $sejarah,
            'misi' => $misi,
            'tujuan' => $tujuan,
            'strategi' => $strategi,
            'pengurus' => $pengurus,
            'pendiri' => $pendiri,
            'pencapaian' => $pencapaian,
            'dokumentasi' => $dokumentasi,
            'active_page' => 'tentang',
            'background' => $background
        ];

        return view('isi.tentang', $data);
    }

    /**
     * API untuk mendapatkan data sejarah (digunakan untuk infinite scroll/lazy load)
     */
    public function getSejarah(Request $request)
    {
        $offset = $request->input('offset', 0);
        $limit = $request->input('limit', 3);

        $sejarah = YayasanSejarah::orderBy('urutan', 'asc')
                                ->offset($offset)
                                ->limit($limit)
                                ->get();

        return response()->json($sejarah);
    }

    /**
     * API untuk mendapatkan data dokumentasi
     */
    public function getDokumentasi(Request $request)
    {
        $dokumentasi = YayasanDokumentasi::orderBy('tanggal', 'desc')
                                        ->paginate(12);

        return response()->json($dokumentasi);
    }
}