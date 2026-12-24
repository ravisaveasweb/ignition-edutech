<link rel="stylesheet" href="{{ asset('css/ignition-courses/ignition-courses-show.css') }}">

<x-frontend-header />
<x-study-india-header />

<main class="igmbap-page" id="igmbap-page">

    {{-- HERO --}}
    <section class="igmbap-hero" id="igmbap-top">
        <div class="igmbap-container">

            <nav class="igmbap-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <span>/</span>
                <a href="{{ route('ignition-courses.index') }}">Courses</a>
                <span>/</span>
                <span>{{ $course['short_name'] }}</span>
            </nav>

            <div class="igmbap-hero-grid">
                <div class="igmbap-hero-content">

                    <span class="igmbap-eyebrow">Explore Your Course</span>

                    <h1>
                        {{ $course['name'] }}
                        <span>({{ $course['short_name'] }})</span>
                    </h1>

                    <p>{{ $course['description'] }}</p>

                    <div class="igmbap-hero-meta">
                        <span><i class="fa-regular fa-clock"></i>{{ $course['duration'] }}</span>
                        <span><i class="fa-solid fa-graduation-cap"></i>{{ $course['level'] }}</span>
                        <span><i class="fa-solid fa-book-open"></i>{{ $course['stream'] }}</span>
                    </div>

                    <div class="igmbap-hero-actions">
                        <a href="#igmbap-universities" class="igmbap-btn igmbap-btn-primary">
                            Explore Universities <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="#igmbap-enquiry" class="igmbap-btn igmbap-btn-outline ign-enquiry-popup-trigger"
                            data-source="{{ $course['short_name'] }}">
                            Get Free Counselling
                        </a>
                    </div>
                </div>

                <div class="igmbap-hero-visual">
                    <div class="igmbap-hero-image">
                        {{-- <img src="{{ $course['image'] ? asset($course['image']) : asset('img/campus/legacy-excellence.jpg') }}"
                            alt="{{ $course['short_name'] }} students and university learning"> --}}

                        {{-- <img src="{{ !empty($course['image']) ? asset($course['image']) : asset('img/campus/legacy-excellence.jpg') }}"
                            alt="{{ $course['short_name'] }} students and university learning"> --}}

                        <img src="{{ !empty($course['image'])
                            ? (str_starts_with($course['image'], 'img/')
                                ? asset($course['image'])
                                : asset('storage/' . ltrim(str_replace('storage/', '', $course['image']), '/')))
                            : asset('img/campus/legacy-excellence.jpg') }}"
                            alt="{{ $course['short_name'] }} students and university learning">
                    </div>

                    <div class="igmbap-hero-floating">
                        <span class="igmbap-floating-icon"><i class="fa-solid fa-book-open"></i></span>
                        <div>
                            <strong>{{ $course['short_name'] }} Programme</strong>
                            <small>Explore universities and study options</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- COURSE NAVIGATION --}}
    <nav class="igmbap-nav" aria-label="Course sections">
        <div class="igmbap-nav-inner">

            <a href="#igmbap-top" class="igmbap-nav-brand">
                <span>{{ $course['short_name'] }}</span>
                <small>COURSE GUIDE</small>
            </a>

            <div class="igmbap-nav-links">
                <a href="#igmbap-about" class="igmbap-nav-link">Overview</a>
                <a href="#igmbap-specializations" class="igmbap-nav-link">Specializations</a>
                <a href="#igmbap-universities" class="igmbap-nav-link">Universities</a>
                <a href="#igmbap-eligibility" class="igmbap-nav-link">Eligibility</a>
                <a href="#igmbap-syllabus" class="igmbap-nav-link">Syllabus</a>
                <a href="#igmbap-careers" class="igmbap-nav-link">Careers</a>
                <a href="#igmbap-faq" class="igmbap-nav-link">FAQs</a>
            </div>

            <a href="#igmbap-enquiry" class="igmbap-nav-action ign-enquiry-popup-trigger"
                data-source="{{ $course['short_name'] }}">
                Enquire Now <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </nav>

    {{-- QUICK COURSE FACTS --}}
    <section class="igmbap-overview-strip">
        <div class="igmbap-container igmbap-overview-grid">

            <div class="igmbap-overview-item">
                <span>Course Level</span>
                <strong>{{ $course['level'] }}</strong>
            </div>

            <div class="igmbap-overview-item">
                <span>Duration</span>
                <strong>{{ $course['duration'] }}</strong>
            </div>

            <div class="igmbap-overview-item">
                <span>Stream</span>
                <strong>{{ $course['stream'] }}</strong>
            </div>

            <div class="igmbap-overview-item">
                <span>Basic Eligibility</span>
                <strong>{{ $course['eligibility'] }}</strong>
            </div>
        </div>
    </section>

    <div class="igmbap-container">

        {{-- ABOUT COURSE --}}
        <section class="igmbap-section igmbap-about" id="igmbap-about">
            <div class="igmbap-section-heading">
                <span class="igmbap-section-tag">Course Overview</span>
                <h2>What is {{ $course['short_name'] }}?</h2>
                <p>Understand the programme, its learning areas and the opportunities it can help you explore.</p>
            </div>

            <div class="igmbap-about-card">
                @if ($courseDetails?->overview)
                    <p>{{ $courseDetails->overview }}</p>
                @else
                    <p>{{ $course['overview'] ?: $course['description'] }}</p>
                @endif

                @if ($courseDetails?->scope)
                    <p>{{ $courseDetails->scope }}</p>
                @endif
            </div>
        </section>

        {{-- SPECIALIZATIONS --}}
        <section class="igmbap-section" id="igmbap-specializations">
            <div class="igmbap-section-heading">
                <span class="igmbap-section-tag">Areas of Study</span>
                <h2>Explore {{ $course['short_name'] }} Specializations</h2>
                <p>
                    The {{ $course['short_name'] }} programme may offer multiple specialization options that help
                    students develop expertise in a
                    particular business and management discipline. Explore the major areas of study, understand
                    their academic focus and discover the skills each specialization helps you develop.
                </p>
            </div>

            <div class="igmbap-specialization-grid">
                @forelse ($specializations as $specialization)
                    <article class="igmbap-specialization-card">
                        <span class="igmbap-specialization-icon">
                            <i class="fa-solid {{ $specialization['icon'] }}"></i>
                        </span>
                        <div>
                            <h3>{{ $specialization['name'] }}</h3>
                            <p>{{ $specialization['description'] }}</p>
                        </div>
                    </article>
                @empty
                    <p>Specialization details will be updated soon.</p>
                @endforelse
            </div>

            {{-- <div class="igmbap-specialization-info">
                <h3>How Do {{ $course['short_name'] }} Specializations Work?</h3>
                <p>
                    Course specializations allow students to concentrate on a particular subject area while
                    studying essential management subjects. During the programme, students generally learn core
                    areas such as accounting, marketing, business strategy, organisational behaviour and
                    operations management. Specialization subjects provide deeper knowledge of the chosen
                    discipline through advanced topics, practical assignments, case studies and projects.
                </p>

                <p>
                    For example, students interested in managing financial resources may choose Finance, while
                    those interested in customer behaviour, branding and business growth may consider Marketing.
                    Similarly, Human Resource Management focuses on employee development and organisational
                    performance, whereas Operations Management covers production, supply chains and business
                    processes.
                </p>

                <h3>What Should You Consider Before Choosing a Specialization?</h3>

                <ul>
                    <li><strong>Personal interests:</strong> Identify the business subjects and professional activities
                        that genuinely interest you.</li>
                    <li><strong>Academic strengths:</strong> Consider your existing knowledge, educational background
                        and subjects in which you perform well.</li>
                    <li><strong>Career direction:</strong> Understand the type of roles and business functions you would
                        like to explore after completing your {{ $course['short_name'] }}.</li>
                    <li><strong>Curriculum:</strong> Compare the subjects, electives, projects and practical learning
                        opportunities offered by different universities.</li>
                    <li><strong>Industry relevance:</strong> Explore how the specialization connects with current
                        business practices and industry requirements.</li>
                    <li><strong>University availability:</strong> Check whether your preferred specialization is offered
                        by the selected university and in your chosen study mode.</li>
                </ul>

                <div class="igmbap-information-note">
                    <i class="fa-solid fa-lightbulb"></i>
                    <p>
                        <strong>Important:</strong> Specializations, elective subjects and available study options
                        differ across universities. Some institutions offer dual specializations, while others
                        provide a fixed set of elective combinations. Always review the official programme
                        curriculum before making your selection.
                    </p>
                </div>
            </div> --}}

            <div class="igmbap-specialization-info">

                <h3>How Do {{ $course['short_name'] }} Specializations Work?</h3>

                <p>
                    {{ match ($course['category']) {
                        'Management' => 'Specializations in ' .
                            $course['short_name'] .
                            ' allow students to focus on specific areas of business and management. Students develop knowledge in subjects such as marketing, finance, human resources, operations, business strategy and organisational management. Specialization subjects provide deeper understanding through practical assignments, business case studies, projects and industry-oriented learning.',
                    
                        'Computer Applications' => 'Specializations in ' .
                            $course['short_name'] .
                            ' help students develop expertise in specific areas of computing and information technology. Students explore subjects such as programming, software development, database management, artificial intelligence, cloud computing and cybersecurity. Advanced topics, practical assignments and technical projects help build specialised knowledge and technical skills.',
                    
                        'Commerce' => 'Specializations in ' .
                            $course['short_name'] .
                            ' allow students to focus on important areas of commerce, accounting and financial management. Students explore subjects such as taxation, banking, auditing, corporate finance, business economics and investment management. Specialised subjects and practical learning help develop financial, analytical and business knowledge.',
                    
                        'Engineering' => 'Specializations in ' .
                            $course['short_name'] .
                            ' allow students to focus on a particular engineering discipline and develop advanced technical knowledge. Students study core engineering principles alongside specialised subjects, laboratory work, technical projects, design applications and research-based learning.',
                    
                        default => 'Specializations in ' .
                            $course['short_name'] .
                            ' help students develop focused knowledge in selected academic and professional areas. The curriculum combines foundational subjects with specialised topics, practical assignments and project-based learning.',
                    } }}
                </p>

                <p>
                    {{ match ($course['category']) {
                        'Management'
                            => 'For example, students interested in financial planning and investment may choose Finance, while those interested in branding and customer behaviour may consider Marketing. Human Resource Management focuses on talent development, whereas Operations Management deals with supply chains, production and organisational processes.',
                    
                        'Computer Applications'
                            => 'For example, students interested in intelligent technologies may choose Artificial Intelligence, while those interested in data analysis may consider Data Science. Cyber Security focuses on protecting digital systems, whereas Cloud Computing covers infrastructure, storage and cloud-based applications.',
                    
                        'Commerce'
                            => 'For example, students interested in financial records and reporting may choose Accounting, while those interested in financial markets may consider Finance. Taxation focuses on tax regulations and compliance, whereas Banking covers financial services and banking operations.',
                    
                        'Engineering'
                            => 'For example, students interested in software and computing may choose Computer Science Engineering, while those interested in machines and manufacturing may consider Mechanical Engineering. Civil Engineering focuses on infrastructure and structures, whereas Electrical Engineering covers electrical systems and power technologies.',
                    
                        default
                            => 'Students can explore different specializations based on their academic interests, strengths and future professional goals. Each specialization provides a different combination of subjects, practical learning and career-related knowledge.',
                    } }}
                </p>

                <h3>What Should You Consider Before Choosing a Specialization?</h3>

                <ul>
                    <li>
                        <strong>Personal interests:</strong>
                        Identify the subjects and professional areas related to {{ $course['short_name'] }}
                        that genuinely interest you.
                    </li>

                    <li>
                        <strong>Academic strengths:</strong>
                        Consider your educational background, existing knowledge and subjects in which you perform well.
                    </li>

                    <li>
                        <strong>Career direction:</strong>
                        Understand the professional roles and industry opportunities associated with your preferred
                        specialization.
                    </li>

                    <li>
                        <strong>Curriculum:</strong>
                        Compare the subjects, electives, practical assignments, projects and learning methods offered by
                        different universities.
                    </li>

                    <li>
                        <strong>Industry relevance:</strong>
                        Explore how the specialization connects with current industry practices, technologies and
                        professional requirements.
                    </li>

                    <li>
                        <strong>University availability:</strong>
                        Check whether your preferred specialization is offered by the selected university and in your
                        chosen study mode.
                    </li>
                </ul>

                <div class="igmbap-information-note">
                    <i class="fa-solid fa-lightbulb"></i>
                    <p>
                        <strong>Important:</strong>
                        Specializations, elective subjects and available study options differ across universities.
                        Some institutions offer multiple specialization options, while others provide a fixed
                        curriculum. Always review the official {{ $course['short_name'] }} programme curriculum
                        before making your selection.
                    </p>
                </div>

            </div>
        </section>

        {{-- UNIVERSITY FINDER --}}
        <section class="igmbap-section igmbap-university-section" id="igmbap-universities">
            <div class="igmbap-section-heading">
                <span class="igmbap-section-tag">University Discovery</span>
                <h2>Find Universities Offering {{ $course['short_name'] }}</h2>
                <p>Explore universities, narrow your choices with filters and compare programmes before making a
                    decision.</p>
            </div>

            <div class="igmbap-finder">
                <div class="igmbap-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" id="igmbap-search" placeholder="Search by university name..."
                        aria-label="Search universities">
                    <button type="button" id="igmbap-search-btn">Search</button>
                </div>

                <div class="igmbap-filter-grid">
                    <div class="igmbap-filter-field">
                        <label for="igmbap-location">Location</label>
                        <select id="igmbap-location">
                            <option value="">All Locations</option>
                            @foreach ($universities->pluck('location')->filter()->unique()->sort() as $location)
                                <option value="{{ strtolower(trim($location)) }}">{{ $location }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="igmbap-filter-field">
                        <label for="igmbap-mode">Study Mode</label>
                        <select id="igmbap-mode">
                            <option value="">All Modes</option>
                            @foreach ($universities->pluck('mode')->filter()->unique()->sort() as $mode)
                                <option value="{{ strtolower($mode) }}">{{ $mode }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="igmbap-filter-field">
                        <label for="igmbap-type">University Type</label>
                        <select id="igmbap-type">
                            <option value="">All Types</option>
                            @foreach ($universities->pluck('type')->filter()->unique()->sort() as $type)
                                <option value="{{ strtolower($type) }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- <div class="igmbap-filter-field">
                        <label for="igmbap-recognition">Recognition</label>
                        <select id="igmbap-recognition">
                            <option value="">All Recognitions</option>
                            @foreach ($universities->pluck('recognition')->filter()->unique()->sort() as $recognition)
                                <option value="{{ strtolower($recognition) }}">{{ $recognition }}</option>
                            @endforeach
                        </select>
                    </div> --}}
                </div>

                <div class="igmbap-filter-bottom">
                    <span id="igmbap-result-count">{{ count($universities) }} universities found</span>
                    <button type="button" id="igmbap-reset" class="igmbap-reset-btn">
                        <i class="fa-solid fa-rotate-left"></i> Reset Filters
                    </button>
                </div>
            </div>

            <div class="igmbap-results-heading">
                <h3>Available Universities</h3>
                <span>Select at least two universities to compare</span>
            </div>

            <div class="igmbap-university-grid" id="igmbap-university-grid">
                @forelse ($universities as $university)
                    <article class="igmbap-university-card" data-name="{{ strtolower($university['name'] ?? '') }}"
                        data-location="{{ strtolower($university['location'] ?? '') }}"
                        data-state="{{ strtolower($university['state'] ?? '') }}"
                        data-type="{{ strtolower($university['type'] ?? '') }}"
                        data-mode="{{ strtolower($university['mode'] ?? '') }}">

                        <div class="igmbap-university-top">
                            <div class="igmbap-university-logo">
                                {{-- @if (!empty($university['logo']))
                                    <img src="{{ asset($university['logo']) }}" alt="{{ $university['name'] }} Logo"
                                        style="width: 100%; height: 100%; object-fit: contain;" loading="lazy">
                                @else
                                    <i class="fa-solid fa-building-columns"></i>
                                @endif --}}

                                @if (!empty($university['logo']))
                                    <img src="{{ str_starts_with($university['logo'], 'img/')
                                        ? asset($university['logo'])
                                        : asset('storage/' . ltrim(str_replace('storage/', '', $university['logo']), '/')) }}"
                                        alt="{{ $university['name'] }} Logo"
                                        style="width: 100%; height: 100%; object-fit: contain;" loading="lazy">
                                @else
                                    <i class="fa-solid fa-building-columns"></i>
                                @endif

                            </div>


                            <div class="igmbap-recognition-list">
                                @if (!empty($university['recognition']))
                                    @foreach (explode(',', $university['recognition']) as $recognition)
                                        @php
                                            $recognition = trim($recognition);

                                            $logo = match (true) {
                                                str_contains(strtolower($recognition), 'ugc')
                                                    => 'img/icon/UGC-approved.png',
                                                str_contains(strtolower($recognition), 'naac')
                                                    => 'img/icon/NAAC-A-grade.png',
                                                str_contains(strtolower($recognition), 'aicte')
                                                    => 'img/icon/AICTE-approved.png',
                                                str_contains(strtolower($recognition), 'aiu')
                                                    => 'img/icon/AIU-member.png',
                                                default => null,
                                            };
                                        @endphp

                                        @if ($logo)
                                            <img src="{{ asset($logo) }}" alt="{{ $recognition }}"
                                                title="{{ $recognition }}" class="igmbap-recognition-logo">
                                        @endif
                                    @endforeach
                                @endif
                            </div>
                        </div>

                        <h3>{{ $university['name'] }}</h3>

                        <p class="igmbap-university-location">
                            <i class="fa-solid fa-location-dot"></i>
                            {{ $university['location'] ?: 'Location not available' }}
                        </p>

                        <p class="igmbap-university-description">{{ $university['description'] }}</p>

                        <div class="igmbap-university-details">
                            <div><span>Study Mode</span><strong>{{ $university['mode'] }}</strong></div>
                            <div><span>Duration</span><strong>{{ $university['duration'] }}</strong></div>
                            <div><span>University Type</span><strong>{{ $university['type'] }}</strong></div>
                        </div>

                        <div class="igmbap-university-actions">
                            <label class="igmbap-compare-check">
                                <input type="checkbox" class="igmbap-compare-input" value="{{ $university['id'] }}"
                                    data-name="{{ $university['name'] }}"
                                    data-location="{{ $university['location'] }}"
                                    data-mode="{{ $university['mode'] }}"
                                    data-duration="{{ $university['duration'] }}"
                                    data-type="{{ $university['type'] }}"
                                    data-recognition="{{ $university['recognition'] }}"
                                    data-specialization="{{ $university['specialization'] ?: 'Not specified' }}">
                                <span>Compare</span>
                            </label>

                            {{-- <a href="#igmbap-enquiry" class="igmbap-view-link">
                                Enquire <i class="fa-solid fa-arrow-right"></i>
                            </a> --}}

                            <a href="{{ route('common-universities.show', ['slug' => $university['slug']]) }}"
                                class="igmbap-view-link">
                                Enquire <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="igmbap-empty">
                        <i class="fa-solid fa-building-columns"></i>
                        <h3>University information coming soon</h3>
                        <p>University listings for this course will be updated here.</p>
                    </div>
                @endforelse
            </div>

            <div class="igmbap-empty" id="igmbap-empty" hidden>
                <i class="fa-solid fa-magnifying-glass"></i>
                <h3>No universities found</h3>
                <p>We couldn't find a university matching your selected filters. Try changing your search criteria.</p>
            </div>

            <div class="igmbap-compare-bar" id="igmbap-compare-bar" hidden>
                <div>
                    <strong><span id="igmbap-selected-count">0</span> Universities Selected</strong>
                    <small>Select up to 3 universities to compare.</small>
                </div>

                <div class="igmbap-compare-actions">
                    <button type="button" id="igmbap-clear-compare">Clear</button>
                    <button type="button" id="igmbap-open-compare" disabled>
                        Compare Now <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </section>

        {{-- ELIGIBILITY AND ADMISSION --}}
        <section class="igmbap-section igmbap-admission-section" id="igmbap-eligibility">
            <div class="igmbap-section-heading">
                <span class="igmbap-section-tag">Admission Guide</span>
                <h2>{{ $course['short_name'] }} Eligibility & Admission Process</h2>
                <p>
                    Understand the general eligibility requirements and follow the step-by-step admission process,
                    from selecting a university to completing your final enrolment.
                </p>
            </div>

            <div class="igmbap-info-grid">
                <article class="igmbap-info-card">
                    <span class="igmbap-info-icon"><i class="fa-solid fa-graduation-cap"></i></span>
                    <h3>Educational Qualification</h3>
                    <p>{{ $educationalQualification }}</p>
                </article>

                <article class="igmbap-info-card">
                    <span class="igmbap-info-icon"><i class="fa-solid fa-percent"></i></span>
                    <h3>Minimum Marks</h3>
                    <p>Minimum marks or grade requirements may vary by university. Check the official admission criteria
                        before applying.</p>
                </article>

                <article class="igmbap-info-card">
                    <span class="igmbap-info-icon"><i class="fa-solid fa-file-lines"></i></span>
                    <h3>Required Documents</h3>
                    <p>Applicants may need academic certificates, identity proof, photographs and other documents
                        specified by the university.</p>
                </article>

                <article class="igmbap-info-card">
                    <span class="igmbap-info-icon"><i class="fa-solid fa-clipboard-check"></i></span>
                    <h3>Admission Requirements</h3>
                    <p>{{ $courseDetails?->admission_process ?: 'Review the application process, eligibility, selection criteria and admission schedule of your chosen university.' }}
                    </p>
                </article>
            </div>

            <div class="igmbap-admission-heading">
                <span class="igmbap-admission-heading-icon"><i class="fa-solid fa-route"></i></span>
                <div>
                    <span class="igmbap-section-tag">Step-by-Step Guide</span>
                    <h3>How to Get Admission in {{ $course['short_name'] }}?</h3>
                    <p>Follow these steps to understand the admission process, from selecting a university to completing
                        enrolment.</p>
                </div>
            </div>

            <div class="igmbap-admission-timeline">
                @forelse ($admissionSteps as $index => $step)
                    <article class="igmbap-process-step">
                        <div class="igmbap-process-marker">
                            <span>{{ sprintf('%02d', $index + 1) }}</span>
                        </div>

                        <div class="igmbap-process-content">
                            <span class="igmbap-process-label">
                                STEP {{ sprintf('%02d', $index + 1) }} / {{ $step['label'] }}
                            </span>

                            <h4>{{ $step['title'] }}</h4>
                            <p>{{ $step['description'] }}</p>

                            <h5>What should you do?</h5>
                            <ul>
                                @foreach ($step['tasks'] as $task)
                                    <li>{{ $task }}</li>
                                @endforeach
                            </ul>

                            <div class="igmbap-process-outcome">
                                <i class="fa-solid fa-circle-check"></i>
                                <p><strong>Expected outcome:</strong> {{ $step['outcome'] }}</p>
                            </div>
                        </div>
                    </article>
                @empty
                    <p>Admission process information for this course will be updated soon.</p>
                @endforelse
            </div>

            <div class="igmbap-information-note">
                <i class="fa-solid fa-lightbulb"></i>
                <p>
                    <strong>Before You Begin Your Programme:</strong> Keep your admission confirmation, enrolment
                    details, payment receipts and academic documents safely stored. Follow official university
                    updates for orientation, course access and examinations. The admission process may vary
                    depending on the university and the {{ $course['short_name'] }} programme.
                </p>
            </div>
        </section>

        {{-- SYLLABUS --}}
        <section class="igmbap-section" id="igmbap-syllabus">
            <div class="igmbap-section-heading">
                <span class="igmbap-section-tag">Course Curriculum</span>
                <h2>{{ $course['short_name'] }} Learning Modules</h2>
                <p>
                    Explore the semester-wise curriculum, understand the subjects covered in each stage, and
                    discover the knowledge and practical skills you can develop throughout the programme.
                </p>
            </div>

            @if ($courseDetails?->syllabus_overview)
                <p>{{ $courseDetails->syllabus_overview }}</p>
            @endif
            <div class="igmbap-syllabus-overview">
                <div class="igmbap-syllabus-overview-item">
                    <i class="fa-solid fa-book-open"></i>
                    <div>
                        <strong>Semester-wise Learning</strong>
                        <span>Understand what each semester covers.</span>
                    </div>
                </div>

                <div class="igmbap-syllabus-overview-item">
                    <i class="fa-solid fa-lightbulb"></i>
                    <div>
                        <strong>Concept & Application</strong>
                        <span>Learn theoretical concepts and their practical use.</span>
                    </div>
                </div>

                <div class="igmbap-syllabus-overview-item">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <div>
                        <strong>Career-oriented Learning</strong>
                        <span>Build knowledge and skills relevant to your field.</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- CAREER OPPORTUNITIES --}}
        <section class="igmbap-section" id="igmbap-careers">
            <div class="igmbap-section-heading">
                <span class="igmbap-section-tag">Career Pathways</span>
                <h2>Career Opportunities After {{ $course['short_name'] }}</h2>
                <p>
                    Discover career paths, professional roles and opportunities where you can apply the knowledge
                    and skills developed throughout the {{ $course['short_name'] }} programme.
                </p>
            </div>

            <div class="igmbap-career-intro">
                <div class="igmbap-career-intro-icon"><i class="fa-solid fa-compass"></i></div>
                <div>
                    <h3>Explore Your Career Possibilities</h3>
                    <p>
                        The programme can help you develop subject knowledge, analytical abilities, communication
                        skills and professional competencies relevant to different industries. Your career options
                        will also depend on your specialisation, experience and individual skills.
                    </p>
                </div>
            </div>

            <div class="igmbap-career-grid">
                @forelse ($careers as $career)
                    <article class="igmbap-career-card">
                        <div class="igmbap-career-card-top">
                            <div class="igmbap-career-icon">
                                <i class="fa-solid {{ $career['icon'] }}"></i>
                            </div>
                            <span class="igmbap-career-number">
                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>

                        <div class="igmbap-career-details">
                            <h3>{{ $career['name'] }}</h3>
                            <p>{{ $career['description'] }}</p>
                        </div>

                        <div class="igmbap-career-footer">
                            <span><i class="fa-solid fa-arrow-right"></i> Explore Career Path</span>
                        </div>
                    </article>
                @empty
                    <p>Career information for this course will be updated soon.</p>
                @endforelse
            </div>

            <div class="igmbap-information-note">
                <i class="fa-solid fa-circle-info"></i>
                <p>
                    <strong>Career Note:</strong> These are potential career pathways, not guaranteed job placements.
                    Actual opportunities depend on qualifications, specialisation, professional experience, skills
                    and employer requirements.
                </p>
            </div>
        </section>

        {{-- FAQ --}}
        <section class="igmbap-section" id="igmbap-faq">
            <div class="igmbap-section-heading">
                <span class="igmbap-section-tag">Common Questions</span>
                <h2>Frequently Asked Questions</h2>
                <p>Find answers to common questions about the {{ $course['short_name'] }} programme.</p>
            </div>

            <div class="igmbap-faq-list">
                @forelse ($faqs as $faq)
                    <details class="igmbap-faq-item">
                        <summary>
                            <strong>{{ $faq['question'] }}</strong>
                            <i class="fa-solid fa-plus"></i>
                        </summary>
                        <p>{{ $faq['answer'] }}</p>
                    </details>
                @empty
                    <p>Frequently asked questions for this course will be updated soon.</p>
                @endforelse
            </div>
        </section>

    </div>
</main>

{{-- UNIVERSITY COMPARISON MODAL --}}
<div class="igmbap-modal" id="igmbap-modal" aria-hidden="true">
    <div class="igmbap-modal-backdrop" id="igmbap-modal-close"></div>

    <div class="igmbap-modal-content" role="dialog" aria-modal="true" aria-labelledby="igmbap-modal-title"
        tabindex="-1">

        <div class="igmbap-modal-header">
            <div>
                <span class="igmbap-section-tag">Side-by-Side Comparison</span>
                <h2 id="igmbap-modal-title">Compare Universities</h2>
            </div>

            <button type="button" id="igmbap-modal-x" aria-label="Close comparison">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="igmbap-comparison-table-wrap">
            <table class="igmbap-comparison-table" id="igmbap-comparison-table"></table>
        </div>
    </div>
</div>


<x-university-enquiry-popup :courses="$applicationCourses ?? []" />


<script>
    document.addEventListener('DOMContentLoaded', function() {
        'use strict';

        const page = document.getElementById('igmbap-page');
        if (!page) return;

        const getElement = id => document.getElementById('igmbap-' + id);

        const searchInput = getElement('search');
        const searchButton = getElement('search-btn');
        const locationFilter = getElement('location');
        const modeFilter = getElement('mode');
        const typeFilter = getElement('type');
        // const recognitionFilter = getElement('recognition');
        const resetButton = getElement('reset');

        const universityCards = [...page.querySelectorAll('.igmbap-university-card')];
        const comparisonInputs = [...page.querySelectorAll('.igmbap-compare-input')];

        const emptyMessage = getElement('empty');
        const resultCount = getElement('result-count');
        const comparisonBar = getElement('compare-bar');
        const selectedCount = getElement('selected-count');
        const clearComparisonButton = getElement('clear-compare');
        const openComparisonButton = getElement('open-compare');

        const modal = getElement('modal');
        const modalContent = modal?.querySelector('.igmbap-modal-content');
        const modalBackdrop = getElement('modal-close');
        const modalCloseButton = getElement('modal-x');
        const comparisonTable = getElement('comparison-table');

        if (!searchInput || !locationFilter || !modeFilter || !typeFilter || !modal || !modalContent || !
            comparisonTable) {
            console.warn('MBA course page: Required elements are missing.');
            return;
        }

        let previousFocusedElement = null;
        let modalIsOpen = false;

        /* UNIVERSITY SEARCH AND FILTER */

        function filterUniversities() {
            const searchValue = searchInput.value.trim().toLowerCase();
            const locationValue = locationFilter.value.toLowerCase();
            const modeValue = modeFilter.value.toLowerCase();
            const typeValue = typeFilter.value.toLowerCase();

            let visibleCount = 0;

            universityCards.forEach(card => {
                const matchesSearch = (card.dataset.name || '').includes(searchValue);

                const matchesLocation = !locationValue ||
                    card.dataset.state === locationValue ||
                    (card.dataset.location || '').includes(locationValue);

                const matchesMode = !modeValue || card.dataset.mode === modeValue;
                const matchesType = !typeValue || card.dataset.type === typeValue;


                const isVisible = matchesSearch && matchesLocation &&
                    matchesMode && matchesType;

                card.hidden = !isVisible;

                if (isVisible) visibleCount++;

                const checkbox = card.querySelector('.igmbap-compare-input');

                if (!isVisible && checkbox) {
                    checkbox.checked = false;
                }
            });

            resultCount.textContent = visibleCount +
                (visibleCount === 1 ? ' university found' : ' universities found');

            emptyMessage.hidden = visibleCount !== 0;
            updateComparisonBar();
        }

        [searchInput, locationFilter, modeFilter, typeFilter]
        .forEach(element => {
            element.addEventListener('input', filterUniversities);
            element.addEventListener('change', filterUniversities);
        });

        searchButton?.addEventListener('click', filterUniversities);

        searchInput.addEventListener('keydown', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                filterUniversities();
            }
        });

        /* RESET FILTERS */

        resetButton?.addEventListener('click', function() {
            searchInput.value = '';
            locationFilter.value = '';
            modeFilter.value = '';
            typeFilter.value = '';


            filterUniversities();
            searchInput.focus();
        });

        /* COMPARISON SELECTION */

        function getSelectedUniversities() {
            return comparisonInputs.filter(input => input.checked);
        }

        function updateComparisonBar() {
            const totalSelected = getSelectedUniversities().length;

            selectedCount.textContent = totalSelected;
            comparisonBar.hidden = totalSelected === 0;
            openComparisonButton.disabled = totalSelected < 2;

            openComparisonButton.setAttribute(
                'aria-disabled',
                totalSelected < 2 ? 'true' : 'false'
            );
        }

        comparisonInputs.forEach(input => {
            input.addEventListener('change', function() {
                if (getSelectedUniversities().length > 3) {
                    this.checked = false;
                    alert('You can compare a maximum of 3 universities at a time.');
                }

                updateComparisonBar();
            });
        });

        clearComparisonButton?.addEventListener('click', function() {
            comparisonInputs.forEach(input => input.checked = false);
            updateComparisonBar();
        });

        /* SAFE HTML OUTPUT */

        function escapeHtml(value) {
            return String(value).replace(/[&<>"']/g, character => {
                const entities = {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                };

                return entities[character];
            });
        }

        /* COMPARISON TABLE */

        function getComparisonFields() {
            return [{
                    label: 'University Name',
                    key: 'name'
                },
                {
                    label: 'Location',
                    key: 'location'
                },
                {
                    label: 'University Type',
                    key: 'type'
                },
                {
                    label: 'Recognition',
                    key: 'recognition'
                },
                {
                    label: 'Study Mode',
                    key: 'mode'
                },
                {
                    label: 'Course Duration',
                    key: 'duration'
                },
                {
                    label: 'Specialization',
                    key: 'specialization'
                }
            ];
        }

        function buildComparisonTable(selected) {
            const fields = getComparisonFields();

            const tableHeader = `
            <thead>
                <tr>
                    <th scope="col">Comparison Details</th>
                    ${selected.map(input => `
                        <th scope="col">
                            <div class="igmbap-table-university">
                                <span class="igmbap-table-icon">
                                    <i class="fa-solid fa-building-columns"></i>
                                </span>
                                <strong>${escapeHtml(input.dataset.name)}</strong>
                            </div>
                        </th>
                    `).join('')}
                </tr>
            </thead>
        `;

            const tableBody = `
            <tbody>
                ${fields.map(field => `
                    <tr>
                        <th scope="row">${escapeHtml(field.label)}</th>
                        ${selected.map(input => `
                            <td>${escapeHtml(input.dataset[field.key] || 'Not specified')}</td>
                        `).join('')}
                    </tr>
                `).join('')}
            </tbody>
        `;

            comparisonTable.innerHTML = tableHeader + tableBody;
        }

        /* OPEN MODAL */

        function openComparisonModal() {
            const selected = getSelectedUniversities();

            if (selected.length < 2) {
                alert('Please select at least two universities to compare.');
                return;
            }

            if (selected.length > 3) {
                alert('You can compare a maximum of three universities.');
                return;
            }

            buildComparisonTable(selected);

            previousFocusedElement = document.activeElement;

            modal.classList.add('igmbap-modal-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('igmbap-modal-lock');

            modalIsOpen = true;
            modalCloseButton?.focus();
        }

        /* CLOSE MODAL */

        function closeComparisonModal() {
            if (!modalIsOpen) return;

            modal.classList.remove('igmbap-modal-open');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('igmbap-modal-lock');

            modalIsOpen = false;
            comparisonTable.innerHTML = '';

            if (previousFocusedElement && document.contains(previousFocusedElement)) {
                previousFocusedElement.focus();
            }

            previousFocusedElement = null;
        }

        openComparisonButton?.addEventListener('click', openComparisonModal);
        modalBackdrop?.addEventListener('click', closeComparisonModal);
        modalCloseButton?.addEventListener('click', closeComparisonModal);

        /* KEYBOARD ACCESSIBILITY */

        document.addEventListener('keydown', function(event) {
            if (!modalIsOpen) return;

            if (event.key === 'Escape') {
                event.preventDefault();
                closeComparisonModal();
                return;
            }

            if (event.key !== 'Tab') return;

            const focusableElements = [
                ...modalContent.querySelectorAll(
                    'button:not([disabled]), a[href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
                )
            ].filter(element => element.getClientRects().length > 0);

            if (!focusableElements.length) {
                event.preventDefault();
                modalContent.focus();
                return;
            }

            const firstElement = focusableElements[0];
            const lastElement = focusableElements[focusableElements.length - 1];

            if (event.shiftKey && document.activeElement === firstElement) {
                event.preventDefault();
                lastElement.focus();
            } else if (!event.shiftKey && document.activeElement === lastElement) {
                event.preventDefault();
                firstElement.focus();
            }
        });

        /* ACTIVE SECTION NAVIGATION */

        const navigationLinks = [...page.querySelectorAll('.igmbap-nav-link')];

        const navigationSections = navigationLinks
            .map(link => {
                const target = link.getAttribute('href');

                if (!target || !target.startsWith('#')) return null;

                return page.querySelector(target);
            })
            .filter(Boolean);

        function setActiveNavigation(sectionId) {
            navigationLinks.forEach(link => {
                const isActive = link.getAttribute('href') === '#' + sectionId;

                link.classList.toggle('active', isActive);

                if (isActive) {
                    link.setAttribute('aria-current', 'location');
                } else {
                    link.removeAttribute('aria-current');
                }
            });
        }

        if ('IntersectionObserver' in window) {
            const navigationObserver = new IntersectionObserver(entries => {
                const visibleSections = entries
                    .filter(entry => entry.isIntersecting)
                    .sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);

                if (visibleSections.length) {
                    setActiveNavigation(visibleSections[0].target.id);
                }
            }, {
                root: null,
                rootMargin: '-100px 0px -65% 0px',
                threshold: 0
            });

            navigationSections.forEach(section => navigationObserver.observe(section));
        }

        /* SMOOTH NAVIGATION */

        page.querySelectorAll('a[href^="#igmbap-"]').forEach(link => {
            link.addEventListener('click', function(event) {
                const targetId = this.getAttribute('href');
                const targetElement = page.querySelector(targetId);

                if (!targetElement) return;

                event.preventDefault();

                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            });
        });

        /* INITIAL STATE */

        filterUniversities();
        updateComparisonBar();
        modal.setAttribute('aria-hidden', 'true');
    });
</script>

<x-new-footer />
