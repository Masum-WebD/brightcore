@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/about.css') }}">
<style>
.scroll-reveal { opacity:0; transform:translateY(30px); transition:opacity .8s cubic-bezier(.25,1,.5,1),transform .8s cubic-bezier(.25,1,.5,1); }
.scroll-reveal.active { opacity:1; transform:translateY(0); }
.delay-1{transition-delay:.2s;} .delay-2{transition-delay:.4s;} .delay-3{transition-delay:.6s;}
</style>
@endpush

@section('content')

<!-- HERO SLIDER -->
<section class="hero-slider-section p-0 mb-5">
  <div id="dynamicHeroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6000">
    <div class="carousel-inner">
      <div class="carousel-item active" style="background-image:linear-gradient(rgba(30,29,29,.65),rgba(34,33,33,.65)),url('{{ asset('img/Red-Modern-Travel-Instagram-Post-1280-×-720-px-82.jpg') }}');">
        <div class="container"><div class="row"><div class="col-lg-8">
          <div class="hero-text">
            <h1>Building Strong <span style="color:#e62760;">Workforces</span> For Every Industry</h1>
            <p>We provide heavy industrial technicians, certified engineers, and tactical workforce deployment for enterprise business globally.</p>
            <a href="{{ route('services') }}" class="hero-btn">{{ __('messages.nav_services') }}</a>
          </div>
        </div></div></div>
      </div>
      <div class="carousel-item" style="background-image:linear-gradient(rgba(23,23,23,.7),rgba(38,37,37,.7)),url('{{ asset('img/file_1777128764.png') }}');">
        <div class="container"><div class="row"><div class="col-lg-8">
          <div class="hero-text">
            <h1>Empowering Offices With <span style="color:#e62760;">Expert</span> Capital</h1>
            <p>From executive assistants to administrative managers, we source highly trained personnel to streamline your daily corporate operations.</p>
            <a href="{{ route('services') }}" class="hero-btn">View Specializations</a>
          </div>
        </div></div></div>
      </div>
      <div class="carousel-item" style="background-image:linear-gradient(rgba(25,25,25,.65),rgba(31,30,30,.65)),url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?q=80&w=1600&auto=format&fit=crop');">
        <div class="container"><div class="row"><div class="col-lg-8">
          <div class="hero-text">
            <h1>On-Demand Fleet & <span style="color:#e62760;">Logistics</span> Support</h1>
            <p>Instantly scale your supply chain with our certified heavy transit vehicle drivers, warehouse crew, and cargo specialists.</p>
            <a href="{{ route('contact') }}" class="hero-btn">Partner With Us</a>
          </div>
        </div></div></div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#dynamicHeroCarousel" data-bs-slide="prev">
      <span class="carousel-control-custom-icon" aria-hidden="true"><i class="fa-solid fa-chevron-left"></i></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#dynamicHeroCarousel" data-bs-slide="next">
      <span class="carousel-control-custom-icon" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></span>
    </button>
  </div>
</section>

<!-- WHO WE ARE -->
<section class="scroll-reveal">
  <div class="container">
    <div class="section-title text-center text-lg-start">
      <h6 style="color:black;">{{ __('messages.who_we_are') }}</h6>
      <h2>{{ __('messages.trusted_agency') }}</h2>
    </div>
    <div class="row align-items-stretch g-4 g-lg-5">
      <div class="col-lg-6">
        <div class="about-img">
          <img src="{{ asset('img/two-confident-business-man-shaking-hands-meeting-office-success-dealing-greeting-partner-concept_1423-185.avif') }}" alt="About Brightcore">
        </div>
      </div>
      <div class="col-lg-6">
        <div class="row h-100 g-4">
          <div class="col-md-6">
            <div class="about-box">
              <i class="fa-solid fa-users"></i>
              <h4>{{ __('messages.skilled_workers') }}</h4>
              <p>{{ __('messages.skilled_workers_desc') }}</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="about-box">
              <i class="fa-solid fa-briefcase"></i>
              <h4>{{ __('messages.recruitment') }}</h4>
              <p>{{ __('messages.recruitment_desc') }}</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="about-box">
              <i class="fa-solid fa-globe"></i>
              <h4>{{ __('messages.international') }}</h4>
              <p>{{ __('messages.international_desc') }}</p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="about-box">
              <i class="fa-solid fa-shield-halved"></i>
              <h4>{{ __('messages.trusted_service') }}</h4>
              <p>{{ __('messages.trusted_service_desc') }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- OUR EXPERTISE (Dynamic) -->
<section id="expertise" class="expertise-section mt-5 scroll-reveal">
  <div class="container-fluid px-md-5">
    <div class="text-center mb-5">
      <span style="color:#8A1538;" class="fw-bold text-uppercase tracking-wider">{{ __('messages.our_expertise') }}</span>
      <h2 class="fw-bold text-white mt-2">{{ __('messages.expertise_title') }}</h2>
    </div>
    <div class="row g-0 rounded-3 overflow-hidden shadow-lg border border-secondary border-opacity-10">
      @foreach($expertise as $item)
      <div class="col-md col-12 expertise-col">
        <div class="expertise-col-bg" style="background-image:url('{{ $item->image_url }}');"></div>
        <div class="expertise-overlay"></div>
        <div class="expertise-content">
          <h4 class="expertise-title">{{ app()->getLocale() == 'ar' ? $item->title_ar : $item->title_en }}</h4>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- CERTIFICATIONS -->
<section id="certifications" class="certifications-section py-5 scroll-reveal">
  <div class="container py-4">
    <div class="text-center mb-5">
      <span class="cert-subtitle text-uppercase tracking-wider">{{ __('messages.our_credentials') }}</span>
      <h2 class="fw-bold cert-title mt-2">{{ __('messages.certifications') }}</h2>
    </div>
    <div class="row g-4 mb-5">
      <div class="col-xl-3 col-md-6 scroll-reveal"><div class="credential-card text-center"><div class="cred-icon-wrap mb-3"><i class="fa-solid fa-award"></i></div><h5 class="fw-bold mb-1">ISO 9001:2015</h5><p class="text-muted small mb-0">Quality Management System</p></div></div>
      <div class="col-xl-3 col-md-6 scroll-reveal delay-1"><div class="credential-card text-center"><div class="cred-icon-wrap mb-3"><i class="fa-solid fa-seedling"></i></div><h5 class="fw-bold mb-1">ISO 14001:2015</h5><p class="text-muted small mb-0">Environmental Management</p></div></div>
      <div class="col-xl-3 col-md-6 scroll-reveal delay-2"><div class="credential-card text-center"><div class="cred-icon-wrap mb-3"><i class="fa-solid fa-helmet-safety"></i></div><h5 class="fw-bold mb-1">ISO 45001:2018</h5><p class="text-muted small mb-0">Occupational Health & Safety</p></div></div>
      <div class="col-xl-3 col-md-6 scroll-reveal delay-3"><div class="credential-card text-center"><div class="cred-icon-wrap mb-3"><i class="fa-solid fa-passport"></i></div><h5 class="fw-bold mb-1">RBA Compliance</h5><p class="text-muted small mb-0">Responsible Business Alliance</p></div></div>
    </div>
    <div class="glass-showcase-container p-4 p-md-5 scroll-reveal">
      <div class="row align-items-center g-4 text-center text-md-start">
        <div class="col-lg-6 text-white">
          <div class="badge bg-info text-dark fw-bold mb-2 px-3 py-2 rounded-pill">Global Standard Vetted</div>
          <h3 class="fw-bold mb-3">100% Compliant Human Resource Infrastructure</h3>
          <p class="opacity-75 small mb-0">We systematically audit every talent pipeline to meet global ethical sourcing standards.</p>
        </div>
        <div class="col-lg-6">
          <div class="hologram-display-box d-flex justify-content-around align-items-center flex-wrap gap-3">
            <div class="hologram-item"><i class="fa-solid fa-fingerprint fs-1 text-info mb-2"></i><span class="d-block text-white font-monospace small">VETTED BIOMETRICS</span></div>
            <div class="hologram-item"><i class="fa-solid fa-scale-balanced fs-1 text-info mb-2"></i><span class="d-block text-white font-monospace small">ILO COMPLIANT</span></div>
            <div class="hologram-item"><i class="fa-solid fa-shield-virus fs-1 text-info mb-2"></i><span class="d-block text-white font-monospace small">ZERO RISK</span></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- WHY CHOOSE US -->
<section class="mt-5 scroll-reveal">
  <div class="container">
    <div class="section-title">
      <h6 style="color:black;">{{ __('messages.why_choose_us') }}</h6>
      <h2>{{ __('messages.reliable_partner') }}</h2>
    </div>
    <div class="row g-4">
      <div class="col-lg-4 scroll-reveal"><div class="why-card"><i class="fa-solid fa-clock"></i><h5>{{ __('messages.fast_hiring') }}</h5><p>{{ __('messages.fast_hiring_desc') }}</p></div></div>
      <div class="col-lg-4 scroll-reveal delay-1"><div class="why-card"><i class="fa-solid fa-award"></i><h5>{{ __('messages.verified_pros') }}</h5><p>{{ __('messages.verified_pros_desc') }}</p></div></div>
      <div class="col-lg-4 scroll-reveal delay-2"><div class="why-card"><i class="fa-solid fa-headset"></i><h5>{{ __('messages.support_247') }}</h5><p>{{ __('messages.support_247_desc') }}</p></div></div>
    </div>
  </div>
</section>

<!-- PARTNERS -->
<section class="client-section scroll-reveal">
  <div class="container">
    <div class="section-subtitle">{{ __('messages.our_partnerships') }}</div>
    <h2 class="section-title">{{ __('messages.featured_clients') }}</h2>
    <div class="title-line"></div>
  </div>
  <div class="logo-slider">
    <div class="logo-track">
      <div class="logo-item"><img src="{{ asset('img/images.png') }}" alt="Client"></div>
      <div class="logo-item"><img src="https://upload.wikimedia.org/wikipedia/commons/2/2f/Google_2015_logo.svg" alt="Google"></div>
      <div class="logo-item"><img src="https://upload.wikimedia.org/wikipedia/commons/4/44/Microsoft_logo.svg" alt="Microsoft"></div>
      <div class="logo-item"><img src="https://upload.wikimedia.org/wikipedia/commons/5/51/IBM_logo.svg" alt="IBM"></div>
      <div class="logo-item"><img src="{{ asset('img/images.png') }}" alt="Client"></div>
      <div class="logo-item"><img src="https://upload.wikimedia.org/wikipedia/commons/2/2f/Google_2015_logo.svg" alt="Google"></div>
      <div class="logo-item"><img src="https://upload.wikimedia.org/wikipedia/commons/4/44/Microsoft_logo.svg" alt="Microsoft"></div>
      <div class="logo-item"><img src="https://upload.wikimedia.org/wikipedia/commons/5/51/IBM_logo.svg" alt="IBM"></div>
    </div>
  </div>
  <div class="client-btn">
    <a href="{{ route('projects') }}">{{ __('messages.view_all_clients') }} <i class="fa-solid fa-arrow-right"></i></a>
  </div>
</section>

<!-- STATS -->
<section class="stats py-5 scroll-reveal">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-3 col-md-6 text-center"><div class="stat-box"><h2>500+</h2><p>{{ __('messages.projects_completed') }}</p></div></div>
      <div class="col-lg-3 col-md-6 text-center"><div class="stat-box"><h2>120+</h2><p>{{ __('messages.company_clients') }}</p></div></div>
      <div class="col-lg-3 col-md-6 text-center"><div class="stat-box"><h2>2500+</h2><p>{{ __('messages.workers_supplied') }}</p></div></div>
      <div class="col-lg-3 col-md-6 text-center"><div class="stat-box"><h2>10+</h2><p>{{ __('messages.years_experience') }}</p></div></div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="scroll-reveal">
  <div class="container mt-5 mb-5">
    <div class="cta">
      <h2>{{ __('messages.cta_title') }}</h2>
      <a href="{{ route('contact') }}" class="hero-btn">{{ __('messages.contact_us') }}</a>
    </div>
  </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const revealElements = document.querySelectorAll('.scroll-reveal');
  const revealObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) { entry.target.classList.add('active'); observer.unobserve(entry.target); }
    });
  }, { root:null, threshold:0.12, rootMargin:'0px 0px -30px 0px' });
  revealElements.forEach(el => revealObserver.observe(el));

  window.addEventListener("scroll", function () {
    const navbar = document.querySelector(".navbar");
    if (window.scrollY > 50) navbar.classList.add("scrolled");
    else navbar.classList.remove("scrolled");
  });
});
</script>
@endpush
