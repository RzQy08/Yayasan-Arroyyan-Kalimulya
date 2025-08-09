<?php

namespace App\Http\Controllers;

use App\Models\FormulirGelombang;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the schedules.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = FormulirGelombang::with(['program', 'detailBiaya', 'calonSiswa']);

        // Apply program filter
        if ($program = $request->input('program')) {
            $query->where('id_program', $program);
        }

        // Apply date filter
        if ($date = $request->input('date')) {
            $query->whereNotNull('tanggal_mulai')
                  ->whereNotNull('tanggal_selesai')
                  ->whereDate('tanggal_mulai', '<=', $date)
                  ->whereDate('tanggal_selesai', '>=', $date);
        }

        $schedules = $query->paginate(10)->appends($request->query());
        $programs = Program::all();

        return view('content.jadwal', compact('schedules', 'programs'));
    }

    /**
     * Show the form for creating a new schedule.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $programs = Program::all();
        return view('content.jadwal.create', compact('programs'));
    }

    /**
     * Store a newly created schedule in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_program' => 'required|exists:program,id_program',
            'gelombang' => 'required|string|max:50',
            'harga_formulir' => 'required|numeric|min:0',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'keterangan' => 'nullable|string',
            'detail_biaya' => 'array',
            'detail_biaya.*.nama_biaya' => 'required|string|max:100',
            'detail_biaya.*.nominal' => 'required|numeric|min:0',
            'detail_biaya.*.keterangan' => 'nullable|string',
        ]);

        $schedule = FormulirGelombang::create([
            'id_program' => $validated['id_program'],
            'gelombang' => $validated['gelombang'],
            'harga_formulir' => $validated['harga_formulir'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'keterangan' => $validated['keterangan'],
        ]);

        if (!empty($validated['detail_biaya'])) {
            foreach ($validated['detail_biaya'] as $biaya) {
                $schedule->detailBiaya()->create([
                    'nama_biaya' => $biaya['nama_biaya'],
                    'nominal' => $biaya['nominal'],
                    'keterangan' => $biaya['keterangan'],
                ]);
            }
        }

        return redirect()->route('content.jadwal')->with('success', 'Jadwal berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified schedule.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $schedule = FormulirGelombang::with(['detailBiaya', 'calonSiswa'])->findOrFail($id);
        $programs = Program::all();
        return view('content.jadwal.edit', compact('schedule', 'programs'));
    }

    /**
     * Update the specified schedule in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $schedule = FormulirGelombang::findOrFail($id);

        $validated = $request->validate([
            'id_program' => 'required|exists:program,id_program',
            'gelombang' => 'required|string|max:50',
            'harga_formulir' => 'required|numeric|min:0',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'keterangan' => 'nullable|string',
            'detail_biaya' => 'array',
            'detail_biaya.*.nama_biaya' => 'required|string|max:100',
            'detail_biaya.*.nominal' => 'required|numeric|min:0',
            'detail_biaya.*.keterangan' => 'nullable|string',
        ]);

        $schedule->update([
            'id_program' => $validated['id_program'],
            'gelombang' => $validated['gelombang'],
            'harga_formulir' => $validated['harga_formulir'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'keterangan' => $validated['keterangan'],
        ]);

        $schedule->detailBiaya()->delete();
        if (!empty($validated['detail_biaya'])) {
            foreach ($validated['detail_biaya'] as $biaya) {
                $schedule->detailBiaya()->create([
                    'nama_biaya' => $biaya['nama_biaya'],
                    'nominal' => $biaya['nominal'],
                    'keterangan' => $biaya['keterangan'],
                ]);
            }
        }

        return redirect()->route('content.jadwal')->with('success', 'Jadwal berhasil diperbarui');
    }

    /**
     * Remove the specified schedule from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $schedule = FormulirGelombang::with('calonSiswa')->findOrFail($id);

        // Prevent deletion if there are associated calonSiswa
        if ($schedule->calonSiswa()->count() > 0) {
            return redirect()->route('content.jadwal')->with('error', 'Jadwal tidak dapat dihapus karena memiliki pendaftar.');
        }

        $schedule->detailBiaya()->delete();
        $schedule->delete();

        return redirect()->route('content.jadwal')->with('success', 'Jadwal berhasil dihapus');
    }

    /**
     * Export schedules to CSV.
     *
     * @return \Illuminate\Http\Response
     */
    public function export()
    {
        $schedules = FormulirGelombang::with(['program', 'detailBiaya', 'calonSiswa'])->get();
        $filename = 'jadwal_' . date('YmdHis') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $output = fopen('php://output', 'w');
        fputcsv($output, ['Gelombang', 'Program', 'Harga Formulir', 'Tanggal Mulai', 'Tanggal Selesai', 'Status', 'Pendaftar', 'Biaya Detail']);

        foreach ($schedules as $schedule) {
            $biayaDetail = $schedule->detailBiaya->map(function ($biaya) {
                return "{$biaya->nama_biaya}: Rp " . number_format($biaya->nominal, 0, ',', '.');
            })->implode('; ');

            $status = ($schedule->tanggal_mulai && $schedule->tanggal_selesai)
                ? (now()->between($schedule->tanggal_mulai, $schedule->tanggal_selesai) ? 'Aktif' : (now()->lt($schedule->tanggal_mulai) ? 'Akan Datang' : 'Selesai'))
                : 'Tidak Valid';

            fputcsv($output, [
                $schedule->gelombang,
                $schedule->program ? $schedule->nama_program : 'N/A',
                'Rp ' . number_format($schedule->harga_formulir, 0, ',', '.'),
                $schedule->tanggal_mulai ? $schedule->tanggal_mulai->format('d M Y') : 'N/A',
                $schedule->tanggal_selesai ? $schedule->tanggal_selesai->format('d M Y') : 'N/A',
                $status,
                $schedule->calonSiswa->count(),
                $biayaDetail,
            ]);
        }

        fclose($output);
        return Response::make('', 200, $headers);
    }
}