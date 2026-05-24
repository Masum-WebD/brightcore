@extends('layouts.admin')
@section('page-title', 'Dashboard')

@section('content')

<div class="row g-4 mb-4">
  <div class="col-xl-3 col-md-6">
    <div class="stat-card">
      <div class="stat-icon maroon"><i class="fa-solid fa-layer-group"></i></div>
      <div>
        <div style="font-size:26px;font-weight:800;color:#1a0a10;">{{ $stats['expertise'] }}</div>
        <div style="font-size:13px;color:#777;">Expertise Items</div>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-md-6">
    <div class="stat-card">
      <div class="stat-icon blue"><i class="fa-solid fa-building"></i></div>
      <div>
        <div style="font-size:26px;font-weight:800;color:#1a0a10;">{{ $stats['projects'] }}</div>
        <div style="font-size:13px;color:#777;">Total Projects</div>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-md-6">
    <div class="stat-card">
      <div class="stat-icon green"><i class="fa-solid fa-envelope"></i></div>
      <div>
        <div style="font-size:26px;font-weight:800;color:#1a0a10;">{{ $stats['messages'] }}</div>
        <div style="font-size:13px;color:#777;">Total Messages</div>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-md-6">
    <div class="stat-card">
      <div class="stat-icon orange"><i class="fa-solid fa-bell"></i></div>
      <div>
        <div style="font-size:26px;font-weight:800;color:#1a0a10;">{{ $stats['unread'] }}</div>
        <div style="font-size:13px;color:#777;">Unread Messages</div>
      </div>
    </div>
  </div>
</div>

<div class="row g-4">
  <!-- Recent Messages -->
  <div class="col-lg-8">
    <div class="section-header">
      <h4><i class="fa-solid fa-envelope me-2" style="color:#8A1538;"></i>Recent Messages</h4>
      <a href="{{ route('admin.messages.index') }}" class="btn-maroon-outline">View All</a>
    </div>
    <div class="admin-table">
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Company</th>
            <th>Status</th>
            <th>Date</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse($recent_messages as $msg)
          <tr>
            <td class="fw-semibold">{{ $msg->name }}</td>
            <td>{{ $msg->email }}</td>
            <td>{{ $msg->company ?? '—' }}</td>
            <td>
              @if($msg->is_read)
                <span class="badge-read">Read</span>
              @else
                <span class="badge-unread">Unread</span>
              @endif
            </td>
            <td>{{ \Carbon\Carbon::parse($msg->created_at)->format('d M Y') }}</td>
            <td>
              <a href="{{ route('admin.messages.show', $msg->id) }}" class="btn-maroon-outline" style="padding:5px 12px;font-size:12px;">View</a>
            </td>
          </tr>
          @empty
          <tr><td colspan="6" style="text-align:center;padding:30px;color:#aaa;">No messages yet.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="col-lg-4">
    <div class="section-header">
      <h4><i class="fa-solid fa-bolt me-2" style="color:#8A1538;"></i>Quick Actions</h4>
    </div>
    <div style="display:flex;flex-direction:column;gap:12px;">
      <a href="{{ route('admin.expertise.create') }}" class="btn-maroon" style="justify-content:center;padding:14px;">
        <i class="fa-solid fa-plus"></i> Add Expertise
      </a>
      <a href="{{ route('admin.projects.create') }}" class="btn-maroon" style="justify-content:center;padding:14px;background:#1f6feb;">
        <i class="fa-solid fa-plus"></i> Add Project
      </a>
      <a href="{{ route('admin.settings.index') }}" class="btn-maroon" style="justify-content:center;padding:14px;background:#198754;">
        <i class="fa-solid fa-gear"></i> General Settings
      </a>
      <a href="{{ route('home') }}" target="_blank" class="btn-maroon-outline" style="justify-content:center;padding:13px;">
        <i class="fa-solid fa-arrow-up-right-from-square"></i> View Website
      </a>
    </div>
  </div>
</div>

@endsection
