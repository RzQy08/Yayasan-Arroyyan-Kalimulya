<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class BeritaController extends Controller
{
    /**
     * Display a listing of the berita.
     */
    public function index()
    {
        $berita = Berita::with('program')
        ->orderBy('tanggal_publikasi', 'desc')
        ->paginate(12);
        
        $programs = Program::all();

        $background = DB::table('header_backgrounds')
            ->where('page', 'berita')
            ->where('is_active', 1)
            ->select('image_path', 'title', 'subtitle', 'font_size', 'font_size_subtitle')
            ->first();
        
        return view('isi.berita', compact('berita', 'programs', 'background'));
    }
}