<?php
// app/Http/Controllers/Admin/ProjectController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function index() {
        $projects = DB::table('projects')->orderBy('sort_order')->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create() {
        return view('admin.projects.form', ['project' => null]);
    }

    public function store(Request $request) {
        $request->validate([
            'title_en'       => 'required|string|max:255',
            'title_ar'       => 'required|string|max:255',
            'description_en' => 'required|string',
            'description_ar' => 'required|string',
            'location_en'    => 'required|string',
            'location_ar'    => 'required|string',
            'category'       => 'required|string',
            'image'          => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = Storage::disk('public')->putFile('images', $request->file('image'));

        DB::table('projects')->insert([
            'title_en'       => $request->title_en,
            'title_ar'       => $request->title_ar,
            'description_en' => $request->description_en,
            'description_ar' => $request->description_ar,
            'location_en'    => $request->location_en,
            'location_ar'    => $request->location_ar,
            'category'       => $request->category,
            'status_en'      => $request->status_en ?? 'Ongoing',
            'status_ar'      => $request->status_ar ?? 'جارٍ',
            'image_url'      => Storage::url($imagePath),
            'sort_order'     => $request->sort_order ?? 0,
            'is_active'      => $request->has('is_active') ? 1 : 0,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return redirect()->route('admin.projects.index')->with('success', 'Project added successfully.');
    }

    public function edit($id) {
        $project = DB::table('projects')->find($id);
        return view('admin.projects.form', compact('project'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'title_en'       => 'required|string|max:255',
            'title_ar'       => 'required|string|max:255',
            'description_en' => 'required|string',
            'description_ar' => 'required|string',
            'location_en'    => 'required|string',
            'location_ar'    => 'required|string',
            'category'       => 'required|string',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $currentProject = DB::table('projects')->find($id);
        $imageUrl = $currentProject->image_url;

        if ($request->hasFile('image')) {
            $imagePath = Storage::disk('public')->putFile('images', $request->file('image'));
            $imageUrl = Storage::url($imagePath);
        }

        DB::table('projects')->where('id', $id)->update([
            'title_en'       => $request->title_en,
            'title_ar'       => $request->title_ar,
            'description_en' => $request->description_en,
            'description_ar' => $request->description_ar,
            'location_en'    => $request->location_en,
            'location_ar'    => $request->location_ar,
            'category'       => $request->category,
            'status_en'      => $request->status_en ?? 'Ongoing',
            'status_ar'      => $request->status_ar ?? 'جارٍ',
            'image_url'      => $imageUrl,
            'sort_order'     => $request->sort_order ?? 0,
            'is_active'      => $request->has('is_active') ? 1 : 0,
            'updated_at'     => now(),
        ]);

        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy($id) {
        DB::table('projects')->where('id', $id)->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Project deleted.');
    }
}
