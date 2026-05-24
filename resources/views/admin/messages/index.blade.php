@extends('layouts.admin')
@section('page-title', 'Contact Messages')

@section('content')

<div class="section-header">
  <h4><i class="fa-solid fa-envelope me-2" style="color:#8A1538;"></i>Contact Messages</h4>
  <span style="font-size:13px;color:#888;">{{ $messages->total() }} total messages</span>
</div>

<div class="admin-table">
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Company</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Status</th>
        <th>Date</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse($messages as $msg)
      <tr style="{{ !$msg->is_read ? 'background:#fff8f9;font-weight:600;' : '' }}">
        <td>{{ $msg->id }}</td>
        <td>
          @if(!$msg->is_read)<span style="width:8px;height:8px;background:#8A1538;border-radius:50%;display:inline-block;margin-right:6px;"></span>@endif
          {{ $msg->name }}
        </td>
        <td>{{ $msg->company ?? '—' }}</td>
        <td>{{ $msg->email }}</td>
        <td>{{ $msg->phone ?? '—' }}</td>
        <td>
          @if($msg->is_read)
            <span class="badge-read">Read</span>
          @else
            <span class="badge-unread">Unread</span>
          @endif
        </td>
        <td>{{ \Carbon\Carbon::parse($msg->created_at)->format('d M Y') }}</td>
        <td>
          <a href="{{ route('admin.messages.show', $msg->id) }}" class="btn-maroon-outline" style="padding:5px 12px;font-size:12px;">
            <i class="fa-solid fa-eye"></i> View
          </a>
          <form action="{{ route('admin.messages.destroy', $msg->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this message?')">
            @csrf @method('DELETE')
            <button type="submit" style="background:#fce4ec;color:#880e4f;border:1.5px solid #f48fb1;padding:5px 12px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;">
              <i class="fa-solid fa-trash"></i>
            </button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="8" style="text-align:center;padding:30px;color:#aaa;">No messages yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@if($messages->hasPages())
<div style="margin-top:20px;">{{ $messages->links() }}</div>
@endif

@endsection
