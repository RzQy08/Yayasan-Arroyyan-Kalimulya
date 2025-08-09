<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class WhatsAppSettingsController extends Controller
{
    public function index()
    {
        $settings = DB::table('whatsapp_menu_settings')->pluck('value', 'key')->toArray();
        $admins = DB::table('admin')->select('id', 'username', 'no_hp')->get();
        return view('content.whatsapp_settings', compact('settings', 'admins'));
    }

    public function update(Request $request)
    {
        // Validate menu settings
        $menuValidated = $request->validate([
            'admin_menu_title' => 'required|string|max:255',
            'purpose_menu_title' => 'required|string|max:255',
            'purpose_administrasi' => 'required|string|max:255',
            'purpose_pendaftaran' => 'required|string|max:255',
            'purpose_laporan' => 'required|string|max:255',
            'purpose_lainnya' => 'required|string|max:255',
        ]);

        // Update menu settings
        foreach ($menuValidated as $key => $value) {
            DB::table('whatsapp_menu_settings')->updateOrInsert(
                ['key' => $key],
                ['value' => $value, 'updated_at' => now()]
            );
        }

        // Validate admin phone numbers
        $request->validate([
            'admin_phones.*.id' => 'required|integer|exists:admin,id',
            'admin_phones.*.no_hp' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    if (!preg_match('/^\+62[0-9]{9,13}$/', $value)) {
                        $fail('Format nomor harus dimulai dengan +62 diikuti 9-13 digit angka');
                    }
                },
            ],
        ]);

        // Update admin phone numbers
        foreach ($request->input('admin_phones', []) as $admin) {
            // Ensure phone number starts with +62 and has correct format
            $phoneNumber = $admin['no_hp'];
            if (!str_starts_with($phoneNumber, '+62')) {
                $phoneNumber = '+62' . ltrim($phoneNumber, '0');
            }

            DB::table('admin')
                ->where('id', $admin['id'])
                ->update([
                    'no_hp' => preg_replace('/[^0-9+]/', '', $phoneNumber),
                    'updated_at' => now()
                ]);
        }

        return redirect()->back()->with('success', 'Pengaturan WhatsApp dan nomor admin berhasil diperbarui.');
    }
}