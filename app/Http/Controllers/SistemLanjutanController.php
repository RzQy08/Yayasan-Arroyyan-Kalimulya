<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SistemLanjutanController extends Controller
{
    public function index()
    {
        $structures = DB::table('organization_structure')
            ->where('active', 1)
            ->orderBy('order', 'asc')
            ->get();
        return view('content.sistemlanjutan', compact('structures'));
    }

    public function create()
    {
        return view('content.sistem.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'position' => 'required|string|max:100',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'badge_label' => 'nullable|string|max:50',
            'badge_color' => 'nullable|string|max:50',
            'signature_text' => 'nullable|string|max:100',
            'card_type' => 'required|in:wide,small',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->only([
            'position',
            'name',
            'description',
            'badge_label',
            'badge_color',
            'signature_text',
            'card_type',
            'active'
        ]);
        $maxOrder = DB::table('organization_structure')->max('order') ?? 0;
        $data['order'] = $maxOrder + 1;
        $data['created_at'] = now();
        $data['updated_at'] = now();
        $data['foto'] = null;

        // Insert record to get ID
        $id = DB::table('organization_structure')->insertGetId($data);

        // Handle photo upload
        if ($request->hasFile('foto')) {
            $badgeLabel = $data['badge_label'] ?? Str::slug($data['position']);
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $folder = 'organisasi/' . $badgeLabel . '_' . $id;
            $path = $file->storeAs($folder, $filename, 'public');
            
            // Update foto path
            DB::table('organization_structure')
                ->where('id', $id)
                ->update(['foto' => $path, 'updated_at' => now()]);
        }

        return redirect()->route('content.sistemlanjutan')->with('success', 'Data pengurus berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $structure = DB::table('organization_structure')->where('id', $id)->first();
        if (!$structure) {
            abort(404, 'Data tidak ditemukan.');
        }
        return view('content.sistem.edit', compact('structure'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'position' => 'required|string|max:100',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'badge_label' => 'nullable|string|max:50',
            'badge_color' => 'nullable|string|max:50',
            'signature_text' => 'nullable|string|max:100',
            'card_type' => 'required|in:wide,small',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $structure = DB::table('organization_structure')->where('id', $id)->first();
        if (!$structure) {
            abort(404, 'Data tidak ditemukan.');
        }

        // Filter out _token and _method, include only valid fields
        $data = $request->only([
            'position',
            'name',
            'description',
            'badge_label',
            'badge_color',
            'signature_text',
            'card_type',
            'active'
        ]);
        $data['updated_at'] = now();

        // Handle photo upload
        if ($request->hasFile('foto')) {
            // Delete old image and folder if exists
            if ($structure->foto) {
                $oldFolder = dirname($structure->foto);
                Storage::disk('public')->deleteDirectory($oldFolder);
            }

            $badgeLabel = $data['badge_label'] ?? Str::slug($data['position']);
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $folder = 'organisasi/' . $badgeLabel . '_' . $id;
            $path = $file->storeAs($folder, $filename, 'public');
            $data['foto'] = $path;
        } else {
            $data['foto'] = $structure->foto; // Retain existing photo if no new upload
        }

        DB::table('organization_structure')
            ->where('id', $id)
            ->update($data);

        return redirect()->route('content.sistemlanjutan')->with('success', 'Data pengurus berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $structure = DB::table('organization_structure')->where('id', $id)->first();
        if (!$structure) {
            abort(404, 'Data tidak ditemukan.');
        }

        // Delete associated image and folder
        if ($structure->foto) {
            $folder = dirname($structure->foto);
            Storage::disk('public')->deleteDirectory($folder);
        }

        DB::table('organization_structure')->where('id', $id)->delete();

        // Reorder remaining records
        $this->reorderStructures();

        return redirect()->route('content.sistemlanjutan')->with('success', 'Data pengurus berhasil dihapus.');
    }

    public function changeCardType(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'card_type' => 'required|in:wide,small',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 400);
        }

        $structure = DB::table('organization_structure')->where('id', $id)->first();
        if (!$structure) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan.'], 404);
        }

        DB::table('organization_structure')
            ->where('id', $id)
            ->update([
                'card_type' => $request->card_type,
                'updated_at' => now()
            ]);

        return response()->json(['success' => true, 'message' => 'Tipe card berhasil diubah.']);
    }

    public function updateOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order' => 'required|array',
            'order.*' => 'required|integer|exists:organization_structure,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 400);
        }

        $orderData = $request->input('order');
        $existingIds = DB::table('organization_structure')->pluck('id')->toArray();

        // Validate that all provided IDs exist
        if (array_diff($orderData, $existingIds)) {
            return response()->json(['success' => false, 'message' => 'Invalid structure IDs provided.'], 400);
        }

        // Update order for each ID
        DB::beginTransaction();
        try {
            foreach ($orderData as $index => $id) {
                DB::table('organization_structure')
                    ->where('id', $id)
                    ->update(['order' => $index + 1, 'updated_at' => now()]);
            }
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Urutan card berhasil diperbarui.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal memperbarui urutan: ' . $e->getMessage()], 500);
        }
    }

    protected function reorderStructures()
    {
        $structures = DB::table('organization_structure')
            ->orderBy('order', 'asc')
            ->get();

        DB::beginTransaction();
        try {
            foreach ($structures as $index => $structure) {
                DB::table('organization_structure')
                    ->where('id', $structure->id)
                    ->update(['order' => $index + 1, 'updated_at' => now()]);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}