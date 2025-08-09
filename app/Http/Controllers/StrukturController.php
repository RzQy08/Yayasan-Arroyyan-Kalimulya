<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StrukturController extends Controller
{
    public function index()
    {
        $background = DB::table('header_backgrounds')
            ->where('page', 'struktur')
            ->where('is_active', 1)
            ->select('image_path', 'title', 'subtitle', 'font_size', 'font_size_subtitle')
            ->first();

        $structures = DB::table('organization_structure')
            ->where('active', 1)
            ->select('id', 'position', 'name', 'description', 'badge_label', 'badge_color', 'signature_text', 'card_type', 'order', 'foto', 'active', 'created_at', 'updated_at')
            ->orderBy('order', 'asc')
            ->get();

        return view('isi.struktur', compact('structures', 'background'));
    }
}