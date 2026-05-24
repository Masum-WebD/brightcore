@extends('layouts.admin')
@section('page-title', 'General Settings')

@section('content')

<div class="section-header">
  <h4><i class="fa-solid fa-gear me-2" style="color:#8A1538;"></i>General Settings</h4>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <div class="row g-4">

    <!-- Site Identity -->
    <div class="col-12">
      <div class="admin-form-card">
        <h6 style="font-weight:700;color:#8A1538;margin-bottom:18px;text-transform:uppercase;font-size:12px;letter-spacing:1px;border-bottom:1px solid #f0f0f0;padding-bottom:10px;">
          <i class="fa-solid fa-id-card me-2"></i>Site Identity
        </h6>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label-admin">Site Name</label>
            <input type="text" name="site_name" class="form-control-admin"
                   value="{{ $settings['site_name'] ?? 'BRIGHTCORE' }}" placeholder="BRIGHTCORE">
          </div>
          <div class="col-md-6">
            <label class="form-label-admin">Logo (filename in /public/img/)</label>
            <input type="text" name="site_logo" class="form-control-admin"
                   value="{{ $settings['site_logo'] ?? '' }}" placeholder="logo.png">
            <p style="font-size:12px;color:#888;margin-top:4px;">Leave empty to use text logo. Upload logo to /public/img/ first.</p>
          </div>
          <div class="col-12">
            <label class="form-label-admin">Copyright Text</label>
            <input type="text" name="copyright" class="form-control-admin"
                   value="{{ $settings['copyright'] ?? '2026 BRIGHTCORE. All Rights Reserved.' }}"
                   placeholder="2026 BRIGHTCORE. All Rights Reserved.">
          </div>
        </div>
      </div>
    </div>

    <!-- Contact Info -->
    <div class="col-12">
      <div class="admin-form-card">
        <h6 style="font-weight:700;color:#8A1538;margin-bottom:18px;text-transform:uppercase;font-size:12px;letter-spacing:1px;border-bottom:1px solid #f0f0f0;padding-bottom:10px;">
          <i class="fa-solid fa-phone me-2"></i>Contact Information
        </h6>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label-admin">Phone Number</label>
            <input type="text" name="phone" class="form-control-admin"
                   value="{{ $settings['phone'] ?? '' }}" placeholder="+974 4488 0468">
          </div>
          <div class="col-md-6">
            <label class="form-label-admin">WhatsApp Number (digits only)</label>
            <input type="text" name="whatsapp" class="form-control-admin"
                   value="{{ $settings['whatsapp'] ?? '' }}" placeholder="97444880468">
          </div>
          <div class="col-md-6">
            <label class="form-label-admin">Email Address</label>
            <input type="email" name="email" class="form-control-admin"
                   value="{{ $settings['email'] ?? '' }}" placeholder="info@brightcore.qa">
          </div>
          <div class="col-md-6">
            &nbsp;
          </div>
          <div class="col-md-6">
            <label class="form-label-admin">Address (English)</label>
            <textarea name="address_en" class="form-control-admin" rows="3"
                      placeholder="Bin Dirham Plaza, Floor 4 Office 409...">{{ $settings['address_en'] ?? '' }}</textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label-admin">Address (Arabic)</label>
            <textarea name="address_ar" class="form-control-admin" rows="3" dir="rtl"
                      placeholder="برج بن درهم، الطابق 4، مكتب 409...">{{ $settings['address_ar'] ?? '' }}</textarea>
          </div>
        </div>
      </div>
    </div>

    <!-- Social Links -->
    <div class="col-12">
      <div class="admin-form-card">
        <h6 style="font-weight:700;color:#8A1538;margin-bottom:18px;text-transform:uppercase;font-size:12px;letter-spacing:1px;border-bottom:1px solid #f0f0f0;padding-bottom:10px;">
          <i class="fa-solid fa-share-nodes me-2"></i>Social Media Links
        </h6>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label-admin"><i class="fa-brands fa-facebook-f me-2" style="color:#1877f2;"></i>Facebook URL</label>
            <input type="url" name="facebook" class="form-control-admin"
                   value="{{ $settings['facebook'] ?? '' }}" placeholder="https://facebook.com/brightcore">
          </div>
          <div class="col-md-6">
            <label class="form-label-admin"><i class="fa-brands fa-linkedin-in me-2" style="color:#0a66c2;"></i>LinkedIn URL</label>
            <input type="url" name="linkedin" class="form-control-admin"
                   value="{{ $settings['linkedin'] ?? '' }}" placeholder="https://linkedin.com/company/brightcore">
          </div>
          <div class="col-md-6">
            <label class="form-label-admin"><i class="fa-brands fa-instagram me-2" style="color:#e1306c;"></i>Instagram URL</label>
            <input type="url" name="instagram" class="form-control-admin"
                   value="{{ $settings['instagram'] ?? '' }}" placeholder="https://instagram.com/brightcore">
          </div>
          <div class="col-md-6">
            <label class="form-label-admin"><i class="fa-brands fa-x-twitter me-2"></i>Twitter / X URL</label>
            <input type="url" name="twitter" class="form-control-admin"
                   value="{{ $settings['twitter'] ?? '' }}" placeholder="https://x.com/brightcore">
          </div>
        </div>
      </div>
    </div>

    <!-- Footer About -->
    <div class="col-12">
      <div class="admin-form-card">
        <h6 style="font-weight:700;color:#8A1538;margin-bottom:18px;text-transform:uppercase;font-size:12px;letter-spacing:1px;border-bottom:1px solid #f0f0f0;padding-bottom:10px;">
          <i class="fa-solid fa-align-left me-2"></i>Footer About Text
        </h6>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label-admin">About Text (English)</label>
            <textarea name="footer_about_en" class="form-control-admin" rows="4"
                      placeholder="Professional manpower recruitment and staffing solutions...">{{ $settings['footer_about_en'] ?? '' }}</textarea>
          </div>
          <div class="col-md-6">
            <label class="form-label-admin">About Text (Arabic)</label>
            <textarea name="footer_about_ar" class="form-control-admin" rows="4" dir="rtl"
                      placeholder="حلول التوظيف الاحترافية...">{{ $settings['footer_about_ar'] ?? '' }}</textarea>
          </div>
        </div>
      </div>
    </div>

    <div class="col-12">
      <button type="submit" class="btn-maroon" style="padding:13px 32px;font-size:14px;">
        <i class="fa-solid fa-floppy-disk"></i> Save All Settings
      </button>
    </div>

  </div>
</form>

@endsection
