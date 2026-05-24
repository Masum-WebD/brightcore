<?php
// app/Http/Controllers/Admin/SettingsController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    public function index() {
        $rows = DB::table('settings')->get();
        $settings = [];
        foreach ($rows as $row) { $settings[$row->key] = $row->value; }
        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request) {
        $fields = [
            'site_name', 'site_logo', 'phone', 'whatsapp', 'email',
            'address_en', 'address_ar', 'facebook', 'linkedin',
            'instagram', 'twitter', 'footer_about_en', 'footer_about_ar', 'copyright'
        ];
        foreach ($fields as $field) {
            DB::table('settings')->updateOrInsert(
                ['key' => $field],
                ['value' => $request->input($field, ''), 'updated_at' => now()]
            );
        }
        return redirect()->route('admin.settings.index')->with('success', 'Settings saved successfully.');
    }
}
