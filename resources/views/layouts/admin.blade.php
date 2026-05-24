<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Panel – BRIGHTCORE</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --maroon: #8A1538;
      --maroon-dark: #5c0d24;
      --maroon-light: #b01f47;
      --sidebar-bg: #1a0a10;
      --sidebar-width: 260px;
    }
    * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins',sans-serif; }
    body { background:#f4f6fb; display:flex; min-height:100vh; }

    /* Sidebar */
    .sidebar {
      width: var(--sidebar-width);
      background: var(--sidebar-bg);
      min-height: 100vh;
      position: fixed;
      top:0; left:0;
      display:flex; flex-direction:column;
      z-index:1000;
      transition: transform .3s;
    }
    .sidebar-brand {
      padding: 24px 20px;
      background: var(--maroon);
      color:#fff;
      font-size:18px; font-weight:800;
      letter-spacing:1px;
      text-decoration:none;
      display:flex; align-items:center; gap:10px;
    }
    .sidebar-brand img { height:36px; }
    .sidebar-nav { flex:1; padding:16px 0; overflow-y:auto; }
    .sidebar-section { padding:8px 20px 4px; font-size:10px; color:#888; text-transform:uppercase; letter-spacing:1px; }
    .sidebar-nav a {
      display:flex; align-items:center; gap:12px;
      padding:11px 20px;
      color:#ccc; text-decoration:none;
      font-size:13.5px; font-weight:500;
      transition:.2s;
      border-left:3px solid transparent;
    }
    .sidebar-nav a:hover, .sidebar-nav a.active {
      background:rgba(138,21,56,.2);
      color:#fff;
      border-left-color: var(--maroon-light);
    }
    .sidebar-nav a i { width:18px; text-align:center; font-size:14px; }
    .sidebar-footer { padding:16px 20px; border-top:1px solid rgba(255,255,255,.08); }
    .sidebar-footer form button {
      background:transparent; border:1px solid rgba(255,255,255,.2);
      color:#ccc; padding:8px 16px; border-radius:6px;
      width:100%; font-size:13px; cursor:pointer; transition:.2s;
    }
    .sidebar-footer form button:hover { background:var(--maroon); color:#fff; border-color:var(--maroon); }

    /* Main content */
    .main-content { margin-left:var(--sidebar-width); flex:1; display:flex; flex-direction:column; min-height:100vh; }
    .topbar {
      background:#fff; padding:14px 28px;
      box-shadow:0 1px 4px rgba(0,0,0,.07);
      display:flex; align-items:center; justify-content:space-between;
      position:sticky; top:0; z-index:100;
    }
    .topbar-title { font-size:16px; font-weight:600; color:#1a0a10; }
    .topbar-user { display:flex; align-items:center; gap:8px; font-size:13px; color:#555; }
    .topbar-user .avatar {
      width:34px; height:34px; border-radius:50%;
      background:var(--maroon); color:#fff;
      display:flex; align-items:center; justify-content:center;
      font-weight:700; font-size:14px;
    }

    .page-content { padding:28px; flex:1; }

    /* Cards */
    .stat-card {
      background:#fff; border-radius:12px; padding:20px 24px;
      box-shadow:0 2px 8px rgba(0,0,0,.06);
      display:flex; align-items:center; gap:16px;
    }
    .stat-icon {
      width:52px; height:52px; border-radius:12px;
      display:flex; align-items:center; justify-content:center;
      font-size:20px;
    }
    .stat-icon.maroon { background:rgba(138,21,56,.1); color:var(--maroon); }
    .stat-icon.blue { background:rgba(31,111,235,.1); color:#1f6feb; }
    .stat-icon.green { background:rgba(25,135,84,.1); color:#198754; }
    .stat-icon.orange { background:rgba(255,152,0,.1); color:#ff9800; }

    /* Table */
    .admin-table { background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,.06); }
    .admin-table table { width:100%; border-collapse:collapse; }
    .admin-table thead { background:var(--maroon); color:#fff; }
    .admin-table th { padding:13px 16px; font-size:13px; font-weight:600; }
    .admin-table td { padding:12px 16px; font-size:13px; border-bottom:1px solid #f0f0f0; color:#444; }
    .admin-table tr:last-child td { border-bottom:none; }
    .admin-table tr:hover td { background:#fdf5f7; }

    /* Form */
    .admin-form-card { background:#fff; border-radius:12px; padding:28px; box-shadow:0 2px 8px rgba(0,0,0,.06); }
    .form-label-admin { font-size:13px; font-weight:600; color:#333; margin-bottom:6px; display:block; }
    .form-control-admin {
      width:100%; padding:10px 14px; border:1.5px solid #e0e0e0;
      border-radius:8px; font-size:13.5px; outline:none;
      transition:.2s; font-family:'Poppins',sans-serif;
    }
    .form-control-admin:focus { border-color:var(--maroon); box-shadow:0 0 0 3px rgba(138,21,56,.08); }

    /* Buttons */
    .btn-maroon { background:var(--maroon); color:#fff; border:none; padding:10px 20px; border-radius:8px; font-size:13.5px; font-weight:600; cursor:pointer; transition:.2s; text-decoration:none; display:inline-flex; align-items:center; gap:7px; }
    .btn-maroon:hover { background:var(--maroon-dark); color:#fff; }
    .btn-maroon-outline { background:transparent; color:var(--maroon); border:1.5px solid var(--maroon); padding:8px 16px; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer; transition:.2s; text-decoration:none; display:inline-flex; align-items:center; gap:6px; }
    .btn-maroon-outline:hover { background:var(--maroon); color:#fff; }

    /* Badge */
    .badge-unread { background:var(--maroon); color:#fff; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:600; }
    .badge-read { background:#e8f5e9; color:#2e7d32; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:600; }

    /* Alert */
    .alert-admin { padding:12px 16px; border-radius:8px; margin-bottom:20px; font-size:13.5px; }
    .alert-success { background:#e8f5e9; color:#1b5e20; border-left:4px solid #4caf50; }
    .alert-error { background:#fce4ec; color:#880e4f; border-left:4px solid #e91e63; }

    /* Section title */
    .section-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; }
    .section-header h4 { font-size:18px; font-weight:700; color:#1a0a10; }

    /* Toggle switch */
    .toggle-switch { position:relative; display:inline-block; width:44px; height:24px; }
    .toggle-switch input { opacity:0; width:0; height:0; }
    .toggle-slider { position:absolute; cursor:pointer; top:0;left:0;right:0;bottom:0; background:#ccc; border-radius:24px; transition:.3s; }
    .toggle-slider:before { position:absolute; content:""; height:18px; width:18px; left:3px; bottom:3px; background:#fff; border-radius:50%; transition:.3s; }
    input:checked + .toggle-slider { background:var(--maroon); }
    input:checked + .toggle-slider:before { transform:translateX(20px); }

    @media (max-width:768px) {
      .sidebar { transform:translateX(-100%); }
      .sidebar.open { transform:translateX(0); }
      .main-content { margin-left:0; }
    }
  </style>
  @stack('styles')
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
  <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
    <i class="fa-solid fa-bolt"></i>
    BRIGHTCORE ADMIN
  </a>

  <nav class="sidebar-nav">
    <div class="sidebar-section">Main</div>
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <i class="fa-solid fa-chart-pie"></i> Dashboard
    </a>

    <div class="sidebar-section">Content</div>
    <a href="{{ route('admin.expertise.index') }}" class="{{ request()->routeIs('admin.expertise.*') ? 'active' : '' }}">
      <i class="fa-solid fa-layer-group"></i> Our Expertise
    </a>
    <a href="{{ route('admin.projects.index') }}" class="{{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
      <i class="fa-solid fa-building"></i> Projects
    </a>

    <div class="sidebar-section">Communication</div>
    <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
      <i class="fa-solid fa-envelope"></i> Messages
    </a>

    <div class="sidebar-section">Configuration</div>
    <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
      <i class="fa-solid fa-gear"></i> General Settings
    </a>

    <div class="sidebar-section">Website</div>
    <a href="{{ route('home') }}" target="_blank">
      <i class="fa-solid fa-arrow-up-right-from-square"></i> View Website
    </a>
  </nav>

  <div class="sidebar-footer">
    <form action="{{ route('admin.logout') }}" method="POST">
      @csrf
      <button type="submit"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</button>
    </form>
  </div>
</aside>

<!-- Main -->
<div class="main-content">
  <div class="topbar">
    <div style="display:flex;align-items:center;gap:14px;">
      <button onclick="document.getElementById('sidebar').classList.toggle('open')" style="background:none;border:none;font-size:18px;cursor:pointer;color:#555;display:none;" class="mobile-toggle">
        <i class="fa-solid fa-bars"></i>
      </button>
      <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
    </div>
    <div class="topbar-user">
      <div class="avatar">{{ strtoupper(substr(session('admin_user', 'A'), 0, 1)) }}</div>
      <span>{{ session('admin_user', 'Admin') }}</span>
    </div>
  </div>

  <div class="page-content">
    @if(session('success'))
      <div class="alert-admin alert-success"><i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert-admin alert-error"><i class="fa-solid fa-circle-xmark me-2"></i>{{ session('error') }}</div>
    @endif
    @yield('content')
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
