@extends('layouts.admin')
@section('page-title', 'Our Expertise')

@section('content')

<div class="section-header">
  <h4><i class="fa-solid fa-layer-group me-2" style="color:#8A1538;"></i>Our Expertise</h4>
  <a href="{{ route('admin.expertise.create') }}" class="btn-maroon">
    <i class="fa-solid fa-plus"></i> Add Expertise
  </a>
</div>

<div class="admin-table">
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Image</th>
        <th>Title (EN)</th>
        <th>Title (AR)</th>
        <th>Order</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($items as $item)
      <tr>
        <td>{{ $item->id }}</td>
        <td>
          <img src="{{ $item->image_url }}" alt="{{ $item->title_en }}"
               style="width:70px;height:50px;object-fit:cover;border-radius:6px;">
        </td>
        <td class="fw-semibold">{{ $item->title_en }}</td>
        <td dir="rtl">{{ $item->title_ar }}</td>
        <td>{{ $item->sort_order }}</td>
        <td>
          @if($item->is_active)
            <span style="background:#e8f5e9;color:#2e7d32;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;">Active</span>
          @else
            <span style="background:#fce4ec;color:#880e4f;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;">Inactive</span>
          @endif
        </td>
        <td>
          <a href="{{ route('admin.expertise.edit', $item->id) }}" class="btn-maroon-outline" style="padding:5px 12px;font-size:12px;">
            <i class="fa-solid fa-pen"></i> Edit
          </a>
          <form action="{{ route('admin.expertise.destroy', $item->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this expertise item?')">
            @csrf @method('DELETE')
            <button type="submit" style="background:#fce4ec;color:#880e4f;border:1.5px solid #f48fb1;padding:5px 12px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;">
              <i class="fa-solid fa-trash"></i> Delete
            </button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="7" style="text-align:center;padding:30px;color:#aaa;">No expertise items yet. <a href="{{ route('admin.expertise.create') }}" style="color:#8A1538;">Add one</a></td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@endsection
