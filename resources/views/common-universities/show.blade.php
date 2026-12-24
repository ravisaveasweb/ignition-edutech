<link rel="stylesheet" href="{{ asset('css/common-universities/common-university-show.css') }}">

<x-frontend-header />
<x-study-india-header />

<main class="cu-profile-page">

    {{-- HERO --}}
    <section {{-- class="cu-profile-hero"
        @if ($university->hero_image)
            style="--cu-hero-image:url('{{ asset($university->hero_image) }}');"
        @else
            style="--cu-hero-image:url('{{ asset('img/campus/legacy-excellence.jpg') }}');"
        @endif --}} class="cu-profile-hero"
        style="--cu-hero-image: url('{{ !empty($university->hero_image)
            ? (str_starts_with($university->hero_image, 'http://') || str_starts_with($university->hero_image, 'https://')
                ? $university->hero_image
                : (str_starts_with($university->hero_image, 'img/') || str_starts_with($university->hero_image, 'storage/')
                    ? asset($university->hero_image)
                    : asset('storage/' . ltrim(str_replace('storage/', '', $university->hero_image), '/'))))
            : asset('img/campus/legacy-excellence.jpg') }}');">

        {{-- <div class="cu-profile-hero-overlay"></div> --}}

        <div class="cu-profile-container cu-profile-hero-layout">

            <div class="cu-profile-hero-content">

                {{-- @if ($university->logo)
                    <div class="cu-profile-logo">
                        <img src="{{ asset($university->logo) }}" alt="{{ $university->name }}">
                    </div>
                @endif --}}

                @if (!empty($university->logo))
                    <div class="cu-profile-logo">
                        <img src="{{ str_starts_with($university->logo, 'http://') || str_starts_with($university->logo, 'https://')
                            ? $university->logo
                            : (str_starts_with($university->logo, 'img/') || str_starts_with($university->logo, 'storage/')
                                ? asset($university->logo)
                                : asset('storage/' . ltrim(str_replace('storage/', '', $university->logo), '/'))) }}"
                            alt="{{ $university->name }} Logo" loading="lazy">
                    </div>
                @endif

                <span class="cu-profile-eyebrow">
                    {{ $university->education_type ?: 'UNIVERSITY PROFILE' }}
                </span>

                <h1>
                    {{ $university->name }}
                    @if ($university->education_type)
                        {{ $university->education_type }}
                    @endif
                </h1>

                @if ($university->about_title)
                    <h2>
                        {{ $university->about_title }}
                    </h2>
                @else
                    <h2>
                        Build Your Future With Flexible, Industry-Oriented Education
                    </h2>
                @endif

                @if ($university->short_description)
                    <p class="cu-profile-hero-description">
                        {{ $university->short_description }}
                    </p>
                @endif

                <div class="cu-profile-hero-actions">

                    <a href="#cu-profile-programs" class="cu-profile-btn cu-profile-btn-primary">
                        Explore Programs
                        <span>→</span>
                    </a>

                    <a href="javascript:void(0)" class="cu-profile-btn cu-profile-btn-outline ign-enquiry-popup-trigger"
                        data-source="{{ $university->name }}" data-enquiry-type="Counselling">
                        Get Free Counselling
                    </a>

                </div>

            </div> {{-- Close .cu-profile-hero-content --}}

            {{-- Hero Enquiry Panel --}}
            <aside class="cu-profile-hero-side">

                <div class="cu-profile-enquiry-card">

                    <span class="cu-profile-card-kicker">
                        ADMISSION GUIDANCE
                    </span>

                    <h3>
                        Find the Right Program for Your Future
                    </h3>

                    <p>
                        Get assistance with program selection, eligibility
                        and the admission process.
                    </p>

                    <a href="javascript:void(0)"
                        class="cu-profile-btn cu-profile-btn-primary cu-profile-btn-full ign-enquiry-popup-trigger"
                        data-source="{{ $university->name }}" data-enquiry-type="Counselling">
                        Get Free Counselling
                        <span>→</span>
                    </a>

                    <div class="cu-profile-enquiry-note">
                        <span>✓</span>
                        Personalised program guidance
                    </div>

                    <div class="cu-profile-enquiry-note">
                        <span>✓</span>
                        Eligibility assistance
                    </div>

                    <div class="cu-profile-enquiry-note">
                        <span>✓</span>
                        Admission support
                    </div>

                </div>

            </aside>

        </div>

    </section>

    {{-- HIGHLIGHT STRIP --}}
    <section class="cu-profile-highlight-strip">

        <div class="cu-profile-container">

            <div class="cu-profile-highlight-grid">

                @if ($university->recognitions->count())

                    @foreach ($university->recognitions->take(4) as $recognition)
                        <div class="cu-profile-highlight-item">

                            <div class="cu-profile-highlight-icon">
                                {{-- 
                                @if ($recognition->logo)
                                    <img src="{{ asset($recognition->logo) }}" alt="{{ $recognition->title }}"
                                        loading="lazy">
                                @else
                                    ✓
                                @endif --}}

                                @if (!empty($recognition->logo))
                                    <img src="{{ str_starts_with($recognition->logo, 'http://') || str_starts_with($recognition->logo, 'https://')
                                        ? $recognition->logo
                                        : (str_starts_with($recognition->logo, 'img/') || str_starts_with($recognition->logo, 'storage/')
                                            ? asset($recognition->logo)
                                            : asset('storage/' . ltrim(str_replace('storage/', '', $recognition->logo), '/'))) }}"
                                        alt="{{ $recognition->title }}" loading="lazy">
                                @else
                                    ✓
                                @endif

                            </div>

                            <div>
                                <strong>
                                    {{ $recognition->title }}
                                </strong>

                                @if ($recognition->description)
                                    <span>
                                        {{ $recognition->description }}
                                    </span>
                                @else
                                    <span>
                                        Recognised University
                                    </span>
                                @endif
                            </div>

                        </div>
                    @endforeach
                @else
                    <div class="cu-profile-highlight-item">
                        <div class="cu-profile-highlight-icon">✓</div>
                        <div>
                            <strong>Recognised University</strong>
                            <span>Trusted academic institution</span>
                        </div>
                    </div>

                    <div class="cu-profile-highlight-item">
                        <div class="cu-profile-highlight-icon">✓</div>
                        <div>
                            <strong>Flexible Learning</strong>
                            <span>Designed around student needs</span>
                        </div>
                    </div>

                    <div class="cu-profile-highlight-item">
                        <div class="cu-profile-highlight-icon">✓</div>
                        <div>
                            <strong>Career Focused</strong>
                            <span>Industry-oriented education</span>
                        </div>
                    </div>

                    <div class="cu-profile-highlight-item">
                        <div class="cu-profile-highlight-icon">✓</div>
                        <div>
                            <strong>Expert Guidance</strong>
                            <span>Support throughout admission</span>
                        </div>
                    </div>

                @endif

            </div>

        </div>

    </section>

    {{-- ABOUT --}}
    <section id="cu-profile-about" class="cu-profile-section cu-profile-about-section">

        <div class="cu-profile-container">

            <div class="cu-profile-about-heading">

                <span class="cu-profile-section-label">
                    ABOUT THE UNIVERSITY
                </span>

                <h2>
                    {{ $university->about_title ?: 'Why Choose ' . $university->name }}
                </h2>

            </div>

            <div class="cu-profile-about-layout">

                <div class="cu-profile-about-image">

                    {{-- @if ($university->about_image)
                        <img src="{{ asset($university->about_image) }}" alt="About {{ $university->name }}"
                            loading="lazy">
                    @elseif($university->hero_image)
                        <img src="{{ asset($university->hero_image) }}" alt="{{ $university->name }}" loading="lazy">
                    @else
                        <div class="cu-profile-image-placeholder">
                            {{ $university->name }}
                        </div>
                    @endif --}}


                    @if (!empty($university->about_image))
                        <img src="{{ str_starts_with($university->about_image, 'http://') || str_starts_with($university->about_image, 'https://')
                            ? $university->about_image
                            : (str_starts_with($university->about_image, 'img/') || str_starts_with($university->about_image, 'storage/')
                                ? asset($university->about_image)
                                : asset('storage/' . ltrim(str_replace('storage/', '', $university->about_image), '/'))) }}"
                            alt="About {{ $university->name }}" loading="lazy">
                    @elseif (!empty($university->hero_image))
                        <img src="{{ str_starts_with($university->hero_image, 'http://') || str_starts_with($university->hero_image, 'https://')
                            ? $university->hero_image
                            : (str_starts_with($university->hero_image, 'img/') || str_starts_with($university->hero_image, 'storage/')
                                ? asset($university->hero_image)
                                : asset('storage/' . ltrim(str_replace('storage/', '', $university->hero_image), '/'))) }}"
                            alt="{{ $university->name }}" loading="lazy">
                    @else
                        <div class="cu-profile-image-placeholder">
                            {{ $university->name }}
                        </div>
                    @endif

                    <div class="cu-profile-image-badge">

                        <strong>
                            {{ $university->program_count ?: $university->programs->count() }}
                        </strong>

                        <span>
                            Programs & Learning Options
                        </span>

                    </div>

                </div>

                <div class="cu-profile-about-content">

                    @if ($university->about_intro)
                        <p class="cu-profile-lead">
                            {{ $university->about_intro }}
                        </p>
                    @endif

                    @if ($university->about_content)
                        <div class="cu-profile-about-text">
                            {{-- {!! nl2br(e($university->about_content)) !!} --}}
                            {!! $university->about_content !!}
                        </div>
                    @endif

                    <div class="cu-profile-about-facts">

                        @if ($university->established_year)
                            <div>
                                <span>Established</span>
                                <strong>{{ $university->established_year }}</strong>
                            </div>
                        @endif

                        @if ($university->location)
                            <div>
                                <span>Location</span>
                                <strong>{{ $university->location }}</strong>
                            </div>
                        @endif

                        @if ($university->mode)
                            <div>
                                <span>Learning Mode</span>
                                <strong>{{ $university->mode }}</strong>
                            </div>
                        @endif

                        @if ($university->education_type)
                            <div>
                                <span>Education Type</span>
                                <strong>{{ $university->education_type }}</strong>
                            </div>
                        @endif

                    </div>

                </div>

            </div>

        </div>

    </section>

    {{-- WHY CHOOSE --}}
    @if ($university->benefits->count())

        <section class="cu-profile-section cu-profile-why-section">

            <div class="cu-profile-container">

                <div class="cu-profile-section-heading cu-profile-centered-heading">

                    <span class="cu-profile-section-label">
                        WHY CHOOSE {{ strtoupper($university->name) }}
                    </span>

                    <h2>
                        Build Your Future With the Right University
                    </h2>

                    <p>
                        Explore the advantages that make this university
                        a strong choice for your academic and career goals.
                    </p>

                </div>

                <div class="cu-profile-why-grid">

                    @foreach ($university->benefits as $index => $benefit)
                        <article class="cu-profile-why-card">

                            <div class="cu-profile-why-image">

                                {{-- @if ($benefit->icon)
                                    <img src="{{ asset($benefit->icon) }}" alt="{{ $benefit->title }}" loading="lazy">
                                @else
                                    <span>
                                        {{ sprintf('%02d', $index + 1) }}
                                    </span>
                                @endif --}}

                                @if ($benefit->icon)
                                    <img src="{{ str_starts_with($benefit->icon, 'http://') || str_starts_with($benefit->icon, 'https://')
                                        ? $benefit->icon
                                        : (str_starts_with($benefit->icon, 'img/') || str_starts_with($benefit->icon, 'storage/')
                                            ? asset($benefit->icon)
                                            : asset('storage/' . ltrim($benefit->icon, '/'))) }}"
                                        alt="{{ $benefit->title }}" loading="lazy">
                                @else
                                    <span>
                                        {{ sprintf('%02d', $index + 1) }}
                                    </span>
                                @endif

                            </div>

                            <div class="cu-profile-why-content">

                                <span class="cu-profile-card-number">
                                    {{ sprintf('%02d', $index + 1) }}
                                </span>

                                <h3>
                                    {{ $benefit->title }}
                                </h3>

                                @if ($benefit->description)
                                    <p>
                                        {{ $benefit->description }}
                                    </p>
                                @endif

                            </div>

                        </article>
                    @endforeach

                </div>

            </div>

        </section>

    @endif

    {{-- PROGRAMS --}}
    @if ($university->programs->count())

        <section id="cu-profile-programs" class="cu-profile-section cu-profile-program-section">

            <div class="cu-profile-container">

                <div class="cu-profile-section-heading cu-profile-program-heading">

                    <div>

                        <span class="cu-profile-section-label">
                            PROGRAM OFFERINGS
                        </span>
                        <h2>
                            Explore Programs Offered by {{ $university->name }}
                        </h2>

                        <p>
                            Find programs designed around your academic,
                            professional and career goals.
                        </p>

                    </div>

                    <div class="cu-profile-program-count">
                        <strong>
                            {{ $university->programs->count() }}
                        </strong>

                        <span>
                            Programs
                        </span>
                    </div>

                </div>

                <div class="cu-profile-program-filter">

                    <button type="button" class="cu-profile-program-tab is-active" data-program-filter="all">
                        All Programs
                    </button>

                    @foreach ($university->programs->pluck('level')->filter()->unique() as $level)
                        <button type="button" class="cu-profile-program-tab"
                            data-program-filter="{{ \Illuminate\Support\Str::slug($level) }}">
                            {{ $level }}
                        </button>
                    @endforeach

                </div>

                <div class="cu-profile-program-grid">

                    @foreach ($university->programs as $program)
                        <article class="cu-profile-program-card"
                            data-program-level="{{ \Illuminate\Support\Str::slug($program->level ?? '') }}">

                            <div class="cu-profile-program-image">

                                {{-- @if ($program->image)
                                    <img src="{{ asset($program->image) }}" alt="{{ $program->name }}" loading="lazy">
                                @else
                                    <div class="cu-profile-program-image-placeholder">
                                        {{ strtoupper(substr($program->name, 0, 1)) }}
                                    </div>
                                @endif --}}

                                @if (!empty($program->image))
                                    <img src="{{ str_starts_with($program->image, 'http://') || str_starts_with($program->image, 'https://')
                                        ? $program->image
                                        : (str_starts_with($program->image, 'img/') || str_starts_with($program->image, 'storage/')
                                            ? asset($program->image)
                                            : asset('storage/' . ltrim(str_replace('storage/', '', $program->image), '/'))) }}"
                                        alt="{{ $program->name }}" loading="lazy">
                                @else
                                    <div class="cu-profile-program-image-placeholder">
                                        {{ strtoupper(substr($program->name, 0, 1)) }}
                                    </div>
                                @endif

                                <span>
                                    {{ $program->level ?: 'PROGRAM' }}
                                </span>

                            </div>

                            <div class="cu-profile-program-body">

                                <div class="cu-profile-program-topline">
                                    <span>
                                        {{ $program->level ?: 'Program' }}
                                    </span>

                                    <b>→</b>
                                </div>

                                <h3>
                                    {{ $program->name }}
                                </h3>

                                @if ($program->description)
                                    <p>
                                        {{ $program->description }}
                                    </p>
                                @endif

                                <div class="cu-profile-program-meta">

                                    @if ($program->duration)
                                        <div>
                                            <span>Duration</span>
                                            <strong>{{ $program->duration }}</strong>
                                        </div>
                                    @endif

                                    @if ($program->mode)
                                        <div>
                                            <span>Mode</span>
                                            <strong>{{ $program->mode }}</strong>
                                        </div>
                                    @endif

                                </div>

                                @if ($program->eligibility)
                                    <div class="cu-profile-program-eligibility">

                                        <span>
                                            Eligibility
                                        </span>

                                        <strong>
                                            {{ $program->eligibility }}
                                        </strong>

                                    </div>
                                @endif

                            </div>

                        </article>
                    @endforeach

                </div>

            </div>

        </section>

    @endif

    {{-- SPECIALIZATIONS --}}
    @if ($university->specializations->count())

        <section class="cu-profile-section cu-profile-specialization-section">

            <div class="cu-profile-container">

                <div class="cu-profile-section-heading">

                    <span class="cu-profile-section-label">
                        SPECIALIZATIONS
                    </span>

                    <h2>
                        Choose a Specialization That Fits Your Goals
                    </h2>

                </div>

                <div class="cu-profile-specialization-list">

                    @foreach ($university->specializations as $index => $specialization)
                        <div class="cu-profile-specialization-item">

                            <span class="cu-profile-specialization-number">
                                {{ sprintf('%02d', $index + 1) }}
                            </span>

                            <div>

                                <h3>
                                    {{ $specialization->name }}
                                </h3>

                                @if ($specialization->description)
                                    <p>
                                        {{ $specialization->description }}
                                    </p>
                                @endif

                            </div>

                            <span class="cu-profile-specialization-arrow">
                                →
                            </span>

                        </div>
                    @endforeach

                </div>

            </div>

        </section>

    @endif

    {{-- FINAL CTA --}}
    <section class="cu-profile-final-cta">

        <div class="cu-profile-final-pattern"></div>

        <div class="cu-profile-container">

            <div class="cu-profile-final-layout">

                <div>

                    <span>
                        READY TO TAKE THE NEXT STEP?
                    </span>

                    <h2>
                        Start Your {{ $university->name }} Journey
                    </h2>

                    <p>
                        Get expert guidance on programs, eligibility,
                        fees and the admission process.
                    </p>

                </div>

                <div class="cu-profile-final-actions">

                    <a href="#cu-profile-programs" class="cu-profile-btn cu-profile-btn-light">
                        Explore Programs
                        <span>→</span>
                    </a>

                    <a href="javascript:void(0)"
                        class="cu-profile-btn cu-profile-btn-orange ign-enquiry-popup-trigger"
                        data-source="University Page" data-enquiry-type="Counselling">
                        Get Free Counselling
                    </a>

                </div>

            </div>

        </div>

    </section>

    {{-- LEARNING EXPERIENCE --}}
    @if ($university->learningFeatures->count())

        <section class="cu-profile-section cu-profile-learning-section">

            <div class="cu-profile-container">

                <div class="cu-profile-learning-layout">

                    <div class="cu-profile-learning-intro">

                        <span class="cu-profile-section-label">
                            LEARNING EXPERIENCE
                        </span>

                        <h2>
                            Flexible. Interactive. Engaging.
                        </h2>

                        <p>
                            Discover learning resources and experiences
                            designed to support your academic journey.
                        </p>

                        <a href="javascript:void(0)" class="cu-profile-text-link ign-enquiry-popup-trigger"
                            data-source="University Page" data-enquiry-type="Counselling">
                            Talk to an Expert
                            <span>→</span>
                        </a>

                    </div>

                    <div class="cu-profile-learning-grid">

                        @foreach ($university->learningFeatures as $index => $feature)
                            <article class="cu-profile-learning-card">

                                <div class="cu-profile-learning-icon">

                                    {{-- @if ($feature->icon)
                                        <img src="{{ asset($feature->icon) }}" alt="{{ $feature->title }}"
                                            loading="lazy">
                                    @else
                                        {{ sprintf('%02d', $index + 1) }}
                                    @endif --}}

                                    @if ($feature->icon)
                                        <img src="{{ str_starts_with($feature->icon, 'http://') || str_starts_with($feature->icon, 'https://')
                                            ? $feature->icon
                                            : (str_starts_with($feature->icon, 'img/') || str_starts_with($feature->icon, 'storage/')
                                                ? asset($feature->icon)
                                                : asset('storage/' . ltrim($feature->icon, '/'))) }}"
                                            alt="{{ $feature->title }}" loading="lazy">
                                    @else
                                        {{ sprintf('%02d', $index + 1) }}
                                    @endif

                                </div>

                                <h3>
                                    {{ $feature->title }}
                                </h3>

                                @if ($feature->description)
                                    <p>
                                        {{ $feature->description }}
                                    </p>
                                @endif

                            </article>
                        @endforeach

                    </div>

                </div>

            </div>

        </section>

    @endif

    {{-- ADMISSION PROCESS --}}
    @if ($university->admissionSteps->count())

        <section class="cu-profile-section cu-profile-admission-section">

            <div class="cu-profile-container">

                <div class="cu-profile-section-heading cu-profile-centered-heading">

                    <span class="cu-profile-section-label">
                        ADMISSION PROCESS
                    </span>

                    <h2>
                        How to Apply
                    </h2>

                    <p>
                        Follow these simple steps to begin your admission journey.
                    </p>

                </div>

                <div class="cu-profile-admission-track">

                    @foreach ($university->admissionSteps as $index => $step)
                        <div class="cu-profile-admission-step">

                            <div class="cu-profile-admission-number">
                                {{ sprintf('%02d', $index + 1) }}
                            </div>

                            <div class="cu-profile-admission-content">

                                <h3>
                                    {{ $step->title }}
                                </h3>

                                @if ($step->description)
                                    <p>
                                        {{ $step->description }}
                                    </p>
                                @endif

                            </div>

                        </div>
                    @endforeach

                </div>

            </div>

        </section>

    @endif

    {{-- DOCUMENTS --}}
    @if ($university->documents->count())

        <section class="cu-profile-section cu-profile-documents-section">

            <div class="cu-profile-container">

                <div class="cu-profile-documents-layout">

                    <div>

                        <span class="cu-profile-section-label">
                            REQUIRED DOCUMENTS
                        </span>

                        <h2>
                            Keep These Documents Ready
                        </h2>

                        <p>
                            Prepare the required documents in advance
                            to make your application process smoother.
                        </p>

                    </div>

                    <div class="cu-profile-document-list">

                        @foreach ($university->documents as $document)
                            <div class="cu-profile-document-item">

                                <span class="cu-profile-document-check">
                                    ✓
                                </span>

                                <div>

                                    <h3>
                                        {{ $document->title }}
                                    </h3>

                                    @if ($document->description)
                                        <p>
                                            {{ $document->description }}
                                        </p>
                                    @endif

                                </div>

                            </div>
                        @endforeach

                    </div>

                </div>

            </div>

        </section>

    @endif

    {{-- CAREER --}}
    @if ($university->careerRoles->count())

        <section class="cu-profile-career-section">

            <div class="cu-profile-container">

                <div class="cu-profile-career-layout">

                    <div class="cu-profile-career-content">

                        <span class="cu-profile-dark-label">
                            CAREER ADVANCEMENT
                        </span>

                        <h2>
                            Prepare for Your Next Career Move
                        </h2>

                        <p>
                            Explore career paths and professional opportunities
                            connected with the programs offered by {{ $university->name }}.
                        </p>

                        <div class="cu-profile-career-tags">

                            @foreach ($university->careerRoles as $role)
                                <span>
                                    {{ $role->role }}
                                </span>
                            @endforeach

                        </div>

                    </div>

                    <div class="cu-profile-career-panel">

                        <span>
                            CAREER FOCUS
                        </span>

                        <h3>
                            Industry-Relevant Learning
                        </h3>

                        <p>
                            Build knowledge, practical skills and confidence
                            for your next professional opportunity.
                        </p>

                        <a href="javascript:void(0)" class="cu-profile-dark-link ign-enquiry-popup-trigger"
                            data-source="University Page" data-enquiry-type="Counselling">
                            Discuss Your Career Goals
                            <span>→</span>
                        </a>

                    </div>

                </div>

            </div>

        </section>

    @endif

    {{-- STATISTICS --}}
    @if ($university->statistics->count())

        <section class="cu-profile-stat-section">

            <div class="cu-profile-container">

                <div class="cu-profile-stat-grid">

                    @foreach ($university->statistics as $stat)
                        <div class="cu-profile-stat">
                            {{-- 
                            @if ($stat->icon)
                                <div class="cu-profile-stat-icon">

                                    <img src="{{ asset($stat->icon) }}" alt="{{ $stat->label }}" loading="lazy">

                                </div>
                            @endif --}}

                            @if ($stat->icon)
                                <div class="cu-profile-stat-icon">
                                    <img src="{{ str_starts_with($stat->icon, 'http://') || str_starts_with($stat->icon, 'https://')
                                        ? $stat->icon
                                        : (str_starts_with($stat->icon, 'img/') || str_starts_with($stat->icon, 'storage/')
                                            ? asset($stat->icon)
                                            : asset('storage/' . ltrim($stat->icon, '/'))) }}"
                                        alt="{{ $stat->label }}" loading="lazy">
                                </div>
                            @endif

                            <strong>
                                {{ $stat->value }}
                            </strong>

                            <span>
                                {{ $stat->label }}
                            </span>

                        </div>
                    @endforeach

                </div>

            </div>

        </section>

    @endif

    {{-- REVIEWS --}}
    @if ($university->reviews->count())

        <section class="cu-profile-section cu-profile-review-section">

            <div class="cu-profile-container">

                <div class="cu-profile-section-heading cu-profile-centered-heading">

                    <span class="cu-profile-section-label">
                        STUDENT SUCCESS STORIES
                    </span>

                    <h2>
                        Real Stories. Real Impact.
                    </h2>

                    <p>
                        Hear from students who have experienced
                        the university and its programs.
                    </p>

                </div>

                <div class="cu-profile-review-grid">

                    @foreach ($university->reviews as $review)
                        <article class="cu-profile-review-card">

                            <div class="cu-profile-review-top">

                                <div class="cu-profile-review-avatar">

                                    {{-- @if ($review->student_image)
                                        <img src="{{ asset($review->student_image) }}"
                                            alt="{{ $review->student_name }}" loading="lazy">
                                    @else
                                        {{ strtoupper(substr($review->student_name, 0, 1)) }}
                                    @endif --}}

                                    @if (!empty($review->student_image))
                                        <img src="{{ str_starts_with($review->student_image, 'http://') || str_starts_with($review->student_image, 'https://')
                                            ? $review->student_image
                                            : (str_starts_with($review->student_image, 'img/') || str_starts_with($review->student_image, 'storage/')
                                                ? asset($review->student_image)
                                                : asset('storage/' . ltrim($review->student_image, '/'))) }}"
                                            alt="{{ $review->student_name }}" loading="lazy">
                                    @else
                                        {{ strtoupper(substr($review->student_name, 0, 1)) }}
                                    @endif

                                </div>

                                <div>

                                    <h3>
                                        {{ $review->student_name }}
                                    </h3>

                                    @if ($review->program)
                                        <span>
                                            {{ $review->program }}
                                        </span>
                                    @endif

                                </div>

                            </div>

                            @if ($review->rating)
                                <div class="cu-profile-review-stars">
                                    @for ($star = 1; $star <= 5; $star++)
                                        {{ $star <= round($review->rating) ? '★' : '☆' }}
                                    @endfor
                                </div>
                            @endif

                            <p>
                                “{{ $review->review }}”
                            </p>

                        </article>
                    @endforeach

                </div>

            </div>

        </section>

    @endif

    {{-- FAQ --}}
    @if ($university->faqs->count())

        <section class="cu-profile-section cu-profile-faq-section">

            <div class="cu-profile-container">

                <div class="cu-profile-section-heading cu-profile-centered-heading">

                    <span class="cu-profile-section-label">
                        FREQUENTLY ASKED QUESTIONS
                    </span>

                    <h2>
                        Have Questions About {{ $university->name }}?
                    </h2>

                    <p>
                        Find answers to common questions about programs,
                        eligibility and admissions.
                    </p>

                </div>

                <div class="cu-profile-faq-list">

                    @foreach ($university->faqs as $faq)
                        <div class="cu-profile-faq-item">

                            <button type="button" class="cu-profile-faq-question">

                                <span>
                                    {{ $faq->question }}
                                </span>

                                <b>
                                    +
                                </b>

                            </button>

                            <div class="cu-profile-faq-answer">

                                <p>
                                    {{ $faq->answer }}
                                </p>

                            </div>

                        </div>
                    @endforeach

                </div>

            </div>

        </section>

    @endif

    {{-- UNIVERSITY GUIDE / OVERVIEW --}}
    @if ($university->guide_content)
        <section class="cu-profile-section cu-profile-guide-section">

            <div class="cu-profile-container">

                <div class="cu-profile-guide-heading">

                    <span class="cu-profile-section-label">
                        COMPLETE UNIVERSITY GUIDE
                    </span>

                    <h2>
                        Everything You Should Know About {{ $university->name }}
                    </h2>

                </div>

                <div class="cu-profile-guide-content">

                    {{-- {!! nl2br(e($university->guide_content)) !!} --}}

                    {!! $university->guide_content !!}

                </div>

            </div>

        </section>
    @endif

</main>

<x-university-enquiry-popup :courses="$courses" :university="$university" />

<x-new-footer />

<script src="{{ asset('js/common-universities/common-university-show.js') }}"></script>
