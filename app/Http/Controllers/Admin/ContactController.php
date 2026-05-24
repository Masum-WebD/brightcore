<?php
// app/Http/Controllers/Admin/ContactController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function index() {
        $messages = DB::table('contact_messages')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.messages.index', compact('messages'));
    }

    public function show($id) {
        $msg = DB::table('contact_messages')->find($id);
        DB::table('contact_messages')->where('id', $id)->update(['is_read' => true]);
        return view('admin.messages.show', compact('msg'));
    }

    public function destroy($id) {
        DB::table('contact_messages')->where('id', $id)->delete();
        return redirect()->route('admin.messages.index')->with('success', 'Message deleted.');
    }
}
