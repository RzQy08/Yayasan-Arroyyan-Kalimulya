<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SditController extends Controller
{
    public function index()
    {
        // Ambil data tentang SDIT
        $tentang = DB::table('tentang_sdit')->orderBy('urutan')->get();
        
        // Ambil data fasilitas (umum + khusus SDIT)
        $fasilitas = DB::table('fasilitas')
            ->whereNull('id_program')
            ->orWhere('id_program', 1) // 1 = SDIT
            ->orderBy('urutan')
            ->get();
            
        // Ambil data gallery
        $galeri = DB::table('galeri')
            ->where('id_program', 1)
            ->orderBy('tanggal_upload', 'desc')
            ->get();

        // Ambil data lokasi untuk SDIT
        $location = DB::table('locations')
            ->where('id_program', 1) // 1 = SDIT
            ->first();

        $background = DB::table('header_backgrounds')
            ->where('page', 'sdit')
            ->where('is_active', 1)
            ->select('image_path', 'title', 'subtitle', 'font_size', 'font_size_subtitle')
            ->first();

        return view('isi.sdit', compact('tentang', 'fasilitas', 'galeri', 'location', 'background'));
    }
}