<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TkitController extends Controller
{
    public function index()
    {
        $tentang = DB::table('tentang_tkit')->orderBy('urutan')->get();
        
        $fasilitas = DB::table('fasilitas')
            ->whereNull('id_program')
            ->orWhere('id_program', 2) 
            ->orderBy('urutan')
            ->get();

        $background = DB::table('header_backgrounds')
            ->where('page', 'tkit')
            ->where('is_active', 1)
            ->select('image_path', 'title', 'subtitle', 'font_size', 'font_size_subtitle')
            ->first();

        $galeri = DB::table('galeri')
            ->where('id_program', 2) // KBIT gallery items
            ->orderBy('tanggal_upload', 'desc')
            ->get();

        $location = DB::table('locations')
            ->where('id_program', 2) // 1 = SDIT
            ->first();

        return view('isi.tkit', [
            'tentang' => $tentang,
            'fasilitas' => $fasilitas,
            'background' => $background,
            'location' => $location,
            'galeri' => $galeri
        ]);
    }
}