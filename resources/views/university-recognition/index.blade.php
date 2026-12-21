<x-frontend-header />
<x-study-india-header />

<link rel="stylesheet" href="{{ asset('css/university-recognition/university-recognition.css') }}">


@php
    $recognitionTypes = [
        [
            // 'icon' => 'fa-university',
            'image' => 'img/university-recognitions/university-all-logo.png',
            'title' => 'University Recognition',
            'description' =>
                'Understand the legal status and recognition of universities under applicable Indian laws.',
        ],
        [
            // 'icon' => 'fa-award',
            'image' => 'img/university-recognitions/institutional-accreditation.png',
            'title' => 'Institutional Accreditation',
            'description' => 'Learn how institutions are assessed for educational quality and institutional standards.',
        ],
        [
            // 'icon' => 'fa-certificate',
            'image' => 'img/university-recognitions/national-board.jpg',
            'title' => 'Programme Accreditation',
            'description' => 'Understand accreditation that applies to specific academic programmes.',
        ],
        [
            // 'icon' => 'fa-shield-alt',
            'image' => 'img/university-recognitions/aicte.jpg',
            'title' => 'Regulatory Approval',
            'description' =>
                'Learn about approvals and regulatory requirements applicable to specific courses and institutions.',
        ],
        [
            // 'icon' => 'fa-laptop',
            'image' => 'img/university-recognitions/eductaions-bureau.jpg',
            'title' => 'Online Education Recognition',
            'description' => 'Understand the applicable entitlement requirements for online degree programmes.',
        ],
        [
            // 'icon' => 'fa-book-open',
            'image' => 'img/university-recognitions/distance-learning.png',
            'title' => 'Distance Education Recognition',
            'description' => 'Learn how to check applicable approvals for Open and Distance Learning programmes.',
        ],
    ];

    $authorities = [
        [
            // 'icon' => 'fa-landmark',
            'image' => 'img/university-recognitions/grants-commissions.jpg',
            'name' => 'University Grants Commission',
            'description' =>
                'Responsible for coordination and maintenance of standards of university education in India.',
            'website' => 'https://www.ugc.gov.in/',
        ],
        [
            // 'icon' => 'fa-award',
            'image' => 'img/university-recognitions/naac.jpg',
            'name' => 'National Assessment and Accreditation Council',
            'description' => 'Assesses and accredits higher education institutions through its applicable framework.',
            'website' => 'https://www.naac.gov.in/',
        ],
        [
            // 'icon' => 'fa-gears',
            'image' => 'img/university-recognitions/aicte.jpg',
            'name' => 'All India Council for Technical Education',
            'description' => 'Oversees technical education within its statutory and regulatory responsibilities.',
            'website' => 'https://www.aicte-india.org/',
        ],
        [
            // 'icon' => 'fa-laptop',
            'image' => 'img/university-recognitions/eductaions-bureau.jpg',
            'name' => 'Distance Education Bureau',
            'description' => 'Handles regulatory functions concerning Open and Distance Learning and online education.',
            'website' => 'https://deb.ugc.ac.in/',
        ],
        [
            // 'icon' => 'fa-certificate',
            'image' => 'img/university-recognitions/national-board.jpg',
            'name' => 'National Board of Accreditation',
            'description' =>
                'Accredits eligible technical and professional programmes under its accreditation framework.',
            'website' => 'https://www.nbaind.org/',
        ],
        [
            // 'icon' => 'fa-chart-bar',
            'image' => 'img/university-recognitions/nirf.jpg',
            'name' => 'National Institutional Ranking Framework',
            'description' =>
                'Provides institutional rankings based on defined performance parameters. Rankings are not the same as recognition or accreditation.',
            'website' => 'https://www.nirfindia.org/',
        ],
    ];

    $professionalCouncils = [
        [
            'class' => 'ur-medical',
            // 'icon' => 'fa-solid fa-user-doctor',
            'image' => 'img/university-recognitions/nmc.jpg',
            'short_name' => 'NMC',
            'name' => 'Medical Education',
        ],
        [
            'class' => 'ur-legal',
            // 'icon' => 'fa-solid fa-scale-balanced',
            'image' => 'img/university-recognitions/bci.png',
            'short_name' => 'BCI',
            'name' => 'Legal Education',
        ],
        [
            'class' => 'ur-teacher',
            // 'icon' => 'fa-solid fa-chalkboard-user',
            'image' => 'img/university-recognitions/ncte.png',
            'short_name' => 'NCTE',
            'name' => 'Teacher Education',
        ],
        [
            'class' => 'ur-pharmacy',
            // 'icon' => 'fa-solid fa-prescription-bottle-medical',
            'image' => 'img/university-recognitions/pci.png',
            'short_name' => 'PCI',
            'name' => 'Pharmacy Education',
        ],
        [
            'class' => 'ur-nursing',
            // 'icon' => 'fa-solid fa-user-nurse',
            'image' => 'img/university-recognitions/inc.png',
            'short_name' => 'INC',
            'name' => 'Nursing Education',
        ],
        [
            'class' => 'ur-architecture',
            // 'icon' => 'fa-solid fa-building',
            'image' => 'img/university-recognitions/coa.png',
            'short_name' => 'COA',
            'name' => 'Architecture Education',
        ],
        [
            'class' => 'ur-dental',
            // 'icon' => 'fa-solid fa-tooth',
            'image' => 'img/university-recognitions/dci.png',
            'short_name' => 'DCI',
            'name' => 'Dental Education',
        ],
        [
            'class' => 'ur-agriculture',
            // 'icon' => 'fa-solid fa-seedling',
            'image' => 'img/university-recognitions/icar.png',
            'short_name' => 'ICAR',
            'name' => 'Agricultural Education',
        ],
    ];

    $educationModes = [
        [
            'icon' => 'fa-university',
            'title' => 'Regular Education',
            'description' =>
                "Understand the university's legal status and the applicable programme requirements for on-campus education.",
        ],
        [
            'icon' => 'fa-laptop',
            'title' => 'Online Education',
            'description' =>
                "Verify the university's eligibility and programme entitlement for the applicable academic session.",
        ],
        [
            'icon' => 'fa-book-open',
            'title' => 'Distance Education',
            'description' => 'Check applicable UGC-DEB recognition, programme entitlement and admission session.',
        ],
    ];

    $verificationSteps = [
        [
            'title' => 'Identify the University',
            'description' => "Check the university's exact legal name, location and institutional category.",
        ],
        [
            'title' => 'Verify University Recognition',
            'description' => 'Check its legal status and applicable recognition records through official sources.',
        ],
        [
            'title' => 'Check Programme Approval',
            'description' => 'Verify the specific course and relevant professional or regulatory requirements.',
        ],
        [
            'title' => 'Verify Education Mode',
            'description' => 'Confirm applicable requirements for regular, online or distance education.',
        ],
        [
            'title' => 'Check Academic Session',
            'description' => 'Ensure the applicable approval or entitlement covers your admission academic session.',
        ],
        [
            'title' => 'Confirm Official Records',
            'description' => "Cross-check information using the relevant authority's official website and records.",
        ],
    ];

    $studentGuidelines = [
        "Verify the university's legal status.",
        'Check the exact course and programme.',
        'Confirm the applicable education mode.',
        'Check the admission academic session.',
        'Review accreditation validity where applicable.',
        'Use official regulatory websites for verification.',
    ];

    $faqs = [
        [
            'question' => 'What is UGC recognition?',
            'answer' =>
                'UGC recognition relates to the legal and regulatory status of universities under applicable provisions of Indian law.',
        ],
        [
            'question' => 'What is the difference between UGC and NAAC?',
            'answer' =>
                'UGC has statutory responsibilities relating to university education, while NAAC assesses and accredits higher education institutions.',
        ],
        [
            'question' => 'Is NAAC accreditation compulsory for every university?',
            'answer' =>
                'Accreditation requirements and applicable frameworks depend on the institution and relevant regulatory provisions.',
        ],
        [
            'question' => 'What is UGC-DEB approval?',
            'answer' =>
                'UGC-DEB administers regulatory functions concerning Open and Distance Learning and online education. Students should check programme entitlement for their admission session.',
        ],
        [
            'question' => 'Are online degrees valid in India?',
            'answer' =>
                "Recognition depends on the university's eligibility and compliance with applicable regulations and programme requirements.",
        ],
        [
            'question' => 'How can I verify a university in India?',
            'answer' =>
                'Check the relevant official regulatory records, university status, programme details and applicable academic session.',
        ],
    ];

@endphp

<main class="ur-page">

    {{-- HERO SECTION --}}
    <section class="ur-hero">
        <div class="ur-container">
            <div class="ur-hero-content">
                <span class="ur-eyebrow">INDIAN HIGHER EDUCATION GUIDE</span>

                <h1>University Recognitions &amp; Verifications in India</h1>

                <p>
                    Understand university recognition, accreditation and
                    regulatory approvals before choosing your higher
                    education journey. Make informed decisions with
                    reliable verification resources.
                </p>

                <div class="ur-hero-actions">
                    <a href="#ur-authorities" class="ur-btn ur-btn-primary">
                        Explore Authorities
                        <span>→</span>
                    </a>

                    <a href="#ur-verification" class="ur-btn ur-btn-outline">
                        How to Verify
                    </a>

                    <a href="#" class="ur-btn ur-btn-outline ign-enquiry-popup-trigger"
                        data-source="University Recognitions  - Hero Banner">
                        Get Free Counselling
                    </a>
                </div>

                <div class="ur-hero-points">
                    <span>✓ Indian Universities</span>
                    <span>✓ Recognition Information</span>
                    <span>✓ Student Guidance</span>
                </div>
            </div>

            <div class="ur-hero-visual">
                <div class="ur-hero-image">
                    <img src="{{ asset('img/university-recognitions/university-recognitions.jpeg') }}"
                        alt="Indian university campus and higher education" onerror="this.style.display='none';">
                </div>

                {{-- <div class="ur-hero-floating-card">
                    <span class="ur-floating-icon">✓</span>
                    <div>
                        <strong>Make Informed Decisions</strong>
                        <small>Verify before admission</small>
                    </div>
                </div> --}}
            </div>
        </div>
    </section>

    {{-- INTRODUCTION --}}
    <section class="ur-section ur-intro" id="ur-overview">
        <div class="ur-container ur-intro-grid">

            <div>
                <span class="ur-section-label">KNOW BEFORE YOU ENROL</span>

                <h2>Understanding University Recognition in India</h2>

                <p>
                    University recognition is an important consideration
                    when selecting an institution for higher education.
                    Students should understand the legal status of a
                    university, applicable regulatory requirements and
                    the recognition of their chosen programme.
                </p>

                <p>
                    Different authorities perform different functions.
                    University recognition, institutional accreditation
                    and programme approval are not interchangeable.
                    Always verify the applicable details through official
                    regulatory records.
                </p>
            </div>

            <div class="ur-intro-highlight">
                <div class="ur-highlight-icon">i</div>
                <h3>Why is verification important?</h3>
                <p>
                    It helps students understand institutional status,
                    programme eligibility, education mode and applicable
                    regulatory requirements before admission.
                </p>
                <a href="#ur-verification">Learn the verification process →</a>
            </div>

        </div>
    </section>

    {{-- RECOGNITION TYPES --}}

    <section class="ur-section ur-types" id="ur-types">
        <div class="ur-container">

            <div class="ur-section-heading">
                <span class="ur-section-label">RECOGNITION EXPLAINED</span>
                <h2>Types of University Recognition &amp; Approval</h2>
                <p>
                    Understand the different forms of recognition,
                    accreditation and regulatory oversight in Indian
                    higher education.
                </p>
            </div>

            <div class="ur-type-grid">

                @foreach ($recognitionTypes as $type)
                    <article class="ur-type-card">
                        <span class="ur-type-icon">
                            {{-- <i class="fas {{ $type['icon'] }}"></i> --}}
                            <img src="{{ asset($type['image']) }}" class="ur-authority-icon" loading="lazy">
                        </span>

                        <h3>{{ $type['title'] }}</h3>

                        <p>{{ $type['description'] }}</p>
                    </article>
                @endforeach

            </div>
        </div>
    </section>



    {{-- RECOGNITION AUTHORITIES --}}
    <section class="ur-section ur-authorities" id="ur-authorities">
        <div class="ur-container">

            <div class="ur-section-heading">
                <span class="ur-section-label">INDIAN REGULATORY BODIES</span>
                <h2>University Recognition Authorities in India</h2>
                <p>
                    Explore important Indian higher education bodies
                    and understand their respective responsibilities.
                </p>
            </div>

            <div class="ur-authority-grid">

                @foreach ($authorities as $authority)
                    <article class="ur-authority-card">

                        <div class="ur-authority-symbol">
                            {{-- <i class="fas {{ $authority['icon'] }}"></i> --}}
                            <img src="{{ asset($authority['image']) }}" class="ur-authority-icon">
                        </div>

                        <h3>{{ $authority['name'] }}</h3>

                        <p>{{ $authority['description'] }}</p>

                        <a href="{{ $authority['website'] }}" target="_blank" rel="noopener">
                            Official Website →
                        </a>

                    </article>
                @endforeach

            </div>
        </div>
    </section>



    {{-- PROFESSIONAL COUNCILS --}}
    <section class="ur-section ur-councils" id="ur-councils">
        <div class="ur-container">

            <div class="ur-section-heading">
                <span class="ur-section-label">PROFESSIONAL EDUCATION</span>
                <h2>Professional Regulatory Councils in India</h2>
                <p>
                    Certain professional courses have additional
                    regulatory requirements depending on their discipline.
                </p>
            </div>

            <div class="ur-council-grid">

                @foreach ($professionalCouncils as $council)
                    <div class="ur-council-item {{ $council['class'] }}">
                        {{-- <i class="{{ $council['icon'] }}"></i> --}}
                        <img src="{{ asset($council['image']) }}" alt="{{ $council['short_name'] }} Logo"
                            class="ur-council-image" loading="lazy">
                        <strong>{{ $council['short_name'] }}</strong>
                        <span>{{ $council['name'] }}</span>
                    </div>
                @endforeach

            </div>
        </div>
    </section>


    {{-- EDUCATION MODES --}}
    <section class="ur-section ur-modes" id="ur-modes">
        <div class="ur-container">

            <div class="ur-section-heading">
                <span class="ur-section-label">EDUCATION MODES</span>
                <h2>Recognition Based on Education Mode</h2>
                <p>
                    Recognition and regulatory requirements may differ
                    depending on the mode of education.
                </p>
            </div>

            <div class="ur-mode-grid">

                @foreach ($educationModes as $mode)
                    <article class="ur-mode-card">

                        <div class="ur-mode-icon">
                            <i class="fas {{ $mode['icon'] }}"></i>
                        </div>

                        {{-- <div class="ur-mode-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div> --}}

                        <h3>{{ $mode['title'] }}</h3>

                        <p>{{ $mode['description'] }}</p>

                    </article>
                @endforeach

            </div>
        </div>
    </section>

    {{-- UNIVERSITY RECOGNITION DIRECTORY --}}
    <section class="ur-section ur-directory" id="ur-directory">
        <div class="ur-container">

            <div class="ur-section-heading">
                <span class="ur-section-label">OUR UNIVERSITY DIRECTORY</span>

                <h2>Explore Indian Universities &amp; Their Recognitions</h2>

                <p>
                    Explore universities featured on Ignition Edutech
                    and learn about their recognition, accreditation
                    and applicable education modes.
                </p>
            </div>

            {{-- SEARCH AND FILTERS --}}
            <div class="ur-directory-filter">

                <div class="ur-search-box">
                    <span>⌕</span>
                    <input type="search" id="urUniversitySearch" placeholder="Search university name..."
                        aria-label="Search universities">
                    <button type="button" id="urSearchButton">
                        Search
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>

                <select id="urModeFilter" aria-label="Filter by education mode">
                    <option value="">All Education Modes</option>
                    <option value="online">Online</option>
                    <option value="distance">Distance</option>
                    <option value="regular">Regular</option>
                </select>

                <button type="button" id="urResetFilters">
                    Reset Filters
                </button>

            </div>

            {{-- UNIVERSITY COUNT --}}
            <div class="ur-directory-info">
                <p>
                    Showing
                    <strong id="urVisibleCount">{{ $universities->count() }}</strong>
                    of
                    <strong>{{ $universities->count() }}</strong>
                    universities
                </p>
            </div>

            {{-- UNIVERSITY CARDS --}}
            <div class="ur-university-grid" id="urUniversityGrid">

                @forelse($universities as $university)

                    <article class="ur-university-card" data-name="{{ strtolower($university->name) }}"
                        data-mode="{{ strtolower(($university->mode ?? '') . ' ' . ($university->education_type ?? '')) }}">

                        {{-- UNIVERSITY LOGO --}}
                        <div class="ur-university-logo">

                            @if ($university->logo)
                                <img src="{{ asset($university->logo) }}" alt="{{ $university->name }} logo"
                                    loading="lazy" onerror="this.style.display='none';">
                            @else
                                <span>
                                    {{ strtoupper(substr($university->name, 0, 2)) }}
                                </span>
                            @endif

                        </div>

                        {{-- UNIVERSITY DETAILS --}}
                        <div class="ur-university-details">

                            <span class="ur-university-tag">
                                {{ $university->education_type ?: 'Higher Education' }}
                            </span>

                            <h3>{{ $university->name }}</h3>

                            @if ($university->location)
                                <p class="ur-university-location">
                                    <span>⌖</span>
                                    {{ $university->location }}
                                </p>
                            @endif

                            <p class="ur-university-description">
                                {{ $university->short_description ?: 'Explore university information and applicable recognition details.' }}
                            </p>

                            @if ($university->mode)
                                <div class="ur-university-mode">
                                    {{ $university->mode }}
                                </div>
                            @endif

                        </div>



                        {{-- RECOGNITION DETAILS --}}
                        <div class="ur-recognition-list">

                            <h4>Recognitions &amp; Accreditations</h4>

                            @forelse($university->recognitions as $recognition)
                                <div class="ur-recognition-item">

                                    {{-- RECOGNITION AUTHORITY LOGO --}}
                                    <div class="ur-recognition-logo">

                                        @if ($recognition->authority?->logo)
                                            <img src="{{ asset($recognition->authority->logo) }}"
                                                alt="{{ $recognition->authority->name }} Logo" loading="lazy"
                                                onerror="this.style.display='none';">
                                        @else
                                            <span>
                                                {{ strtoupper(substr($recognition->authority?->short_name ?? 'NA', 0, 2)) }}
                                            </span>
                                        @endif

                                    </div>

                                    <div class="ur-recognition-content">

                                        <strong>{{ $recognition->title }}</strong>

                                        @if ($recognition->authority)
                                            <p>
                                                Authority: {{ $recognition->authority->name }}
                                            </p>
                                        @endif

                                        @if ($recognition->description)
                                            <p>{{ $recognition->description }}</p>
                                        @endif

                                        @if ($recognition->academic_session)
                                            <p>
                                                Academic Session: {{ $recognition->academic_session }}
                                            </p>
                                        @endif

                                        @if ($recognition->valid_from || $recognition->valid_until)
                                            <p>
                                                Validity:
                                                {{ $recognition->valid_from?->format('d M Y') ?? 'Not specified' }}
                                                -
                                                {{ $recognition->valid_until?->format('d M Y') ?? 'Not specified' }}
                                            </p>
                                        @endif

                                        <span
                                            class="ur-verification-status ur-status-{{ $recognition->verification_status ?? 'Approved' }}">
                                            {{ ucfirst(str_replace('_', ' ', $recognition->verification_status ?? 'Approved')) }}
                                        </span>


                                        @if ($recognition->verification_url)
                                            <a href="{{ $recognition->verification_url }}" target="_blank"
                                                rel="noopener noreferrer" class="ur-verification-link">
                                                Verify Official Details →
                                            </a>
                                        @endif

                                    </div>

                                </div>

                            @empty

                                <p>Recognition details are currently unavailable.</p>
                            @endforelse

                        </div>


                        {{-- UNIVERSITY LINK --}}
                        <a href="{{ route('common-universities.show', ['slug' => $university->slug]) }}"
                            class="ur-university-link">
                            Explore University
                            <span>→</span>
                        </a>

                    </article>

                @empty

                    <div class="ur-directory-empty">
                        <h3>No Universities Available</h3>
                        <p>
                            University information will be displayed
                            here once it is added to the database.
                        </p>
                    </div>

                @endforelse

            </div>

            {{-- NO SEARCH RESULTS --}}
            <div class="ur-no-results" id="urNoResults" hidden>
                <h3>No Matching Universities Found</h3>
                <p>Try another university name or education mode.</p>
            </div>

        </div>
    </section>


    {{-- VERIFICATION PROCESS --}}
    <section class="ur-section ur-verification" id="ur-verification">
        <div class="ur-container">

            <div class="ur-section-heading">
                <span class="ur-section-label">STUDENT VERIFICATION GUIDE</span>
                <h2>How to Verify a University in India?</h2>
                <p>
                    Follow these important steps before selecting
                    a university or enrolling in a programme.
                </p>
            </div>

            <div class="ur-steps">

                @foreach ($verificationSteps as $step)
                    <div class="ur-step">
                        <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>

                        <div>
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['description'] }}</p>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>


    {{-- STUDENT GUIDELINES --}}
    <section class="ur-section ur-guidelines" id="ur-guidelines">
        <div class="ur-container ur-guideline-box">

            <div>
                <span class="ur-section-label">IMPORTANT FOR STUDENTS</span>
                <h2>Things to Check Before Taking Admission</h2>
                <p>
                    Do not rely only on advertisements or university
                    marketing claims. Always verify the applicable
                    recognition and approval information.
                </p>
            </div>

            <ul>
                @foreach ($studentGuidelines as $guideline)
                    <li>{{ $guideline }}</li>
                @endforeach
            </ul>

        </div>
    </section>


    {{-- FAQ --}}
    <section class="ur-section ur-faq" id="ur-faq">
        <div class="ur-container">

            <div class="ur-section-heading">
                <span class="ur-section-label">COMMON QUESTIONS</span>
                <h2>Frequently Asked Questions</h2>
                <p>
                    Answers to common questions about Indian
                    university recognition and verification.
                </p>
            </div>

            <div class="ur-faq-list">

                @foreach ($faqs as $faq)
                    <details class="ur-faq-item">
                        <summary>{{ $faq['question'] }}</summary>
                        <p>{{ $faq['answer'] }}</p>
                    </details>
                @endforeach

            </div>
        </div>
    </section>

    <x-university-enquiry-popup :courses="$courses ?? []" />
</main>


<script src="{{ asset('js/university-recognition/university-recognition.js') }}"></script>

<x-new-footer />
