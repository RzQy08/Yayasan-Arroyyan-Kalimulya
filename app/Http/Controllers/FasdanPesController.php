<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\YayasanMessage;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Exception;

class FasdanPesController extends Controller
{
    /**
     * Display a listing of facilities and messages.
     */
    public function index()
    {
        try {
            $fasilitas = Fasilitas::with('program')->orderBy('urutan')->get();
            $messages = YayasanMessage::orderBy('order_number')->get();
            $programs = Program::all();

            return view('content.fasilitasdanpesan', compact('fasilitas', 'messages', 'programs'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal memuat data: ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created facility.
     */
    public function storeFasilitas(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'icon' => 'nullable|string|max:50',
            'id_program' => 'nullable|exists:program,id_program',
            'urutan' => 'required|integer|min:0',
        ]);

        try {
            $fasilitas = new Fasilitas();
            $fasilitas->nama = $request->nama;
            $fasilitas->deskripsi = $request->deskripsi;
            $fasilitas->icon = $request->icon;
            $fasilitas->id_program = $request->id_program;
            $fasilitas->urutan = $request->urutan;
            $fasilitas->save(); // Save first to get ID

            if ($request->hasFile('gambar')) {
                $programFolder = $fasilitas->id_program ? strtolower($fasilitas->program->nama_program ?? 'umum') : 'umum';
                $uniqueCode = Str::random(8);
                $folderName = "{$uniqueCode}-{$fasilitas->id}";
                $fileName = $request->file('gambar')->getClientOriginalName();
                $path = $request->file('gambar')->storeAs(
                    "fasilitas/{$programFolder}/{$folderName}",
                    $fileName,
                    'public'
                );
                $fasilitas->gambar = "fasilitas/{$programFolder}/{$folderName}/{$fileName}";
                $fasilitas->save();
            }

            return redirect()->route('content.fasilitasdanpesan')->with('success', 'Fasilitas berhasil ditambahkan.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan fasilitas: ' . $e->getMessage());
        }
    }

    /**
     * Update an existing facility.
     */
    public function updateFasilitas(Request $request, $id)
    {
        try {
            $fasilitas = Fasilitas::findOrFail($id);

            $request->validate([
                'nama' => 'required|string|max:255',
                'deskripsi' => 'nullable|string',
                'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'icon' => 'nullable|string|max:50',
                'id_program' => 'nullable|exists:program,id_program',
                'urutan' => 'required|integer|min:0',
            ]);

            if ($request->hasFile('gambar') && $fasilitas->gambar && Storage::disk('public')->exists($fasilitas->gambar)) {
                $folderPath = dirname($fasilitas->gambar);
                Storage::disk('public')->deleteDirectory($folderPath);
            }

            $fasilitas->nama = $request->nama;
            $fasilitas->deskripsi = $request->deskripsi;
            $fasilitas->icon = $request->icon;
            $fasilitas->id_program = $request->id_program;
            $fasilitas->urutan = $request->urutan;

            if ($request->hasFile('gambar')) {
                $programFolder = $fasilitas->id_program ? strtolower($fasilitas->program->nama_program ?? 'umum') : 'umum';
                $uniqueCode = Str::random(8);
                $folderName = "{$uniqueCode}-{$fasilitas->id}";
                $fileName = $request->file('gambar')->getClientOriginalName();
                $path = $request->file('gambar')->storeAs(
                    "fasilitas/{$programFolder}/{$folderName}",
                    $fileName,
                    'public'
                );
                $fasilitas->gambar = "fasilitas/{$programFolder}/{$folderName}/{$fileName}";
            }

            $fasilitas->save();

            return redirect()->route('content.fasilitasdanpesan')->with('success', 'Fasilitas berhasil diperbarui.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui fasilitas: ' . $e->getMessage());
        }
    }

    /**
     * Delete a facility.
     */
    public function destroyFasilitas($id)
    {
        try {
            $fasilitas = Fasilitas::findOrFail($id);

            if ($fasilitas->gambar && Storage::disk('public')->exists($fasilitas->gambar)) {
                $folderPath = dirname($fasilitas->gambar);
                Storage::disk('public')->deleteDirectory($folderPath);
            }

            $fasilitas->delete();

            return redirect()->route('content.fasilitasdanpesan')->with('success', 'Fasilitas berhasil dihapus.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus fasilitas: ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created yayasan message.
     */
    public function storeMessage(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'message' => 'required|string',
            'image_path' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'order_number' => 'required|integer|min:0',
        ]);

        try {
            $message = new YayasanMessage();
            $message->name = $request->name;
            $message->position = $request->position;
            $message->message = $request->message;
            $message->order_number = $request->order_number;
            $message->save(); // Save first to get ID

            if ($request->hasFile('image_path')) {
                $uniqueCode = Str::random(8);
                $folderName = "{$uniqueCode}-{$message->id}";
                $fileName = $request->file('image_path')->getClientOriginalName();
                $path = $request->file('image_path')->storeAs(
                    "pesan/{$folderName}",
                    $fileName,
                    'public'
                );
                $message->image_path = "pesan/{$folderName}/{$fileName}";
                $message->save();
            }

            return redirect()->route('content.fasilitasdanpesan')->with('success', 'Pesan yayasan berhasil ditambahkan.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan pesan: ' . $e->getMessage());
        }
    }

    /**
     * Update an existing yayasan message.
     */
    public function updateMessage(Request $request, $id)
    {
        try {
            $message = YayasanMessage::findOrFail($id);

            $request->validate([
                'name' => 'required|string|max:255',
                'position' => 'required|string|max:255',
                'message' => 'required|string',
                'image_path' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'order_number' => 'required|integer|min:0',
            ]);

            if ($request->hasFile('image_path') && $message->image_path && Storage::disk('public')->exists($message->image_path)) {
                $folderPath = dirname($message->image_path);
                Storage::disk('public')->deleteDirectory($folderPath);
            }

            $message->name = $request->name;
            $message->position = $request->position;
            $message->message = $request->message;
            $message->order_number = $request->order_number;

            if ($request->hasFile('image_path')) {
                $uniqueCode = Str::random(8);
                $folderName = "{$uniqueCode}-{$message->id}";
                $fileName = $request->file('image_path')->getClientOriginalName();
                $path = $request->file('image_path')->storeAs(
                    "pesan/{$folderName}",
                    $fileName,
                    'public'
                );
                $message->image_path = "pesan/{$folderName}/{$fileName}";
            }

            $message->save();

            return redirect()->route('content.fasilitasdanpesan')->with('success', 'Pesan yayasan berhasil diperbarui.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui pesan: ' . $e->getMessage());
        }
    }

    /**
     * Delete a yayasan message.
     */
    public function destroyMessage($id)
    {
        try {
            $message = YayasanMessage::findOrFail($id);

            if ($message->image_path && Storage::disk('public')->exists($message->image_path)) {
                $folderPath = dirname($message->image_path);
                Storage::disk('public')->deleteDirectory($folderPath);
            }

            $message->delete();

            return redirect()->route('content.fasilitasdanpesan')->with('success', 'Pesan yayasan berhasil dihapus.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus pesan: ' . $e->getMessage());
        }
    }

    /**
     * Get facility data for edit modal.
     */
    public function getFasilitas($id)
    {
        try {
            $fasilitas = Fasilitas::findOrFail($id);
            return response()->json($fasilitas);
        } catch (Exception $e) {
            return response()->json(['error' => 'Fasilitas tidak ditemukan'], 404);
        }
    }

    /**
     * Get message data for edit modal.
     */
    public function getMessage($id)
    {
        try {
            $message = YayasanMessage::findOrFail($id);
            return response()->json($message);
        } catch (Exception $e) {
            return response()->json(['error' => 'Pesan tidak ditemukan'], 404);
        }
    }
}