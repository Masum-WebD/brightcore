@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/about.css') }}">
<link rel="stylesheet" href="{{ asset('css/service.css') }}">
@endpush

@section('content')

<!-- HERO -->
<section class="dynamic-hero d-flex align-items-center position-relative overflow-hidden">
  <div class="hero-bg-wrapper">
    <div class="hero-bg-graphic overlay-dark"></div>
    <div class="hero-moving-grid"></div>
    <div class="glow-orb orb-1"></div>
    <div class="glow-orb orb-2"></div>
  </div>
  <div class="container position-relative z-2 py-5">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 text-center text-lg-start text-white">
        <div class="badge-wrapper mb-3 reveal-slide-left">
          <span class="badge bg-glass px-3 py-2 text-uppercase tracking-widest fw-semibold text-cyan">
            <i class="fa-solid fa-circle-nodes me-2 pulse-icon"></i>Architecting Workforce Solutions
          </span>
        </div>
        <h1 class="display-3 fw-black text-white lh-1 mb-3 reveal-slide-left delay-1">
          Powering Industries With <br><span class="text-gradient">Skilled</span> Manpower
        </h1>
        <p class="lead text-gray max-w-550 mb-4 reveal-slide-left delay-2">
          Instantly scale your enterprise supply chain with our certified heavy transit vehicle operators, premium warehouse crew, and technical cargo specialists across Qatar.
        </p>
        <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start gap-3 reveal-slide-left delay-3">
          <a href="{{ route('contact') }}" class="btn btn-action-primary btn-lg px-4 py-3 fw-bold">Partner With Us <i class="fa-solid fa-arrow-trend-up ms-2"></i></a>
          <a href="{{ route('projects') }}" class="btn btn-action-secondary btn-lg px-4 py-3 fw-bold">{{ __('messages.nav_projects') }}</a>
        </div>
      </div>
      <div class="col-lg-6 reveal-slide-right delay-2">
        <div class="hero-visual-container position-relative">
          <div class="main-visual-frame rounded-4 overflow-hidden position-relative shadow-2xl">
            <img src="{{ asset('img/qatar-steel-workers-.jpg.jpeg') }}" alt="Logistics Center" class="hero-img-zoom">
            <div class="card-glass-overlay"></div>
          </div>
          <div class="floating-card card-top-left p-3 rounded-3 shadow-lg d-flex align-items-center gap-3">
            <div class="floating-icon-box bg-cyan-soft rounded-3 text-cyan"><i class="fa-solid fa-truck-ramp-box fs-4"></i></div>
            <div><h5 class="fw-bold text-white mb-0 text-sm">100% Compliant</h5><span class="text-white tiny-text">Global Sourcing Standards</span></div>
          </div>
          <div class="floating-card card-bottom-right p-3 rounded-3 shadow-lg d-flex align-items-center gap-3">
            <div class="floating-icon-box bg-accent-soft rounded-3 text-accent"><i class="fa-solid fa-user-shield fs-4"></i></div>
            <div><h5 class="fw-bold text-white mb-0 text-sm">Vetted Biometrics</h5><span class="text-white tiny-text">Zero Risk Deployment</span></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="hero-curve-bottom">
    <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 1200" preserveAspectRatio="none">
      <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,42.4V0Z" class="shape-fill"></path>
    </svg>
  </div>
</section>

<!-- OUR EXPERTISE YOUR VISION (Dynamic from DB) -->
<section class="py-5 bg-white position-relative overflow-hidden industry-expertise-section" id="exp">
  <div class="container py-5">
    <div class="text-center mb-5 vision-header-block reveal-fade-up">
      <h2 class="display-5 fw-bold text-navy mb-3 position-relative draw-center-line pb-3">
        {{ __('messages.expertise_vision_title') }}
      </h2>
      <p class="text-muted small mx-auto max-w-600 mt-2">
        {{ __('messages.expertise_vision_desc') }}
      </p>
    </div>

    <div class="row g-4 mt-2 justify-content-center">
      @foreach($expertise as $index => $item)
      <div class="col-lg-4 col-md-6 reveal-scale-in {{ $index > 0 ? 'delay-' . min($index, 3) : '' }}">
        <div class="expertise-image-card rounded-4 shadow-sm position-relative overflow-hidden h-100">
          <img src="{{ $item->image_url }}" alt="{{ app()->getLocale() == 'ar' ? $item->title_ar : $item->title_en }}" class="expertise-card-img">
          <div class="expertise-card-tint"></div>
          <div class="expertise-card-body p-4 position-absolute w-100 bottom-0 start-0">
            <div class="expertise-icon-wrapper mb-3 d-flex align-items-center justify-content-center rounded-3 bg-cyan-soft shadow-sm">
              <!-- <i class="fa-solid fa-building text-cyan fs-4"></i> -->
            </div>
            <h3 class="h4 fw-bold text-pure-white mb-0 static-card-title">
              {{ app()->getLocale() == 'ar' ? $item->title_ar : $item->title_en }}
            </h3>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- OUR SERVICES -->
<section class="services mt-5 mb-5">
  <div class="container">
    <div class="section-title text-center reveal-fade-up">
      <h6 class="service-h6">{{ __('messages.our_services') }}</h6>
      <h2>{{ __('messages.complete_workforce') }}</h2>
    </div>
    <div class="row g-4">
      <div class="col-lg-4 col-md-6 mb-4 reveal-fade-up"><div class="service-card"><i class="fa-solid fa-trowel-bricks"></i><h4>General Contracting</h4><p>Comprehensive construction management, site supervision, and turnkey execution for structural projects.</p></div></div>
      <div class="col-lg-4 col-md-6 mb-4 reveal-fade-up delay-1"><div class="service-card"><i class="fa-solid fa-arrow-up-right-from-square"></i><h4>Trading Services</h4><p>Reliable commercial trade, material sourcing, and global supply chain partnerships tailored to your scale.</p></div></div>
      <div class="col-lg-4 col-md-6 mb-4 reveal-fade-up delay-2"><div class="service-card"><i class="fa-solid fa-screwdriver-wrench"></i><h4>Maintenance</h4><p>Proactive and reactive facility management, routine systems checkups, and industrial asset upkeep.</p></div></div>
      <div class="col-lg-4 col-md-6 mb-4 reveal-fade-up delay-3"><div class="service-card"><i class="fa-solid fa-cart-flatbed"></i><h4>Procurement</h4><p>Strategic B2B sourcing, contract negotiation, and end-to-end delivery management of high-grade assets.</p></div></div>
      <div class="col-lg-4 col-md-6 mb-4 reveal-fade-up"><div class="service-card"><i class="fa-solid fa-industry"></i><h4>Industrial Solutions</h4><p>Advanced engineering talent, heavy plant support, and highly specialized technicians for manufacturing sectors.</p></div></div>
      <div class="col-lg-4 col-md-6 mb-4 reveal-fade-up delay-1"><div class="service-card"><i class="fa-solid fa-truck-ramp-box"></i><h4>Supply Services</h4><p>On-demand material delivery, bulk logistical execution, and streamlined inventory movement resources.</p></div></div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="container mt-5 mb-5 reveal-scale-in">
  <div class="cta">
    <h2>{{ __('messages.cta_title') }}</h2>
    <a href="{{ route('contact') }}" class="hero-btn">{{ __('messages.contact_us') }}</a>
  </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
  const scrollObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add("scroll-animated"); observer.unobserve(entry.target); } });
  }, { root:null, rootMargin:"-20px 0px -40px 0px", threshold:0.15 });
  document.querySelectorAll(".reveal-fade-up, .reveal-scale-in, .reveal-slide-left, .reveal-slide-right").forEach(el => scrollObserver.observe(el));
  window.addEventListener("scroll", function () {
    const navbar = document.querySelector(".navbar");
    if (window.scrollY > 50) navbar.classList.add("scrolled"); else navbar.classList.remove("scrolled");
  });
});
</script>
@endpush
