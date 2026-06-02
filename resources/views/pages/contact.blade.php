@extends('layouts.app')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/contact.css') }}">
@endpush

@section('content')

<!-- HERO -->
<header class="contact-header">
  <div class="container">
    <h1 class="display-4 fw-bold text-white">{{ __('messages.contact_title') }}</h1>
    <p class="lead mx-auto mt-3 opacity-75 text-white" style="max-width:680px;font-size:1rem;">
      {{ __('messages.contact_desc') }}
    </p>
    <div class="accent-bar"></div>
  </div>
</header>

<!-- CONTACT SECTION -->
<section class="py-5 bg-light overflow-hidden">
  <div class="container py-2">

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row g-4 mb-5">

      <!-- Info Card -->
      <div class="col-lg-5 reveal-slide-left">
        <div class="info-card">
          <h3 class="fw-bold text-dark mb-4" style="font-size:1.4rem;">{{ __('messages.contact_info') }}</h3>

          <div class="info-item">
            <div class="info-icon-box"><i class="fa-solid fa-location-dot"></i></div>
            <div class="info-content">
              <h5>{{ __('messages.our_location') }}</h5>
              <p>{{ app()->getLocale() == 'ar' ? ($settings['address_ar'] ?? '') : ($settings['address_en'] ?? '') }}</p>
            </div>
          </div>

          <div class="info-item">
            <div class="info-icon-box"><i class="fa-solid fa-phone"></i></div>
            <div class="info-content">
              <h5>{{ __('messages.call_us') }}</h5>
              <p>{{ $settings['phone'] ?? '+70494524' }}
                <br>
                +974 6670 8653
              </p>
            </div>
          </div>

          <div class="info-item">
            <div class="info-icon-box"><i class="fa-solid fa-envelope"></i></div>
            <div class="info-content">
              <h5>{{ __('messages.email_us') }}</h5>
              <p>{{ $settings['email'] ?? 'info@brightcore.qa' }}</p>
            </div>
          </div>

          <div class="info-item">
            <div class="info-icon-box"><i class="fa-solid fa-clock"></i></div>
            <div class="info-content w-100">
              <h5>{{ __('messages.working_hours') }}</h5>
              <ul class="working-hours-list mt-2">
                <li><span>Saturday – Wednesday:</span><span class="fw-semibold text-dark">10:00 AM – 10:00 PM</span></li>
              </ul>
            </div>
          </div>

          <div class="contact-socials">
            <a href="{{ $settings['facebook'] ?? '#' }}" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="{{ $settings['tiktok'] ?? '#' }}" target="_blank"><i class="fa-brands fa-tiktok"></i></a>
            <a href="{{ $settings['instagram'] ?? '#' }}" target="_blank"><i class="fa-brands fa-instagram"></i></a>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="col-lg-7 reveal-slide-right">
        <div class="form-card">
          <h3 class="fw-bold text-dark mb-4" style="font-size:1.4rem;">{{ __('messages.send_message') }}</h3>

          <form action="{{ route('contact.submit') }}" method="POST" id="contactSubmissionForm">
            @csrf
            <div class="row">
              <div class="col-md-6">
                <div class="form-group-custom">
                  <label class="form-label-custom" for="inputName">{{ __('messages.your_name') }}</label>
                  <input type="text" id="inputName" name="name" class="form-control-custom @error('name') is-invalid @enderror" placeholder="e.g. John Doe" value="{{ old('name') }}" required/>
                  @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group-custom">
                  <label class="form-label-custom" for="inputCompany">{{ __('messages.company_name') }}</label>
                  <input type="text" id="inputCompany" name="company" class="form-control-custom" placeholder="e.g. Enterprise Solutions LLC" value="{{ old('company') }}"/>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group-custom">
                  <label class="form-label-custom" for="inputEmail">{{ __('messages.email_address') }}</label>
                  <input type="email" id="inputEmail" name="email" class="form-control-custom @error('email') is-invalid @enderror" placeholder="e.g. contact@company.com" value="{{ old('email') }}" required/>
                  @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group-custom">
                  <label class="form-label-custom" for="inputPhone">{{ __('messages.phone_number') }}</label>
                  <input type="tel" id="inputPhone" name="phone" class="form-control-custom" placeholder="e.g. +974 4488 0468" value="{{ old('phone') }}"/>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group-custom">
                  <label class="form-label-custom" for="inputAddress">{{ __('messages.your_address') }}</label>
                  <input type="text" id="inputAddress" name="address" class="form-control-custom" placeholder="e.g. Zone 35, Doha, Qatar" value="{{ old('address') }}"/>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group-custom">
                  <label class="form-label-custom" for="inputMessage">{{ __('messages.message') }}</label>
                  <textarea id="inputMessage" name="message" class="form-control-custom @error('message') is-invalid @enderror" rows="4" placeholder="Describe your construction or manpower requirements..." required>{{ old('message') }}</textarea>
                  @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
              </div>
              <div class="col-12 mt-2">
                <button type="submit" class="btn-submit-custom">
                  {{ __('messages.submit_btn') }} <i class="fa-solid fa-paper-plane ms-2"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

    </div>

    <!-- Map -->
    <div class="row mt-5 reveal-fade-up">
      <div class="col-12">
        <div class="map-wrapper">
          <iframe src="https://maps.google.com/maps?q=25.274381637573242,51.53168487548828&z=17&output=embed" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
    </div>

  </div>
</section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  const contactScrollObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('active'); observer.unobserve(entry.target); } });
  }, { root:null, threshold:0.05, rootMargin:'0px 0px -30px 0px' });
  document.querySelectorAll('.reveal-fade-up,.reveal-slide-left,.reveal-slide-right').forEach(el => contactScrollObserver.observe(el));
  window.addEventListener("scroll", function () {
    const navbar = document.querySelector(".navbar");
    if (window.scrollY > 50) navbar.classList.add("scrolled"); else navbar.classList.remove("scrolled");
  });
});
</script>
@endpush
