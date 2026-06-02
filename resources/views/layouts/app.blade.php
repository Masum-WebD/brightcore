<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" @if(app()->getLocale() == 'ar') dir="rtl" @endif>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>{{ $settings['site_name'] ?? 'BRIGHTCORE' }}</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"/>
  @if(app()->getLocale() == 'ar')
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css"/>
  @endif
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  @stack('styles')

  @if(app()->getLocale() == 'ar')
  <style>
    body { font-family: 'Tajawal', sans-serif !important; }
    .navbar-brand { letter-spacing: 0 !important; }
    /* Keep Font Awesome icon fonts — universal * selector was breaking icons */
    .fa-solid, .fas { font-family: "Font Awesome 6 Free" !important; font-weight: 900 !important; }
    .fa-regular, .far { font-family: "Font Awesome 6 Free" !important; font-weight: 400 !important; }
    .fa-brands, .fab { font-family: "Font Awesome 6 Brands" !important; font-weight: 400 !important; }
    /* Readable navbar over hero on home (RTL) */
    body.page-home .navbar:not(.scrolled) {
      background: linear-gradient(180deg, rgba(0, 0, 0, 0.5) 0%, transparent 100%);
    }
    .page-home .carousel-item.active .hero-text h1,
    .page-home .carousel-item.active .hero-text p,
    .page-home .carousel-item.active .hero-text h5,
    .page-home .carousel-item.active .hero-btn {
      animation-fill-mode: forwards;
    }
  </style>
  @endif
</head>
<body class="{{ request()->routeIs('home') ? 'page-home' : '' }}">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    
    <a class="navbar-brand {{ empty($settings['site_logo']) ? 'brand-text-only' : '' }}" href="{{ route('home') }}">
      @if(!empty($settings['site_logo']))
        <img src="{{ asset('img/' . $settings['site_logo']) }}" alt="{{ $settings['site_name'] ?? 'BRIGHTCORE' }}">
      @else
        <span>{{ $settings['site_name'] ?? 'BRIGHTCORE' }}</span>
      @endif
    </a>

    <!-- Language Switcher -->
    <div class="custom-lang-dropdown" id="languageSwitcher">
      <button type="button" class="lang-toggle-btn" aria-haspopup="true" aria-expanded="false">
        <i class="fa-solid fa-globe lang-icon"></i>
        <span class="current-lang-label">{{ app()->getLocale() == 'ar' ? 'العربية' : 'English' }}</span>
        <i class="fa-solid fa-chevron-down arrow-icon"></i>
      </button>
      <ul class="lang-dropdown-menu">
        <li>
          <a href="{{ route('lang.switch', 'en') }}" class="lang-menu-item {{ app()->getLocale() == 'en' ? 'active-language' : '' }}" data-lang="English">
            <span>English</span>
            <i class="fa-solid fa-check check-icon" @if(app()->getLocale() != 'en') style="display:none" @endif></i>
          </a>
        </li>
        <li class="menu-divider"></li>
        <li>
          <a href="{{ route('lang.switch', 'ar') }}" class="lang-menu-item {{ app()->getLocale() == 'ar' ? 'active-language' : '' }}" data-lang="Arabic">
            <span>العربية</span>
            <i class="fa-solid fa-check check-icon" @if(app()->getLocale() != 'ar') style="display:none" @endif></i>
          </a>
        </li>
      </ul>
    </div>

    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-expanded="false">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">{{ __('messages.nav_home') }}</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">{{ __('messages.nav_about') }}</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">{{ __('messages.nav_services') }}</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('projects') ? 'active' : '' }}" href="{{ route('projects') }}">{{ __('messages.nav_projects') }}</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">{{ __('messages.nav_contact') }}</a>
        </li>
        <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
          <a href="https://wa.me/{{ $settings['whatsapp'] ?? '' }}" class="contact-btn" target="_blank">
            <i class="fa-brands fa-whatsapp"></i> {{ $settings['phone'] ?? '+974 7049 4524' }}
          </a>
        </li>
      </ul>
    </div>

  </div>
</nav>

@yield('content')

<!-- FOOTER -->
<footer>
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <h4>{{ $settings['site_name'] ?? 'BRIGHTCORE' }}</h4>
        <p>{{ app()->getLocale() == 'ar' ? ($settings['footer_about_ar'] ?? '') : ($settings['footer_about_en'] ?? '') }}</p>
        <div class="social-icons mt-4">
          <a href="{{ $settings['facebook'] ?? '#' }}" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="{{ $settings['tiktok'] ?? '#' }}" target="_blank"><i class="fa-brands fa-tiktok"></i></a>
          <a href="{{ $settings['instagram'] ?? '#' }}" target="_blank"><i class="fa-brands fa-instagram"></i></a>
        </div>
      </div>
      <div class="col-lg-2">
        <h4>{{ __('messages.quick_links') }}</h4>
        <ul>
          <li><a href="{{ route('home') }}">{{ __('messages.nav_home') }}</a></li>
          <li><a href="{{ route('about') }}">{{ __('messages.nav_about') }}</a></li>
          <li><a href="{{ route('services') }}">{{ __('messages.nav_services') }}</a></li>
          <li><a href="{{ route('projects') }}">{{ __('messages.nav_projects') }}</a></li>
          <li><a href="{{ route('contact') }}">{{ __('messages.nav_contact') }}</a></li>
        </ul>
      </div>
      <div class="col-lg-3">
        <h4>{{ __('messages.footer_services') }}</h4>
        <ul>
          <li><a href="{{ route('services') }}">Construction Workers</a></li>
          <li><a href="{{ route('services') }}">Office Staffing</a></li>
          <li><a href="{{ route('services') }}">Security Services</a></li>
          <li><a href="{{ route('services') }}">Factory Workers</a></li>
          <li><a href="{{ route('services') }}">Logistics Staff</a></li>
        </ul>
      </div>
      <div class="col-lg-3">
        <h4>{{ __('messages.contact_info_footer') }}</h4>
        <ul>
          <li>Email: {{ $settings['email'] ?? 'info@brightcore.qa' }}</li>
          <li>Phone: {{ $settings['phone'] ?? '+70494524' }}</li>
          <li>Phone: +974 6670 8653</li>
          <li>{{ app()->getLocale() == 'ar' ? ($settings['address_ar'] ?? '') : ($settings['address_en'] ?? '') }}</li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      &copy; {{ $settings['copyright'] ?? '2026 BRIGHTCORE. All Rights Reserved.' }}
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
