<?php

namespace App\Http\Controllers;

use App\Models\Statistic;
use App\Models\Feature;
use App\Models\Announcement;
use App\Models\Program;
use App\Models\FormulirGelombang;
use App\Models\FormulirDetailBiaya;
use App\Models\YayasanMessage;
use App\Models\Berita;
use App\Models\Gallery;
use App\Models\GaleriBerita;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $announcements = Announcement::latest()->take(6)->get();
        $features = Feature::all();
        $statistics = Statistic::all();
        $galleries = Gallery::with('program')
            ->orderBy('tanggal_upload', 'desc')
            ->take(6)
            ->get();
            
        $programs = Program::all();
        
        // Fetch Berita with program, ordered by latest publication date
        $berita = Berita::with('program')
            ->orderBy('tanggal_publikasi', 'desc')
            ->take(6)
            ->get();
            
        // Fetch header_backgrounds with new columns for the Blade view
        $background = DB::table('header_backgrounds')
            ->where('page', 'beranda')
            ->where('is_active', 1)
            ->select('image_path', 'title', 'subtitle', 'font_size', 'font_size_subtitle')
            ->first();
            
        // Fetch YayasanMessage with proper image path
        $yayasanMessages = YayasanMessage::select(
            'id', 
            'name', 
            'position', 
            'message',
            'image_path',
            'order_number'
        )
            ->orderBy('order_number')
            ->get()
            ->map(function ($item) {
                $item->image_path = $item->image_path ? asset('storage/' . $item->image_path) : null;
                return $item;
            });

        return view('isi.index', compact(
            'statistics', 
            'features', 
            'announcements', 
            'background', 
            'galleries', 
            'programs', 
            'yayasanMessages', 
            'berita'
        ));
    }

    public function ppdbindex()
    {
        $programs = Program::query()
            ->when(Schema::hasColumn('program', 'status_aktif'), function($query) {
                $query->where('status_aktif', true);
            })
            ->get();

        $gelombang = FormulirGelombang::with(['detailBiaya', 'program'])
            ->where(function($query) {
                $query->where('tanggal_mulai', '<=', now())
                    ->where('tanggal_selesai', '>=', now())
                    ->orWhere('keterangan', 'like', '%Belum diisi%');
            })
            ->get();

        $pricingData = FormulirDetailBiaya::all();
        
        return view('ppdb.index', compact('programs', 'gelombang', 'pricingData'));
    }
}