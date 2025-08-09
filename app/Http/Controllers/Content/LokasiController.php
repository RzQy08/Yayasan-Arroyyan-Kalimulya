<?php

namespace App\Http\Controllers\Content;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LokasiController extends Controller
{
    /**
     * Display a listing of the locations.
     */
    public function index()
    {
        $locations = Location::with('program')->get();
        $programs = Program::all();
        return view('content.lokasimanajemen', compact('locations', 'programs'));
    }

    /**
     * Store a newly created location in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_program' => 'required|exists:program,id_program|unique:locations,id_program',
            'address' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ], [
            'id_program.required' => 'Program wajib dipilih.',
            'id_program.exists' => 'Program tidak valid.',
            'id_program.unique' => 'Program ini sudah memiliki alamat.',
            'address.required' => 'Alamat wajib diisi.',
            'address.max' => 'Alamat tidak boleh lebih dari 255 karakter.',
            'latitude.numeric' => 'Latitude harus berupa angka.',
            'latitude.between' => 'Latitude harus antara -90 dan 90.',
            'longitude.numeric' => 'Longitude harus berupa angka.',
            'longitude.between' => 'Longitude harus antara -180 dan 180.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('content.lokasi')
                            ->withErrors($validator)
                            ->withInput();
        }

        Location::create($request->only(['id_program', 'address', 'latitude', 'longitude']));

        return redirect()->route('content.lokasi')
                        ->with('success', 'Lokasi berhasil ditambahkan.');
    }

    /**
     * Update the specified location in storage.
     */
    public function update(Request $request, $id)
    {
        $location = Location::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'id_program' => 'required|exists:program,id_program|unique:locations,id_program,' . $id,
            'address' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ], [
            'id_program.required' => 'Program wajib dipilih.',
            'id_program.exists' => 'Program tidak valid.',
            'id_program.unique' => 'Program ini sudah memiliki alamat lain.',
            'address.required' => 'Alamat wajib diisi.',
            'address.max' => 'Alamat tidak boleh lebih dari 255 karakter.',
            'latitude.numeric' => 'Latitude harus berupa angka.',
            'latitude.between' => 'Latitude harus antara -90 dan 90.',
            'longitude.numeric' => 'Longitude harus berupa angka.',
            'longitude.between' => 'Longitude harus antara -180 dan 180.',
        ]);

        if ($validator->fails()) {
            return redirect()->route('content.lokasi')
                            ->withErrors($validator)
                            ->withInput();
        }

        $location->update($request->only(['id_program', 'address', 'latitude', 'longitude']));

        return redirect()->route('content.lokasi')
                        ->with('success', 'Lokasi berhasil diperbarui.');
    }

    /**
     * Remove the specified location from storage.
     */
    public function destroy($id)
    {
        $location = Location::findOrFail($id);
        $location->delete();

        return redirect()->route('content.lokasi')
                        ->with('success', 'Lokasi berhasil dihapus.');
    }
}