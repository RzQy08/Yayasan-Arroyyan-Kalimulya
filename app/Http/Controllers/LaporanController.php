<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\FormulirGelombang;
use App\Models\CalonSiswa;
use App\Models\Report;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $programId = $request->query('program');
        $period = $request->query('period');
        $search = $request->query('search');

        // Fetch programs for filter
        $programs = Program::all();

        // Build query for registrants
        $query = CalonSiswa::query();
        if ($programId) {
            $query->whereHas('formulirGelombang', function ($q) use ($programId) {
                $q->where('id_program', $programId);
            });
        }
        if ($period) {
            $yearMonth = explode('-', $period);
            $query->whereYear('created_at', $yearMonth[0])
                  ->whereMonth('created_at', $yearMonth[1]);
        }

        // Calculate report metrics
        $totalRegistrants = $query->count();
        $acceptedRegistrants = $query->clone()->where('status', 'accepted')->count();
        $rejectedRegistrants = $query->clone()->where('status', 'rejected')->count();

        // Fetch reports from database
        $reports = Report::query()
            ->when($search, fn($q, $search) => $q->where('name', 'like', "%{$search}%"))
            ->paginate(10);

        return view('content.laporan', compact('programs', 'totalRegistrants', 'acceptedRegistrants', 'rejectedRegistrants', 'reports'));
    }

    public function export(Request $request)
    {
        $type = $request->query('type', 'all');
        $programId = $request->query('program');
        $period = $request->query('period');

        $query = CalonSiswa::with(['formulirGelombang.program']);
        if ($programId) {
            $query->whereHas('formulirGelombang', function ($q) use ($programId) {
                $q->where('id_program', $programId);
            });
        }
        if ($period) {
            $yearMonth = explode('-', $period);
            $query->whereYear('created_at', $yearMonth[0])
                  ->whereMonth('created_at', $yearMonth[1]);
        }

        if ($type !== 'all') {
            $query->where('status', $type);
        }

        $data = $query->get()->map(function ($registrant) {
            return [
                'Nomor Pendaftaran' => $registrant->nomor_pendaftaran ?? 'N/A',
                'Nama' => $registrant->nama_lengkap ?? 'N/A',
                'Program' => $registrant->formulirGelombang->program->nama_program ?? 'N/A',
                'Status' => $registrant->status ?? 'pending',
                'Tanggal Daftar' => $registrant->created_at->format('d M Y'),
            ];
        });

        // Generate CSV
        $filename = 'laporan_ppdb_' . $type . '_' . now()->format('Ymd_His') . '.csv';
        $handle = fopen('php://output', 'w');
        fputcsv($handle, ['Nomor Pendaftaran', 'Nama', 'Program', 'Status', 'Tanggal Daftar']);
        foreach ($data as $row) {
            fputcsv($handle, $row);
        }
        fclose($handle);

        return response()->stream(
            function () {},
            200,
            [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]
        );
    }

    public function download($id)
    {
        $report = Report::findOrFail($id);
        $filePath = storage_path('app/public/' . $report->file_path);
        if (file_exists($filePath)) {
            return response()->download($filePath, 'laporan_' . $id . '.pdf');
        }
        return redirect()->route('content.laporan')->with('error', 'File laporan tidak ditemukan.');
    }
}