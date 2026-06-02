@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/project.css') }}">
@endpush

@section('content')

<!-- HERO -->
<header class="portfolio-header reveal-clip-header">
  <div class="container">
    <span class="text-uppercase tracking-wider fw-semibold small d-block" style="color:#ffc107;">Excellence In Execution</span>
    <h1 class="display-5 fw-bold mt-2">Building the Foundations of Tomorrow</h1>
    <p class="lead mx-auto mt-3 opacity-75" style="max-width:650px;font-size:1rem;">
      Explore our structural enterprise portfolio across commercial, administrative, industrial, and infrastructure frameworks across Qatar.
    </p>
  </div>
</header>

<!-- PROJECTS GRID (Dynamic) -->
<section class="py-5 bg-light overflow-hidden">
  <div class="container py-2">

    <!-- Filter Buttons -->
    <div class="row mb-5 reveal-fade-up">
      <div class="col-12 text-center">
        <button class="filter-btn active" data-filter="all">{{ __('messages.all_projects') }}</button>
        <button class="filter-btn" data-filter="commercial">{{ __('messages.filter_construction') }}</button>
        <button class="filter-btn" data-filter="industrial">{{ __('messages.filter_infrastructure_civil') }}</button>
        <button class="filter-btn" data-filter="infrastructure">{{ __('messages.filter_mep') }}</button>
        <button class="filter-btn" data-filter="infrastructure">{{ __('messages.filter_hospitality') }}</button>
        <button class="filter-btn" data-filter="infrastructure">{{ __('messages.filter_transport_delivery') }}</button>
        <button class="filter-btn" data-filter="infrastructure">{{ __('messages.filter_equipment_operators') }}</button>
      </div>
    </div>

    <div class="row g-4 justify-content-center reveal-stagger-container" id="portfolio-grid">
      @foreach($projects as $project)
      <div class="col-lg-4 col-md-6 portfolio-item reveal-stagger-item" data-category="{{ $project->category }}">
        <div class="project-card">
          <div class="project-img-wrapper">
            <span class="badge-status">{{ app()->getLocale() == 'ar' ? $project->status_ar : $project->status_en }}</span>
            <span class="badge-category">{{ __('messages.category_' . $project->category) }}</span>
            <img src="{{ $project->image_url }}" alt="{{ app()->getLocale() == 'ar' ? $project->title_ar : $project->title_en }}">
          </div>
          <div class="project-body">
            <div class="project-location"><i class="fa-solid fa-location-dot me-2"></i>{{ app()->getLocale() == 'ar' ? $project->location_ar : $project->location_en }}</div>
            <h4 class="project-title">{{ app()->getLocale() == 'ar' ? $project->title_ar : $project->title_en }}</h4>
            <p class="project-desc">{{ app()->getLocale() == 'ar' ? $project->description_ar : $project->description_en }}</p>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- HISTORICAL ARCHIVE -->
<section class="py-5 bg-white overflow-hidden">
  <div class="container py-3">
    <div class="row align-items-end mb-4">
      <div class="col-md-8 reveal-slide-left">
        <h3 class="fw-bold text-dark">{{ __('messages.project_archive') }}</h3>
        <p class="text-muted small mb-md-0">{{ __('messages.project_archive_desc') }}</p>
      </div>
    </div>
    <div class="table-responsive reveal-fade-up" style="transition-delay:.2s;">
      <table class="archive-table">
        <thead>
          <tr>
            <th>{{ __('messages.project_nomenclature') }}</th>
            <th>{{ __('messages.authorized_partner_client') }}</th>
          </tr>
        </thead>
        <tbody>
          <tr><td class="fw-semibold">{{ __('messages.archive_project_1') }}</td><td>..</td></tr>
          <tr><td class="fw-semibold">{{ __('messages.archive_project_2') }}</td><td>..</td></tr>
          <tr><td class="fw-semibold">{{ __('messages.archive_project_3') }}</td><td>..</td></tr>
          <tr><td class="fw-semibold">{{ __('messages.archive_project_4') }}</td><td>..</td></tr>
          <tr><td class="fw-semibold">{{ __('messages.archive_project_5') }}</td><td>..</td></tr>
          <tr><td class="fw-semibold">{{ __('messages.archive_project_6') }}</td><td>..</td></tr>
          <tr><td class="fw-semibold">{{ __('messages.archive_project_7') }}</td><td>..</td></tr>
          <tr><td class="fw-semibold">{{ __('messages.archive_project_8') }}</td><td>..</td></tr>
          <tr><td class="fw-semibold">{{ __('messages.archive_project_9') }}</td><td>..</td></tr>
          <tr><td class="fw-semibold">{{ __('messages.archive_project_10') }}</td><td>..</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-5 bg-light overflow-hidden">
  <div class="container">
    <div class="cta text-center p-5 rounded-4 shadow-sm reveal-fade-up" style="background:var(--primary-maroon);color:#ffffff;">
      <h2 class="fw-bold mb-3">Launch Your Enterprise Project Framework With Us</h2>
      <p class="opacity-75 small mb-4 mx-auto" style="max-width:500px;">Connect directly with our operations team to secure custom-vetted international crews and project management manpower.</p>
      <a href="{{ route('contact') }}" class="btn btn-light fw-bold px-4 py-2 rounded-pill" style="color:var(--primary-maroon);">{{ __('messages.contact_us') }}</a>
    </div>
  </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const scrollObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('active'); observer.unobserve(entry.target); } });
  }, { root:null, threshold:0.08, rootMargin:'0px 0px -40px 0px' });
  document.querySelectorAll('.reveal-fade-up,.reveal-clip-header,.reveal-slide-left,.reveal-stagger-item').forEach(t => scrollObserver.observe(t));

  // Filter
  const filterButtons = document.querySelectorAll('.filter-btn');
  const galleryItems  = document.querySelectorAll('.portfolio-item');
  filterButtons.forEach(button => {
    button.addEventListener('click', () => {
      filterButtons.forEach(btn => btn.classList.remove('active'));
      button.classList.add('active');
      const selectedFilter = button.getAttribute('data-filter');
      galleryItems.forEach(item => {
        if (selectedFilter === 'all' || item.getAttribute('data-category') === selectedFilter) {
          item.style.display = 'block';
          setTimeout(() => { item.style.opacity='1'; item.style.transform='scale(1) translateY(0)'; }, 15);
        } else {
          item.style.opacity = '0'; item.style.transform = 'scale(.92) translateY(20px)';
          setTimeout(() => { item.style.display='none'; }, 400);
        }
      });
    });
  });

  window.addEventListener("scroll", function () {
    const navbar = document.querySelector(".navbar");
    if (window.scrollY > 50) navbar.classList.add("scrolled"); else navbar.classList.remove("scrolled");
  });
});
</script>
@endpush
