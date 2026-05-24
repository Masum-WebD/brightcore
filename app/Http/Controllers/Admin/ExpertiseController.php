<?php
// app/Http/Controllers/Admin/ExpertiseController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ExpertiseController extends Controller
{
    public function index() {
        $items = DB::table('expertise')->orderBy('sort_order')->get();
        return view('admin.expertise.index', compact('items'));
    }

    public function create() {
        return view('admin.expertise.form', ['item' => null]);
    }

    public function store(Request $request) {
        $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'image'    => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = Storage::disk('public')->putFile('images', $request->file('image'));

        DB::table('expertise')->insert([
            'title_en'    => $request->title_en,
            'title_ar'    => $request->title_ar,
            'image_url'   => Storage::url($imagePath),
            'sort_order'  => $request->sort_order ?? 0,
            'is_active'   => $request->has('is_active') ? 1 : 0,
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        return redirect()->route('admin.expertise.index')->with('success', 'Expertise added successfully.');
    }

    public function edit($id) {
        $item = DB::table('expertise')->find($id);
        return view('admin.expertise.form', compact('item'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $currentItem = DB::table('expertise')->find($id);
        $imageUrl = $currentItem->image_url;

        if ($request->hasFile('image')) {
            $imagePath = Storage::disk('public')->putFile('images', $request->file('image'));
            $imageUrl = Storage::url($imagePath);
        }

        DB::table('expertise')->where('id', $id)->update([
            'title_en'   => $request->title_en,
            'title_ar'   => $request->title_ar,
            'image_url'  => $imageUrl,
            'sort_order' => $request->sort_order ?? 0,
            'is_active'  => $request->has('is_active') ? 1 : 0,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.expertise.index')->with('success', 'Expertise updated successfully.');
    }

    public function destroy($id) {
        DB::table('expertise')->where('id', $id)->delete();
        return redirect()->route('admin.expertise.index')->with('success', 'Expertise deleted.');
    }
}
