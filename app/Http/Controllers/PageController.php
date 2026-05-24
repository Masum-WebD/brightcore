<?php
// app/Http/Controllers/PageController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    private function settings(): array
    {
        $rows = DB::table('settings')->get();
        $s = [];
        foreach ($rows as $row) {
            $s[$row->key] = $row->value;
        }
        return $s;
    }

    public function home()
    {
        $settings  = $this->settings();
        $expertise = DB::table('expertise')->where('is_active', true)->orderBy('sort_order')->get();
        return view('pages.home', compact('settings', 'expertise'));
    }

    public function about()
    {
        $settings = $this->settings();
        return view('pages.about', compact('settings'));
    }

    public function services()
    {
        $settings  = $this->settings();
        $expertise = DB::table('expertise')->where('is_active', true)->orderBy('sort_order')->get();
        return view('pages.services', compact('settings', 'expertise'));
    }

    public function projects()
    {
        $settings = $this->settings();
        $projects = DB::table('projects')->where('is_active', true)->orderBy('sort_order')->get();
        return view('pages.projects', compact('settings', 'projects'));
    }

    public function contact()
    {
        $settings = $this->settings();
        return view('pages.contact', compact('settings'));
    }

    public function submitContact(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'message' => 'required|string',
        ]);

        DB::table('contact_messages')->insert([
            'name'       => $request->name,
            'company'    => $request->company,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'address'    => $request->address,
            'message'    => $request->message,
            'is_read'    => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('contact')->with('success', __('messages.msg_success'));
    }
}
