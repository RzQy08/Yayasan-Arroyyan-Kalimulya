<?php

namespace App\Http\Controllers;

use App\Models\Navbar;
use App\Models\NavbarItem;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class NavigationController extends Controller
{
    // Display navigation settings
    public function index()
    {
        $navbar = Navbar::first();
        $menuItems = NavbarItem::with(['parent', 'program', 'children'])
            ->whereNull('parent_id')
            ->orderBy('order')
            ->get();
        $programs = Program::all();

        return view('content.navigasi', compact('navbar', 'menuItems', 'programs'));
    }

    // Update brand settings
    public function updateBrand(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'brand_title' => 'required|string|max:255',
            'brand_subtitle' => 'nullable|string|max:255',
            'brand_logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'ppdb_button_active' => 'required|in:active,inactive',
            'ppdb_button_text' => 'required|string|max:50',
            'ppdb_button_link' => 'required|string|max:255',
        ], [
            'brand_title.required' => 'Judul brand wajib diisi.',
            'brand_title.max' => 'Judul brand tidak boleh lebih dari 255 karakter.',
            'brand_subtitle.max' => 'Subjudul brand tidak boleh lebih dari 255 karakter.',
            'brand_logo.image' => 'File logo harus berupa gambar.',
            'brand_logo.mimes' => 'Logo harus berformat JPEG, PNG, atau JPG.',
            'brand_logo.max' => 'Ukuran logo tidak boleh lebih dari 2MB.',
            'ppdb_button_active.required' => 'Status tombol PPDB wajib dipilih.',
            'ppdb_button_active.in' => 'Status tombol PPDB harus aktif atau tidak aktif.',
            'ppdb_button_text.required' => 'Teks tombol PPDB wajib diisi.',
            'ppdb_button_text.max' => 'Teks tombol PPDB tidak boleh lebih dari 50 karakter.',
            'ppdb_button_link.required' => 'Link tombol PPDB wajib diisi.',
            'ppdb_button_link.max' => 'Link tombol PPDB tidak boleh lebih dari 255 karakter.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $navbar = Navbar::firstOrNew(['id' => 1]);

        if ($request->hasFile('brand_logo')) {
            // Delete old logo if exists
            $navbar->deleteLogo();

            // Store new logo
            $path = $request->file('brand_logo')->store('brand', 'public');
            $navbar->brand_logo = $path;
        }

        $navbar->fill($request->only([
            'brand_title',
            'brand_subtitle',
            'ppdb_button_active',
            'ppdb_button_text',
            'ppdb_button_link',
        ]))->save();

        return redirect()->route('content.navigasi')->with('success', 'Pengaturan brand berhasil diperbarui.');
    }

    // Create a new menu item
    public function createMenuItem(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:100',
            'link' => 'required_if:is_dropdown,0|string|max:255|nullable',
            'parent_id' => 'nullable|exists:navbar_items,id',
            'is_dropdown' => 'required|boolean',
            'order' => 'required|integer|min:0',
            'is_active' => 'required|boolean',
        ], [
            'title.required' => 'Judul menu wajib diisi.',
            'title.max' => 'Judul menu tidak boleh lebih dari 100 karakter.',
            'link.required_if' => 'Link wajib diisi jika bukan menu dropdown.',
            'link.max' => 'Link tidak boleh lebih dari 255 karakter.',
            'parent_id.exists' => 'Menu parent tidak valid.',
            'is_dropdown.required' => 'Status dropdown wajib dipilih.',
            'is_dropdown.boolean' => 'Status dropdown harus Ya atau Tidak.',
            'order.required' => 'Urutan wajib diisi.',
            'order.integer' => 'Urutan harus berupa angka.',
            'order.min' => 'Urutan tidak boleh kurang dari 0.',
            'is_active.required' => 'Status aktif wajib dipilih.',
            'is_active.boolean' => 'Status aktif harus Ya atau Tidak.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        NavbarItem::create($request->all());

        return redirect()->route('content.navigasi')->with('success', 'Item menu berhasil ditambahkan.');
    }

    // Update a menu item
    public function updateMenuItem(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:100',
            'link' => 'required_if:is_dropdown,0|string|max:255|nullable',
            'parent_id' => 'nullable|exists:navbar_items,id',
            'is_dropdown' => 'required|boolean',
            'order' => 'required|integer|min:0',
            'is_active' => 'required|boolean',
        ], [
            'title.required' => 'Judul menu wajib diisi.',
            'title.max' => 'Judul menu tidak boleh lebih dari 100 karakter.',
            'link.required_if' => 'Link wajib diisi jika bukan menu dropdown.',
            'link.max' => 'Link tidak boleh lebih dari 255 karakter.',
            'parent_id.exists' => 'Menu parent tidak valid.',
            'is_dropdown.required' => 'Status dropdown wajib dipilih.',
            'is_dropdown.boolean' => 'Status dropdown harus Ya atau Tidak.',
            'order.required' => 'Urutan wajib diisi.',
            'order.integer' => 'Urutan harus berupa angka.',
            'order.min' => 'Urutan tidak boleh kurang dari 0.',
            'is_active.required' => 'Status aktif wajib dipilih.',
            'is_active.boolean' => 'Status aktif harus Ya atau Tidak.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $menuItem = NavbarItem::findOrFail($id);

        // Prevent self-referential parent_id
        if ($request->parent_id == $id) {
            return redirect()->back()->withErrors(['parent_id' => 'Item menu tidak dapat menjadi parent dari dirinya sendiri.'])->withInput();
        }

        $menuItem->update($request->all());

        return redirect()->route('content.navigasi')->with('success', 'Item menu berhasil diperbarui.');
    }

    // Delete a menu item
    public function deleteMenuItem($id)
    {
        $menuItem = NavbarItem::findOrFail($id);
        $menuItem->delete();

        return redirect()->route('content.navigasi')->with('success', 'Item menu berhasil dihapus.');
    }

    // Create a new program
    public function createProgram(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_program' => 'required|string|max:255',
        ], [
            'nama_program.required' => 'Nama program wajib diisi.',
            'nama_program.max' => 'Nama program tidak boleh lebih dari 255 karakter.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Program::create($request->all());

        return redirect()->route('content.navigasi')->with('success', 'Program berhasil ditambahkan.');
    }

    // Update a program
    public function updateProgram(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama_program' => 'required|string|max:255',
        ], [
            'nama_program.required' => 'Nama program wajib diisi.',
            'nama_program.max' => 'Nama program tidak boleh lebih dari 255 karakter.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $program = Program::findOrFail($id);
        $program->update($request->all());

        return redirect()->route('content.navigasi')->with('success', 'Program berhasil diperbarui.');
    }

    // Delete a program
    public function deleteProgram($id)
    {
        $program = Program::findOrFail($id);
        $program->delete();

        return redirect()->route('content.navigasi')->with('success', 'Program berhasil dihapus.');
    }
}