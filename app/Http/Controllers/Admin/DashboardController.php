<?php
// app/Http/Controllers/Admin/DashboardController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index() {
        $stats = [
            'expertise'  => DB::table('expertise')->count(),
            'projects'   => DB::table('projects')->count(),
            'messages'   => DB::table('contact_messages')->count(),
            'unread'     => DB::table('contact_messages')->where('is_read', false)->count(),
        ];
        $recent_messages = DB::table('contact_messages')->orderBy('created_at', 'desc')->limit(5)->get();
        return view('admin.dashboard', compact('stats', 'recent_messages'));
    }
}
