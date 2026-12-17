<link rel="stylesheet" href="{{ asset('css/ignition-courses/ignition-courses-index.css') }}">

<x-study-india-header />

@php
    // Temporary frontend data. Connect to database later.
    $courseCategories = ['All Courses', 'Management', 'Commerce', 'Computer Applications', 'Engineering'];

    $courses = [
        [
            'name' => 'Master of Business Administration',
            'short_name' => 'MBA',
            'category' => 'Management',
            'level' => 'Postgraduate',
            'duration' => '2 Years',
            'mode' => 'Online / Distance / Regular',
            'description' =>
                'Build management, leadership and business skills with a programme designed for career growth.',
            'slug' => 'mba',
            'tags' => ['Popular', 'Career Focused'],
        ],
        [
            'name' => 'Bachelor of Business Administration',
            'short_name' => 'BBA',
            'category' => 'Management',
            'level' => 'Undergraduate',
            'duration' => '3 Years',
            'mode' => 'Online / Distance / Regular',
            'description' => 'Develop a strong foundation in business operations, marketing, finance and management.',
            'slug' => 'bba',
            'tags' => ['Undergraduate'],
        ],
        [
            'name' => 'Bachelor of Computer Applications',
            'short_name' => 'BCA',
            'category' => 'Computer Applications',
            'level' => 'Undergraduate',
            'duration' => '3 Years',
            'mode' => 'Online / Distance / Regular',
            'description' => 'Explore programming, software development, databases and modern computing technologies.',
            'slug' => 'bca',
            'tags' => ['Technology'],
        ],
        [
            'name' => 'Master of Computer Applications',
            'short_name' => 'MCA',
            'category' => 'Computer Applications',
            'level' => 'Postgraduate',
            'duration' => '2 Years',
            'mode' => 'Online / Distance / Regular',
            'description' =>
                'Advance your technical knowledge in software engineering, computing and application development.',
            'slug' => 'mca',
            'tags' => ['Postgraduate'],
        ],
        [
            'name' => 'Bachelor of Commerce',
            'short_name' => 'B.Com',
            'category' => 'Commerce',
            'level' => 'Undergraduate',
            'duration' => '3 Years',
            'mode' => 'Online / Distance / Regular',
            'description' => 'Understand accounting, taxation, business law, economics and financial management.',
            'slug' => 'bcom',
            'tags' => ['Commerce'],
        ],
        [
            'name' => 'Master of Commerce',
            'short_name' => 'M.Com',
            'category' => 'Commerce',
            'level' => 'Postgraduate',
            'duration' => '2 Years',
            'mode' => 'Online / Distance / Regular',
            'description' => 'Strengthen your understanding of advanced accounting, finance, economics and commerce.',
            'slug' => 'mcom',
            'tags' => ['Postgraduate'],
        ],
        [
            'name' => 'Bachelor of Technology',
            'short_name' => 'B.Tech',
            'category' => 'Engineering',
            'level' => 'Undergraduate',
            'duration' => '4 Years',
            'mode' => 'Regular',
            'description' => 'Build technical expertise through engineering fundamentals and specialised disciplines.',
            'slug' => 'btech',
            'tags' => ['Engineering'],
        ],
        [
            'name' => 'Master of Technology',
            'short_name' => 'M.Tech',
            'category' => 'Engineering',
            'level' => 'Postgraduate',
            'duration' => '2 Years',
            'mode' => 'Regular',
            'description' => 'Develop advanced engineering knowledge and technical specialisation.',
            'slug' => 'mtech',
            'tags' => ['Engineering'],
        ],
    ];
@endphp

<main class="iedu-cidx-page">

    {{-- HERO --}}
    <section class="iedu-cidx-hero">
        <div class="iedu-cidx-container">
            <div class="iedu-cidx-hero-content">
                <span class="iedu-cidx-eyebrow">
                    <span class="iedu-cidx-eyebrow-dot"></span>
                    EXPLORE YOUR OPTIONS
                </span>

                <h1>Find the Right Course for Your <span>Future</span></h1>

                <p>
                    Explore courses across leading study areas, understand your options
                    and discover universities offering programmes that match your goals.
                </p>

                <div class="iedu-cidx-hero-stats">
                    <div>
                        <strong>{{ count($courses) }}+</strong>
                        <span>Course options</span>
                    </div>
                    <div>
                        <strong>5</strong>
                        <span>Study areas</span>
                    </div>
                    <div>
                        <strong>3</strong>
                        <span>Study modes</span>
                    </div>
                </div>
            </div>

            <div class="iedu-cidx-hero-visual">
                <div class="iedu-cidx-visual-orbit iedu-cidx-orbit-one"></div>
                <div class="iedu-cidx-visual-orbit iedu-cidx-orbit-two"></div>

                <div class="iedu-cidx-visual-main">
                    <span class="iedu-cidx-visual-label">YOUR NEXT STEP</span>
                    <div class="iedu-cidx-visual-icon">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <h3>Learn. Grow. Achieve.</h3>
                    <p>Choose a course that moves your ambitions forward.</p>
                    <div class="iedu-cidx-visual-line">
                        <span></span>
                    </div>
                </div>

                <div class="iedu-cidx-floating-tag iedu-cidx-tag-top">
                    <i class="fa-solid fa-book-open"></i>
                    Explore Courses
                </div>

                <div class="iedu-cidx-floating-tag iedu-cidx-tag-bottom">
                    <i class="fa-solid fa-bullseye"></i>
                    Build Your Career
                </div>
            </div>
        </div>
    </section>


    {{-- EXPLORE BY STUDY AREA --}}
    <section class="iedu-cidx-streams">
        <div class="iedu-cidx-container">
            <div class="iedu-cidx-section-heading">
                <div>
                    <span class="iedu-cidx-section-kicker">FIND YOUR INTEREST</span>
                    <h2>Explore by Study Area</h2>
                    <p>Start with a subject area that matches your interests and ambitions.</p>
                </div>
            </div>

            <div class="iedu-cidx-stream-grid">
                <button type="button" class="iedu-cidx-stream-card" data-stream="Management">
                    <span class="iedu-cidx-stream-icon"><i class="fa-solid fa-chart-line"></i></span>
                    <span class="iedu-cidx-stream-info">
                        <strong>Management</strong>
                        <small>MBA, BBA and business programmes</small>
                    </span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

                <button type="button" class="iedu-cidx-stream-card" data-stream="Commerce">
                    <span class="iedu-cidx-stream-icon"><i class="fa-solid fa-calculator"></i></span>
                    <span class="iedu-cidx-stream-info">
                        <strong>Commerce</strong>
                        <small>B.Com, M.Com and finance programmes</small>
                    </span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

                <button type="button" class="iedu-cidx-stream-card" data-stream="Computer Applications">
                    <span class="iedu-cidx-stream-icon"><i class="fa-solid fa-laptop-code"></i></span>
                    <span class="iedu-cidx-stream-info">
                        <strong>Computer Applications</strong>
                        <small>BCA, MCA and technology programmes</small>
                    </span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>

                <button type="button" class="iedu-cidx-stream-card" data-stream="Engineering">
                    <span class="iedu-cidx-stream-icon"><i class="fa-solid fa-gears"></i></span>
                    <span class="iedu-cidx-stream-info">
                        <strong>Engineering</strong>
                        <small>B.Tech, M.Tech and technical programmes</small>
                    </span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </section>


    {{-- COURSE EXPLORER --}}
    <section class="iedu-cidx-explorer" id="iedu-cidx-explorer">
        <div class="iedu-cidx-container">

            <div class="iedu-cidx-section-heading">
                <div>
                    <span class="iedu-cidx-section-kicker">COURSE DIRECTORY</span>
                    <h2>Explore Courses</h2>
                    <p>Find a programme that fits your interests and career plans.</p>
                </div>
                <span class="iedu-cidx-result-count">
                    <strong id="iedu-cidx-count">{{ count($courses) }}</strong> courses available
                </span>
            </div>

            {{-- SEARCH --}}
            <div class="iedu-cidx-search-panel">
                <div class="iedu-cidx-search-field">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" id="iedu-cidx-search"
                        placeholder="Search by course name, degree or subject..." aria-label="Search courses">
                    <button type="button" id="iedu-cidx-search-btn">Search Courses</button>
                </div>

                <div class="iedu-cidx-filter-row">
                    <div class="iedu-cidx-filter-group">
                        <label for="iedu-cidx-level">Course Level</label>
                        <select id="iedu-cidx-level">
                            <option value="">All Levels</option>
                            <option value="Undergraduate">Undergraduate</option>
                            <option value="Postgraduate">Postgraduate</option>
                        </select>
                    </div>

                    <div class="iedu-cidx-filter-group">
                        <label for="iedu-cidx-mode">Study Mode</label>
                        <select id="iedu-cidx-mode">
                            <option value="">All Modes</option>
                            <option value="online">Online</option>
                            <option value="distance">Distance</option>
                            <option value="regular">Regular</option>
                        </select>
                    </div>

                    <button type="button" id="iedu-cidx-reset" class="iedu-cidx-reset">
                        <i class="fa-solid fa-rotate-left"></i>
                        Reset Filters
                    </button>
                </div>
            </div>

            {{-- CATEGORY TABS --}}
            <div class="iedu-cidx-category-list" id="iedu-cidx-categories">
                @foreach ($courseCategories as $index => $category)
                    <button type="button" class="iedu-cidx-category-btn {{ $index === 0 ? 'active' : '' }}"
                        data-category="{{ $index === 0 ? 'all' : $category }}">
                        {{ $category }}
                    </button>
                @endforeach
            </div>

            {{-- COURSE CARDS --}}
            <div class="iedu-cidx-course-grid" id="iedu-cidx-grid">
                @foreach ($courses as $course)
                    <article class="iedu-cidx-course-card"
                        data-name="{{ strtolower($course['name'] . ' ' . $course['short_name'] . ' ' . $course['description']) }}"
                        data-category="{{ $course['category'] }}" data-level="{{ $course['level'] }}"
                        data-mode="{{ strtolower($course['mode']) }}">
                        <div class="iedu-cidx-card-top">
                            <div class="iedu-cidx-degree-icon">
                                <i class="fa-solid fa-graduation-cap"></i>
                            </div>

                            <span class="iedu-cidx-course-level">
                                {{ $course['level'] }}
                            </span>
                        </div>

                        <div class="iedu-cidx-card-tags">
                            @foreach ($course['tags'] as $tag)
                                <span>{{ $tag }}</span>
                            @endforeach
                        </div>

                        <div class="iedu-cidx-card-title">
                            <span class="iedu-cidx-short-name">{{ $course['short_name'] }}</span>
                            <h3>{{ $course['name'] }}</h3>
                        </div>

                        <p class="iedu-cidx-card-description">
                            {{ $course['description'] }}
                        </p>

                        <div class="iedu-cidx-card-meta">
                            <div>
                                <i class="fa-regular fa-clock"></i>
                                <span>{{ $course['duration'] }}</span>
                            </div>
                            <div>
                                <i class="fa-solid fa-laptop"></i>
                                <span>{{ $course['mode'] }}</span>
                            </div>
                        </div>

                        <div class="iedu-cidx-card-footer">
                            <span class="iedu-cidx-card-category">{{ $course['category'] }}</span>

                            <a href="{{ route('ignition-courses.show', $course['slug']) }}"
                                class="iedu-cidx-view-link">
                                Explore Course
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- NO RESULTS --}}
            <div class="iedu-cidx-empty" id="iedu-cidx-empty" hidden>
                <div class="iedu-cidx-empty-icon">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <h3>No matching courses found</h3>
                <p>Try another search term or change your filters.</p>
                <button type="button" id="iedu-cidx-empty-reset">Clear All Filters</button>
            </div>

        </div>
    </section>


    {{-- POPULAR COURSE SPOTLIGHT --}}
    <section class="iedu-cidx-popular">
        <div class="iedu-cidx-container">
            <div class="iedu-cidx-section-heading">
                <div>
                    <span class="iedu-cidx-section-kicker">STUDENT FAVOURITES</span>
                    <h2>Popular Courses to Explore</h2>
                    <p>Take a closer look at some of the programmes students frequently explore.</p>
                </div>

                <a href="#iedu-cidx-explorer" class="iedu-cidx-text-link">
                    Browse all courses <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="iedu-cidx-popular-grid">
                <article class="iedu-cidx-popular-card iedu-cidx-popular-featured">
                    <div class="iedu-cidx-popular-art">
                        <span>MBA</span>
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                    <div class="iedu-cidx-popular-content">
                        <span class="iedu-cidx-popular-label">MANAGEMENT</span>
                        <h3>Master of Business Administration</h3>
                        <p>Explore business, leadership, finance and management specialisations.</p>
                        <div class="iedu-cidx-popular-meta">
                            <span><i class="fa-regular fa-clock"></i> 2 Years</span>
                            <span><i class="fa-solid fa-graduation-cap"></i> Postgraduate</span>
                        </div>
                        <a href="{{ route('ignition-courses.show', 'mba') }}">
                            Explore MBA <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </article>

                <article class="iedu-cidx-popular-card">
                    <div class="iedu-cidx-popular-art">
                        <span>BCA</span>
                        <i class="fa-solid fa-code"></i>
                    </div>
                    <div class="iedu-cidx-popular-content">
                        <span class="iedu-cidx-popular-label">COMPUTER APPLICATIONS</span>
                        <h3>Bachelor of Computer Applications</h3>
                        <p>Build foundations in programming, software and computing.</p>
                        <div class="iedu-cidx-popular-meta">
                            <span><i class="fa-regular fa-clock"></i> 3 Years</span>
                            <span><i class="fa-solid fa-graduation-cap"></i> Undergraduate</span>
                        </div>
                        <a href="{{ route('ignition-courses.show', 'bca') }}">
                            Explore BCA <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </article>

                <article class="iedu-cidx-popular-card">
                    <div class="iedu-cidx-popular-art">
                        <span>BBA</span>
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                    <div class="iedu-cidx-popular-content">
                        <span class="iedu-cidx-popular-label">MANAGEMENT</span>
                        <h3>Bachelor of Business Administration</h3>
                        <p>Understand business operations, marketing and management.</p>
                        <div class="iedu-cidx-popular-meta">
                            <span><i class="fa-regular fa-clock"></i> 3 Years</span>
                            <span><i class="fa-solid fa-graduation-cap"></i> Undergraduate</span>
                        </div>
                        <a href="{{ route('ignition-courses.show', 'bba') }}">
                            Explore BBA <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </section>



    {{-- STUDY MODE GUIDE --}}
    <section class="iedu-cidx-mode-guide">
        <div class="iedu-cidx-container">
            <div class="iedu-cidx-section-heading">
                <div>
                    <span class="iedu-cidx-section-kicker">FLEXIBLE LEARNING</span>
                    <h2>Choose How You Want to Study</h2>
                    <p>Different learning formats offer different ways to manage your education.</p>
                </div>
            </div>

            <div class="iedu-cidx-mode-grid">
                <article class="iedu-cidx-mode-card">
                    <div class="iedu-cidx-mode-icon">
                        <i class="fa-solid fa-display"></i>
                    </div>
                    <h3>Online Learning</h3>
                    <p>Study through digital classes, online resources and flexible learning platforms.</p>
                    <span>Learn from anywhere</span>
                </article>

                <article class="iedu-cidx-mode-card">
                    <div class="iedu-cidx-mode-icon">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                    <h3>Distance Learning</h3>
                    <p>Learn through structured study materials and supported self-paced learning.</p>
                    <span>Flexible study schedule</span>
                </article>

                <article class="iedu-cidx-mode-card">
                    <div class="iedu-cidx-mode-icon">
                        <i class="fa-solid fa-building-columns"></i>
                    </div>
                    <h3>Regular Learning</h3>
                    <p>Attend campus-based classes and participate in in-person academic activities.</p>
                    <span>Campus-based education</span>
                </article>
            </div>
        </div>
    </section>



    {{-- HOW TO CHOOSE A COURSE --}}
    <section class="iedu-cidx-choice">
        <div class="iedu-cidx-container">
            <div class="iedu-cidx-choice-layout">
                <div class="iedu-cidx-choice-heading">
                    <span class="iedu-cidx-section-kicker">MAKE AN INFORMED DECISION</span>
                    <h2>How to Choose the Right Course?</h2>
                    <p>
                        A good course choice starts with understanding your interests,
                        academic background and future direction.
                    </p>
                    <a href="{{ url('/#counselling') }}" class="iedu-cidx-choice-link">
                        Get expert guidance <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="iedu-cidx-choice-list">
                    <div class="iedu-cidx-choice-item">
                        <span>01</span>
                        <div>
                            <h3>Identify Your Interests</h3>
                            <p>Think about the subjects and areas you enjoy learning.</p>
                        </div>
                    </div>

                    <div class="iedu-cidx-choice-item">
                        <span>02</span>
                        <div>
                            <h3>Check Your Eligibility</h3>
                            <p>Understand the academic qualifications required for admission.</p>
                        </div>
                    </div>

                    <div class="iedu-cidx-choice-item">
                        <span>03</span>
                        <div>
                            <h3>Compare Duration and Study Modes</h3>
                            <p>Explore programme duration and available learning formats.</p>
                        </div>
                    </div>

                    <div class="iedu-cidx-choice-item">
                        <span>04</span>
                        <div>
                            <h3>Explore Universities and Careers</h3>
                            <p>Compare universities, programme details and possible career paths.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ADMISSION JOURNEY --}}
    <section class="iedu-cidx-admission">
        <div class="iedu-cidx-container">
            <div class="iedu-cidx-section-heading">
                <div>
                    <span class="iedu-cidx-section-kicker">YOUR NEXT STEPS</span>
                    <h2>From Course Search to Admission</h2>
                    <p>A simple overview of the usual admission journey.</p>
                </div>
            </div>

            <div class="iedu-cidx-admission-steps">
                <div class="iedu-cidx-admission-step">
                    <span class="iedu-cidx-step-number">01</span>
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <h3>Explore Courses</h3>
                    <p>Find programmes that match your interests.</p>
                </div>

                <div class="iedu-cidx-admission-step">
                    <span class="iedu-cidx-step-number">02</span>
                    <i class="fa-solid fa-scale-balanced"></i>
                    <h3>Compare Options</h3>
                    <p>Review universities, eligibility and study modes.</p>
                </div>

                <div class="iedu-cidx-admission-step">
                    <span class="iedu-cidx-step-number">03</span>
                    <i class="fa-solid fa-user-check"></i>
                    <h3>Check Eligibility</h3>
                    <p>Confirm the programme's admission requirements.</p>
                </div>

                <div class="iedu-cidx-admission-step">
                    <span class="iedu-cidx-step-number">04</span>
                    <i class="fa-solid fa-file-signature"></i>
                    <h3>Apply for Admission</h3>
                    <p>Follow the selected university's application process.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- COURSE FAQ --}}
    <section class="iedu-cidx-faq">
        <div class="iedu-cidx-container">
            <div class="iedu-cidx-section-heading">
                <div>
                    <span class="iedu-cidx-section-kicker">COMMON QUESTIONS</span>
                    <h2>Course Discovery FAQs</h2>
                    <p>Some useful answers before you choose your programme.</p>
                </div>
            </div>

            <div class="iedu-cidx-faq-list">
                <details>
                    <summary>How do I find a course that matches my interests?
                        <i class="fa-solid fa-plus"></i>
                    </summary>
                    <p>Start by exploring the study areas, then use the course search and filters to narrow down your
                        options.</p>
                </details>

                <details>
                    <summary>What is the difference between undergraduate and postgraduate courses?
                        <i class="fa-solid fa-plus"></i>
                    </summary>
                    <p>Undergraduate programmes are generally pursued after completing higher secondary education.
                        Postgraduate programmes are generally pursued after completing a relevant bachelor's degree.</p>
                </details>

                <details>
                    <summary>Can I compare courses offered by different universities?
                        <i class="fa-solid fa-plus"></i>
                    </summary>
                    <p>Yes. Open an individual course page to explore available universities and compare programme
                        information where comparison is supported.</p>
                </details>

                <details>
                    <summary>Are online and distance courses available for every programme?
                        <i class="fa-solid fa-plus"></i>
                    </summary>
                    <p>No. Study modes depend on the programme and university. Always verify the available mode and
                        recognition status before applying.</p>
                </details>

                <details>
                    <summary>How can I understand the eligibility requirements?
                        <i class="fa-solid fa-plus"></i>
                    </summary>
                    <p>Check the eligibility information on the individual course and university pages. Requirements can
                        vary by institution and programme.</p>
                </details>
            </div>
        </div>
    </section>


</main>

<x-new-footer />

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('iedu-cidx-search');
        const searchButton = document.getElementById('iedu-cidx-search-btn');
        const levelFilter = document.getElementById('iedu-cidx-level');
        const modeFilter = document.getElementById('iedu-cidx-mode');
        const resetButton = document.getElementById('iedu-cidx-reset');
        const emptyResetButton = document.getElementById('iedu-cidx-empty-reset');
        const categoryButtons = document.querySelectorAll('.iedu-cidx-category-btn');
        const cards = document.querySelectorAll('.iedu-cidx-course-card');
        const emptyState = document.getElementById('iedu-cidx-empty');
        const countElement = document.getElementById('iedu-cidx-count');

        let selectedCategory = 'all';

        function filterCourses() {
            const query = searchInput.value.trim().toLowerCase();
            const level = levelFilter.value;
            const mode = modeFilter.value.toLowerCase();
            let visibleCount = 0;

            cards.forEach(function(card) {
                const matchesSearch = !query || card.dataset.name.includes(query);
                const matchesCategory = selectedCategory === 'all' ||
                    card.dataset.category === selectedCategory;
                const matchesLevel = !level || card.dataset.level === level;
                const matchesMode = !mode || card.dataset.mode.includes(mode);

                const visible = matchesSearch && matchesCategory && matchesLevel && matchesMode;

                card.hidden = !visible;

                if (visible) visibleCount++;
            });

            countElement.textContent = visibleCount;
            emptyState.hidden = visibleCount !== 0;
        }

        function resetFilters() {
            searchInput.value = '';
            levelFilter.value = '';
            modeFilter.value = '';
            selectedCategory = 'all';

            categoryButtons.forEach(function(button) {
                button.classList.toggle('active', button.dataset.category === 'all');
            });

            filterCourses();
        }

        searchButton.addEventListener('click', filterCourses);
        searchInput.addEventListener('input', filterCourses);
        levelFilter.addEventListener('change', filterCourses);
        modeFilter.addEventListener('change', filterCourses);
        resetButton.addEventListener('click', resetFilters);
        emptyResetButton.addEventListener('click', resetFilters);

        categoryButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                selectedCategory = button.dataset.category;

                categoryButtons.forEach(function(item) {
                    item.classList.toggle('active', item === button);
                });

                filterCourses();
            });
        });

        searchInput.addEventListener('keydown', function(event) {
            if (event.key === 'Enter') filterCourses();
        });

        document.querySelectorAll('.iedu-cidx-stream-card').forEach(function(button) {
            button.addEventListener('click', function() {
                const stream = button.dataset.stream;
                const categoryButton = document.querySelector(
                    '.iedu-cidx-category-btn[data-category="' + stream + '"]'
                );

                if (categoryButton) {
                    categoryButton.click();
                    document.getElementById('iedu-cidx-explorer').scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    });
</script>
