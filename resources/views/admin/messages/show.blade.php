@extends('layouts.admin')
@section('page-title', 'View Message')

@section('content')

<div class="section-header">
  <h4><i class="fa-solid fa-envelope-open me-2" style="color:#8A1538;"></i>Message Detail</h4>
  <a href="{{ route('admin.messages.index') }}" class="btn-maroon-outline">
    <i class="fa-solid fa-arrow-left"></i> Back to Messages
  </a>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="admin-form-card">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <h5 style="font-weight:700;color:#1a0a10;margin:0;">Message from {{ $msg->name }}</h5>
        @if($msg->is_read)
          <span class="badge-read">Read</span>
        @else
          <span class="badge-unread">Unread</span>
        @endif
      </div>

      <div style="background:#f9f9f9;border-radius:10px;padding:20px;border-left:4px solid #8A1538;line-height:1.8;color:#333;font-size:14px;">
        {{ $msg->message }}
      </div>

      <div style="margin-top:20px;display:flex;gap:12px;">
        <a href="mailto:{{ $msg->email }}" class="btn-maroon">
          <i class="fa-solid fa-envelope"></i> Reply via Email
        </a>
        <form action="{{ route('admin.messages.destroy', $msg->id) }}" method="POST" onsubmit="return confirm('Delete this message?')">
          @csrf @method('DELETE')
          <button type="submit" style="background:#fce4ec;color:#880e4f;border:1.5px solid #f48fb1;padding:10px 20px;border-radius:8px;font-size:13.5px;font-weight:600;cursor:pointer;">
            <i class="fa-solid fa-trash me-1"></i> Delete
          </button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="admin-form-card">
      <h6 style="font-weight:700;color:#8A1538;margin-bottom:16px;text-transform:uppercase;font-size:12px;letter-spacing:1px;">Sender Info</h6>

      <div style="display:flex;flex-direction:column;gap:14px;">
        <div>
          <div style="font-size:11px;color:#aaa;text-transform:uppercase;letter-spacing:.5px;">Full Name</div>
          <div style="font-size:14px;font-weight:600;color:#1a0a10;">{{ $msg->name }}</div>
        </div>
        @if($msg->company)
        <div>
          <div style="font-size:11px;color:#aaa;text-transform:uppercase;letter-spacing:.5px;">Company</div>
          <div style="font-size:14px;font-weight:600;color:#1a0a10;">{{ $msg->company }}</div>
        </div>
        @endif
        <div>
          <div style="font-size:11px;color:#aaa;text-transform:uppercase;letter-spacing:.5px;">Email</div>
          <div style="font-size:14px;color:#1a0a10;"><a href="mailto:{{ $msg->email }}" style="color:#8A1538;">{{ $msg->email }}</a></div>
        </div>
        @if($msg->phone)
        <div>
          <div style="font-size:11px;color:#aaa;text-transform:uppercase;letter-spacing:.5px;">Phone</div>
          <div style="font-size:14px;color:#1a0a10;">{{ $msg->phone }}</div>
        </div>
        @endif
        @if($msg->address)
        <div>
          <div style="font-size:11px;color:#aaa;text-transform:uppercase;letter-spacing:.5px;">Address</div>
          <div style="font-size:14px;color:#1a0a10;">{{ $msg->address }}</div>
        </div>
        @endif
        <div>
          <div style="font-size:11px;color:#aaa;text-transform:uppercase;letter-spacing:.5px;">Received</div>
          <div style="font-size:14px;color:#1a0a10;">{{ \Carbon\Carbon::parse($msg->created_at)->format('d M Y, h:i A') }}</div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
