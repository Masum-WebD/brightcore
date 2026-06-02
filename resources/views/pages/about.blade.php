@extends('layouts.app')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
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
                        On-Demand Manpower & <br><span class="text-gradient">Workforce</span> Support
                    </h1>
                    <p class="lead text-gray max-w-550 mb-4 reveal-slide-left delay-2">
                        Instantly scale your enterprise supply chain with our certified heavy transit vehicle operators,
                        premium warehouse crew, and technical cargo specialists across Qatar.
                    </p>
                    <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start gap-3 reveal-slide-left delay-3">
                        <a href="{{ route('contact') }}" class="btn btn-action-primary btn-lg px-4 py-3 fw-bold">Partner
                            With Us <i class="fa-solid fa-arrow-trend-up ms-2"></i></a>
                        <a href="#exp" class="btn btn-action-secondary btn-lg px-4 py-3 fw-bold">Explore Expertise</a>
                    </div>
                </div>
                <div class="col-lg-6 reveal-slide-right delay-2">
                    <div class="hero-visual-container position-relative">
                        <div class="main-visual-frame rounded-4 overflow-hidden position-relative shadow-2xl">
                            <img src="{{ asset('img/Qatar Archt..jpg (3).jpeg') }}" alt="Logistics Center" class="hero-img-zoom">
                            <div class="card-glass-overlay"></div>
                        </div>
                        <div class="floating-card card-top-left p-3 rounded-3 shadow-lg d-flex align-items-center gap-3">
                            <div class="floating-icon-box bg-cyan-soft rounded-3 text-cyan">
                                <i class="fa-solid fa-truck-ramp-box fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-white mb-0 text-sm">100% Compliant</h5>
                                <span class="text-white tiny-text">Global Sourcing Standards</span>
                            </div>
                        </div>
                        <div class="floating-card card-bottom-right p-3 rounded-3 shadow-lg d-flex align-items-center gap-3">
                            <div class="floating-icon-box bg-accent-soft rounded-3 text-accent">
                                <i class="fa-solid fa-user-shield fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-white mb-0 text-sm">Vetted Biometrics</h5>
                                <span class="text-white tiny-text">Zero Risk Deployment</span>
                            </div>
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

    <!-- CHAIRMAN -->
    <section class="py-5 bg-white overflow-hidden standard-section">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5 reveal-slide-left">
                    <div class="executive-frame position-relative rounded-4 shadow-lg overflow-hidden">
                        <img src="{{ asset('img/CEO.jpeg') }}" alt="CEO" class="img-fluid w-100 executive-img">
                        <div class="gold-gradient-layer"></div>
                        <div class="chairman-badge p-3 rounded-3 position-absolute shadow-md">
                            <h4 class="h6 fw-bold text-navy mb-1">Nasrin Sultana Sumi</h4>
                            <span class="text-uppercase tracking-wider tiny-text text-accent fw-semibold">CEO</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 ps-lg-5">
                    <div class="executive-content-box">
                        <h2 class="display-5 fw-bold text-navy mb-3 position-relative interactive-header-line pb-2 reveal-slide-right">
                            A Foundation of Excellence</h2>
                        <p class="text-muted leading-relaxed mb-5 mt-4 reveal-slide-right delay-1">
                            Founded by the esteemed Nasrin Sultana Sumi, Brightcore began with a vision to construct a stronger, more prosperous Qatar. Today, under the leadership of CEO Nasrin Sultana Sumi, we continue that legacy by pushing the boundaries of construction, engineering, and project management.
                        </p>
                        <div class="row g-4 text-center text-sm-start stats-counter-row">
                            <div class="col-sm-4 col-6 reveal-fade-up delay-1">
                                <div class="metric-item-block">
                                    <span class="display-5 fw-black text-navy d-block">1+</span>
                                    <span class="text-uppercase tracking-wider text-muted tiny-text fw-semibold">Years of Excellence</span>
                                </div>
                            </div>
                            <div class="col-sm-4 col-6 reveal-fade-up delay-2">
                                <div class="metric-item-block">
                                    <span class="display-5 fw-black text-navy d-block">100+</span>
                                    <span class="text-uppercase tracking-wider text-muted tiny-text fw-semibold">Projects Completed</span>
                                </div>
                            </div>
                            <div class="col-sm-4 col-12 reveal-fade-up delay-3">
                                <div class="metric-item-block">
                                    <span class="display-5 fw-black text-navy d-block">2000+</span>
                                    <span class="text-uppercase tracking-wider text-muted tiny-text fw-semibold">Skilled Workforce</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- JOURNEY -->
    <section class="py-5 position-relative overflow-hidden brand-journey-section">
        <div class="container py-5">
            <div class="text-center mb-5 journey-header-block reveal-fade-up">
                <span class="text-uppercase text-accent fw-bold tracking-wider small-text d-block mb-1">Our History</span>
                <h2 class="display-5 fw-bold text-white mb-3 position-relative draw-center-line pb-3">Our Journey Through Time</h2>
                <p class="text-muted-gray small mx-auto max-w-600 mt-2">
                    Key milestones that have marked our path from a promising start-up to an industry leader in Qatar's corporate recruitment and operational logistics landscape.
                </p>
            </div>
            <div class="modern-timeline-wrapper position-relative mt-5">
                <div class="timeline-vertical-spine"></div>
                <div class="row g-0 align-items-center mb-5 timeline-row-item timeline-block-left reveal-slide-left">
                    <div class="col-md-6 text-md-end pe-md-5 order-2 order-md-1">
                        <div class="journey-content-card p-4 rounded-3 shadow-sm border-0 position-relative">
                            <div class="hover-accent-strip"></div>
                            <h4 class="h5 fw-bold text-white mb-2">The Foundation</h4>
                            <p class="text-muted-gray small mb-0">Brightcore Trading & Contracting is established, laying the groundwork for a future of absolute excellence in local infrastructure execution.</p>
                        </div>
                    </div>
                    <div class="col-md-6 order-1 order-md-2 position-relative d-flex justify-content-md-start justify-content-center">
                        <div class="timeline-center-node"></div>
                    </div>
                </div>
                <div class="row g-0 align-items-center mb-5 timeline-row-item timeline-block-right reveal-slide-right">
                    <div class="col-md-6 position-relative d-flex justify-content-md-end justify-content-center">
                        <div class="timeline-center-node"></div>
                    </div>
                    <div class="col-md-6 text-md-start ps-md-5">
                        <div class="journey-content-card p-4 rounded-3 shadow-sm border-0 position-relative">
                            <div class="hover-accent-strip"></div>
                            <h4 class="h5 fw-bold text-white mb-2">Pioneering Projects</h4>
                            <p class="text-muted-gray small mb-0">Became a key partner in developing Qatar's core infrastructure, including schools, regional health centers, and electricity substations.</p>
                        </div>
                    </div>
                </div>
                <div class="row g-0 align-items-center mb-2 timeline-row-item timeline-block-left reveal-slide-left">
                    <div class="col-md-6 text-md-end pe-md-5 order-2 order-md-1">
                        <div class="journey-content-card p-4 rounded-3 shadow-md border-0 position-relative active-highlight-card">
                            <div class="hover-accent-strip bg-cyan-strip"></div>
                            <span class="journey-card-year fw-bold mb-2 d-inline-block text-cyan">Today</span>
                            <h4 class="h5 fw-bold text-pure-white mb-2">Leading the Future</h4>
                            <p class="text-muted-gray small mb-0">Actively contributing directly to the Qatar National Vision 2030 framework, recognized widely across the territory as a top strategic human resource asset vendor.</p>
                        </div>
                    </div>
                    <div class="col-md-6 order-1 order-md-2 position-relative d-flex justify-content-md-start justify-content-center">
                        <div class="timeline-center-node active-terminal-node"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- EXPERTISE -->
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
                <div class="col-lg-4 col-md-6 reveal-scale-in">
                    <div class="expertise-image-card rounded-4 shadow-sm position-relative overflow-hidden h-100">
                        <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?q=80&w=800" alt="Building Construction" class="expertise-card-img">
                        <div class="expertise-card-tint"></div>
                        <div class="expertise-card-body p-4 position-absolute w-100 bottom-0 start-0">
                            <div class="expertise-icon-wrapper mb-3 d-flex align-items-center justify-content-center rounded-3 bg-cyan-soft shadow-sm">
                                <i class="fa-solid fa-building text-cyan fs-4"></i>
                            </div>
                            <h3 class="h4 fw-bold text-pure-white mb-0 static-card-title">
                                {{ app()->getLocale() == 'ar' ? 'تشييد المباني' : 'Building Construction' }}
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 reveal-scale-in delay-1">
                    <div class="expertise-image-card rounded-4 shadow-sm position-relative overflow-hidden h-100">
                        <img src="https://images.unsplash.com/photo-1581094288338-2314dddb7ece?q=80&w=800" alt="Utilities & Infrastructure" class="expertise-card-img">
                        <div class="expertise-card-tint"></div>
                        <div class="expertise-card-body p-4 position-absolute w-100 bottom-0 start-0">
                            <div class="expertise-icon-wrapper mb-3 d-flex align-items-center justify-content-center rounded-3 bg-accent-soft shadow-sm">
                                <i class="fa-solid fa-gears text-accent-glow fs-4"></i>
                            </div>
                            <h3 class="h4 fw-bold text-pure-white mb-0 static-card-title">
                                {{ app()->getLocale() == 'ar' ? 'المرافق والبنية التحتية' : 'Utilities & Infrastructure' }}
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 reveal-scale-in delay-2">
                    <div class="expertise-image-card rounded-4 shadow-sm position-relative overflow-hidden h-100">
                        <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=800" alt="Facility Management" class="expertise-card-img">
                        <div class="expertise-card-tint"></div>
                        <div class="expertise-card-body p-4 position-absolute w-100 bottom-0 start-0">
                            <div class="expertise-icon-wrapper mb-3 d-flex align-items-center justify-content-center rounded-3 bg-cyan-soft shadow-sm">
                                <i class="fa-solid fa-shield-halved text-cyan fs-4"></i>
                            </div>
                            <h3 class="h4 fw-bold text-pure-white mb-0 static-card-title">
                                {{ app()->getLocale() == 'ar' ? 'إدارة المرافق' : 'Facility Management' }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- WHY CHOOSE US -->
    <section class="py-5 bg-white position-relative overflow-hidden">
        <div class="container py-4">
            <div class="section-title text-center mb-5 reveal-fade-up">
                <h6 class="text-uppercase fw-bold tracking-wider mb-2" style="color: #8A1538;">{{ __('messages.why_choose_us') }}</h6>
                <h2 class="fw-bold text-dark">{{ __('messages.reliable_partner') }}</h2>
            </div>
            <div class="row g-4 mt-2">
                <div class="col-lg-4 reveal-slide-left">
                    <div class="why-card p-4 rounded-4 shadow-sm h-100">
                        <div class="why-icon-box mb-3"><i class="fa-solid fa-clock"></i></div>
                        <h5 class="fw-bold my-3">{{ __('messages.fast_hiring') }}</h5>
                        <p class="text-muted small mb-0">{{ __('messages.fast_hiring_desc') }}</p>
                    </div>
                </div>
                <div class="col-lg-4 reveal-slide-left delay-1">
                    <div class="why-card p-4 rounded-4 shadow-sm h-100">
                        <div class="why-icon-box mb-3"><i class="fa-solid fa-award"></i></div>
                        <h5 class="fw-bold my-3">{{ __('messages.verified_pros') }}</h5>
                        <p class="text-muted small mb-0">{{ __('messages.verified_pros_desc') }}</p>
                    </div>
                </div>
                <div class="col-lg-4 reveal-slide-left delay-2">
                    <div class="why-card p-4 rounded-4 shadow-sm h-100">
                        <div class="why-icon-box mb-3"><i class="fa-solid fa-headset"></i></div>
                        <h5 class="fw-bold my-3">{{ __('messages.support_247') }}</h5>
                        <p class="text-muted small mb-0">{{ __('messages.support_247_desc') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="mt-5 mb-5 bg-white">
        <div class="container bg-white">
            <div class="cta reveal-fade-up p-5 rounded-4 text-center">
                <h2 class="fw-bold mb-4 reveal-fade-up delay-1">
                    {{ __('messages.cta_title') }}
                </h2>
                <div class="reveal-fade-up delay-2">
                    <a href="{{ route('contact') }}" class="hero-btn px-5 py-3 fw-bold d-inline-block">
                        {{ __('messages.contact_us') }} <i class="fa-solid fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const scrollObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("scroll-animated");
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                root: null,
                rootMargin: "-20px 0px -40px 0px",
                threshold: 0.15
            });
            document.querySelectorAll(".reveal-fade-up, .reveal-scale-in, .reveal-slide-left, .reveal-slide-right")
                .forEach(el => scrollObserver.observe(el));
            window.addEventListener("scroll", function() {
                const navbar = document.querySelector(".navbar");
                if (window.scrollY > 50) navbar.classList.add("scrolled");
                else navbar.classList.remove("scrolled");
            });
        });
    </script>
@endpush
