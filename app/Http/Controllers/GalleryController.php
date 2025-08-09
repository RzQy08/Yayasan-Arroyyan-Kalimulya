<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::with(['program', 'fotos'])
            ->orderBy('tanggal_upload', 'desc')
            ->paginate(12);
            
        $programs = Program::all();

       $background = DB::table('header_backgrounds')
            ->where('page', 'galeri')
            ->where('is_active', 1)
            ->select('image_path', 'title', 'subtitle', 'font_size', 'font_size_subtitle')
            ->first();

        return view('isi.gallery', compact('galleries', 'programs', 'background'));
    }
}