<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Login – BRIGHTCORE</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
    body {
      min-height:100vh;
      background: linear-gradient(135deg, #1a0a10 0%, #3d0f20 50%, #8A1538 100%);
      display:flex; align-items:center; justify-content:center;
    }
    .login-card {
      background:#fff;
      border-radius:20px;
      padding:40px 36px;
      width:100%;
      max-width:420px;
      box-shadow:0 20px 60px rgba(0,0,0,.3);
    }
    .login-logo {
      text-align:center;
      margin-bottom:28px;
    }
    .login-logo .icon-circle {
      width:64px; height:64px;
      border-radius:50%;
      background:#8A1538;
      display:flex; align-items:center; justify-content:center;
      margin:0 auto 14px;
      font-size:26px; color:#fff;
    }
    .login-logo h4 { font-size:20px; font-weight:800; color:#1a0a10; letter-spacing:1px; }
    .login-logo p  { font-size:13px; color:#888; }
    label { font-size:13px; font-weight:600; color:#333; margin-bottom:6px; display:block; }
    .form-control {
      border:1.5px solid #e0e0e0; border-radius:10px;
      padding:11px 14px; font-size:13.5px; font-family:'Poppins',sans-serif;
    }
    .form-control:focus { border-color:#8A1538; box-shadow:0 0 0 3px rgba(138,21,56,.1); outline:none; }
    .btn-login {
      background:#8A1538; color:#fff; border:none;
      padding:13px; border-radius:10px; width:100%;
      font-size:14px; font-weight:700; cursor:pointer;
      transition:.2s; letter-spacing:.5px;
    }
    .btn-login:hover { background:#5c0d24; }
    .alert-danger-custom {
      background:#fce4ec; color:#880e4f;
      border-left:4px solid #e91e63;
      padding:11px 14px; border-radius:8px;
      font-size:13px; margin-bottom:18px;
    }
  </style>
</head>
<body>
<div class="login-card">
  <div class="login-logo">
    <div class="icon-circle"><i class="fa-solid fa-bolt"></i></div>
    <h4>BRIGHTCORE</h4>
    <p>Admin Panel – Secure Login</p>
  </div>

  @if($errors->any())
  <div class="alert-danger-custom">
    <i class="fa-solid fa-circle-exclamation me-2"></i>{{ $errors->first() }}
  </div>
  @endif

  <form action="{{ route('admin.login.post') }}" method="POST">
    @csrf
    <div class="mb-3">
      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" class="form-control" placeholder="admin@brightcore.qa" value="{{ old('email') }}" required>
    </div>
    <div class="mb-4">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
    </div>
    <button type="submit" class="btn-login"><i class="fa-solid fa-right-to-bracket me-2"></i>Sign In to Dashboard</button>
  </form>

  <p style="text-align:center;margin-top:18px;font-size:12px;color:#aaa;">
    &copy; {{ date('Y') }} BRIGHTCORE. All Rights Reserved.
  </p>
</div>
</body>
</html>
