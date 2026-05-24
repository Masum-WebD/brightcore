@extends('layouts.admin')
@section('page-title', 'Projects')

@section('content')

<div class="section-header">
  <h4><i class="fa-solid fa-building me-2" style="color:#8A1538;"></i>Projects</h4>
  <a href="{{ route('admin.projects.create') }}" class="btn-maroon">
    <i class="fa-solid fa-plus"></i> Add Project
  </a>
</div>

<div class="admin-table">
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Image</th>
        <th>Title (EN)</th>
        <th>Location</th>
        <th>Category</th>
        <th>Status</th>
        <th>Active</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($projects as $project)
      <tr>
        <td>{{ $project->id }}</td>
        <td>
          <img src="{{ $project->image_url }}" alt="{{ $project->title_en }}"
               style="width:70px;height:50px;object-fit:cover;border-radius:6px;">
        </td>
        <td class="fw-semibold" style="max-width:180px;">{{ $project->title_en }}</td>
        <td>{{ $project->location_en }}</td>
        <td>
          <span style="background:#f0f0f0;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;text-transform:capitalize;">
            {{ $project->category }}
          </span>
        </td>
        <td>{{ $project->status_en }}</td>
        <td>
          @if($project->is_active)
            <span style="background:#e8f5e9;color:#2e7d32;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;">Active</span>
          @else
            <span style="background:#fce4ec;color:#880e4f;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;">Inactive</span>
          @endif
        </td>
        <td>
          <a href="{{ route('admin.projects.edit', $project->id) }}" class="btn-maroon-outline" style="padding:5px 12px;font-size:12px;">
            <i class="fa-solid fa-pen"></i> Edit
          </a>
          <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this project?')">
            @csrf @method('DELETE')
            <button type="submit" style="background:#fce4ec;color:#880e4f;border:1.5px solid #f48fb1;padding:5px 12px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;">
              <i class="fa-solid fa-trash"></i>
            </button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="8" style="text-align:center;padding:30px;color:#aaa;">No projects yet. <a href="{{ route('admin.projects.create') }}" style="color:#8A1538;">Add one</a></td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@endsection
