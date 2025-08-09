<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RtaController extends Controller
{
    public function index()
    {
        // Fetch about section data from tentang_tpq table
        $tentang = DB::table('tentang_rta')
            ->orderBy('id', 'asc')
            ->get();

        // Fetch facilities data
         $fasilitas = DB::table('fasilitas')
            ->whereNull('id_program')
            ->orWhere('id_program', 5) // 1 = SDIT
            ->orderBy('urutan')
            ->get();

        // Fetch gallery items
        $galeri = DB::table('galeri')
            ->where('id_program', 5) // Assuming id_program = 2 for TPQ
            ->orderBy('tanggal_upload', 'desc')
            ->get();

        // Fetch location data
        $location = DB::table('locations')
            ->where('id_program', 5) // Assuming id_program = 2 for TPQ
            ->first();

        // Fetch background image
        $background = DB::table('header_backgrounds')
            ->where('page', 'rta')
            ->where('is_active', 1)
            ->select('image_path', 'title', 'subtitle', 'font_size', 'font_size_subtitle')
            ->first();

        return view('isi.rta', compact('tentang', 'fasilitas', 'galeri', 'location', 'background'));
    }
}