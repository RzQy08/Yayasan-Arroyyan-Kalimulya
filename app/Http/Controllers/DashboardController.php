<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CalonSiswa;
use App\Models\FormulirGelombang;
use App\Models\Register;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung total pendaftar
        $totalPendaftar = CalonSiswa::count();
        
        // Hitung pendaftar baru (misalnya dalam 7 hari terakhir)
        $pendaftarBaru = CalonSiswa::where('created_at', '>=', now()->subDays(7))->count();
        
        // Hitung yang sudah terverifikasi (contoh: status tertentu)
        $terverifikasi = Register::where('jenis_pendaftaran', '!=', 'Menunggu')->count();
        
        // Hitung yang masih menunggu
        $menunggu = Register::where('jenis_pendaftaran', 'Menunggu')->count();
        
        // Ambil pendaftaran terbaru
        $recentRegistrations = CalonSiswa::with(['register', 'gelombang.program'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        // Data untuk chart (contoh: pendaftar per jenjang)
        $pendaftarPerJenjang = CalonSiswa::select('jenjang', \DB::raw('count(*) as total'))
            ->groupBy('jenjang')
            ->get()
            ->pluck('total', 'jenjang');

        return view('content.dashboard', [
            'totalPendaftar' => $totalPendaftar,
            'pendaftarBaru' => $pendaftarBaru,
            'terverifikasi' => $terverifikasi,
            'menunggu' => $menunggu,
            'recentRegistrations' => $recentRegistrations,
            'pendaftarPerJenjang' => $pendaftarPerJenjang,
        ]);
    }
}