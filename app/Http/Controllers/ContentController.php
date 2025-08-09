<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ContentController extends Controller
{
    /**
     * Display a listing of the pendaftar.
     *
     * @return \Illuminate\Http\Response
     */
    public function pendaftar(Request $request)
    {
        $query = Pendaftar::query();

        // Apply search filter
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', '%' . $search . '%')
                  ->orWhere('nomor_pendaftaran', 'like', '%' . $search . '%');
            });
        }

        // Apply jenjang filter
        if ($jenjang = $request->input('jenjang')) {
            $query->where('jenjang', $jenjang);
        }

        // Apply status filter
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Apply date filter
        if ($date = $request->input('date')) {
            $query->whereDate('created_at', $date);
        }

        $pendaftars = $query->paginate(10)->appends($request->query());

        return view('content.pendaftar', compact('pendaftars'));
    }

    /**
     * Display the specified pendaftar.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $pendaftar = Pendaftar::findOrFail($id);
        return view('content.pendaftar.show', compact('pendaftar'));
    }

    /**
     * Show the form for editing the specified pendaftar.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $pendaftar = Pendaftar::findOrFail($id);
        return view('content.pendaftar.edit', compact('pendaftar'));
    }

    /**
     * Update the specified pendaftar in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $pendaftar = Pendaftar::findOrFail($id);
        
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'jenjang' => 'required|in:SD,SMP,SMA',
            'asal_sekolah' => 'required|string|max:255',
            'status' => 'required|in:menunggu,disetujui,ditolak',
        ]);

        $pendaftar->update($validated);

        return redirect()->route('content.pendaftar')->with('success', 'Data pendaftar berhasil diperbarui');
    }

    /**
     * Remove the specified pendaftar from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $pendaftar = Pendaftar::findOrFail($id);
        $pendaftar->delete();

        return redirect()->route('content.pendaftar')->with('success', 'Data pendaftar berhasil dihapus');
    }

    /**
     * Export pendaftar data to CSV.
     *
     * @return \Illuminate\Http\Response
     */
    public function export()
    {
        $pendaftars = Pendaftar::all();
        $filename = 'pendaftar_' . date('YmdHis') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $output = fopen('php://output', 'w');
        fputcsv($output, ['No. Pendaftaran', 'Nama Siswa', 'Jenjang', 'Asal Sekolah', 'Tanggal Daftar', 'Status']);

        foreach ($pendaftars as $pendaftar) {
            fputcsv($output, [
                $pendaftar->nomor_pendaftaran,
                $pendaftar->nama_lengkap,
                $pendaftar->jenjang,
                $pendaftar->asal_sekolah ?? 'N/A',
                $pendaftar->created_at->format('d M Y'),
                ucfirst($pendaftar->status ?? 'Menunggu'),
            ]);
        }

        fclose($output);
        return Response::make('', 200, $headers);
    }
}