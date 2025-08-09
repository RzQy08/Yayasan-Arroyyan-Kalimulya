<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class KbitController extends Controller
{
    public function index()
    {
        $tentang = DB::table('tentang_kbit')
        ->orderBy('urutan', 'asc')
        ->get();

        $fasilitas = DB::table('fasilitas')
        ->where('id_program', 3) // KBIT facilities
        ->orWhereNull('id_program') // General facilities
        ->orderBy('urutan', 'asc')
        ->get();

        $galeri = DB::table('galeri')
            ->where('id_program', 3) // KBIT gallery items
            ->orderBy('tanggal_upload', 'desc')
            ->get();
        
        $location = DB::table('locations')
            ->where('id_program', 2) // 1 = SDIT
            ->first();

        $background = DB::table('header_backgrounds')
            ->where('page', 'kbit')
            ->where('is_active', 1)
            ->select('image_path', 'title', 'subtitle', 'font_size', 'font_size_subtitle')
            ->first();

        return view('isi.kbit', compact('fasilitas', 'galeri' , 'tentang' , 'location', 'background'));
    }
}