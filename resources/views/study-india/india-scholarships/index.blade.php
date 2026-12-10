<x-frontend-header />
<x-study-india-header />

<link rel="stylesheet" href="{{ asset('css/study-india/india-scholarships.css?v=5') }}">

@php
    $categories = [
        ['icon' => 'fa-landmark', 'title' => 'Government Scholarships', 'qualification' => ''],
        ['icon' => 'fa-graduation-cap', 'title' => 'Undergraduate', 'qualification' => 'Undergraduate'],
        ['icon' => 'fa-book-reader', 'title' => 'Postgraduate', 'qualification' => 'Postgraduate'],
        ['icon' => 'fa-medal', 'title' => 'Merit Based', 'qualification' => ''],
        ['icon' => 'fa-hand-holding-heart', 'title' => 'Need Based', 'qualification' => ''],
        ['icon' => 'fa-university', 'title' => 'Higher Education', 'qualification' => ''],
    ];

    $filterGroups = [
        'education_qualification' => [
            'label' => 'Education Qualification',
            'default' => 'All Qualifications',
            'options' => $filters['education_qualifications'] ?? [],
        ],
        'gender' => ['label' => 'Gender', 'default' => 'All Genders', 'options' => $filters['genders'] ?? []],
        'community' => [
            'label' => 'Community',
            'default' => 'All Communities',
            'options' => $filters['communities'] ?? [],
        ],
        'religion' => ['label' => 'Religion', 'default' => 'All Religions', 'options' => $filters['religions'] ?? []],
        'annual_percentage' => [
            'label' => 'Annual Percentage',
            'default' => 'All Percentages',
            'options' => $filters['percentages'] ?? [],
        ],
        'income' => [
            'label' => 'Annual Family Income',
            'default' => 'All Income Groups',
            'options' => $filters['incomes'] ?? [],
        ],
    ];

    $booleanFilters = [
        'disability' => 'Disability',
        'sports' => 'Sports',
        'exservice_men' => 'Ex-Servicemen',
    ];

    $documents = [
        ['fa-id-card', 'Identity Proof'],
        ['fa-graduation-cap', 'Academic Marksheet'],
        ['fa-wallet', 'Income Certificate'],
        ['fa-users', 'Caste / Community Certificate'],
        ['fa-university', 'Bank Account Details'],
        ['fa-image', 'Passport Size Photograph'],
    ];

    $faqs = [
        [
            'What is a scholarship?',
            'A scholarship is financial assistance offered to eligible students to support their education.',
        ],
        [
            'Who can apply for scholarships in India?',
            'Eligibility depends on the individual scholarship, including education, academic performance, income and other criteria.',
        ],
        [
            'Are scholarships available for undergraduate students?',
            'Yes, several scholarship schemes are available for undergraduate students.',
        ],
        [
            'Which documents are generally required?',
            'Common documents include academic marksheets, identity proof, income certificates and bank details.',
        ],
        [
            'How can I check my scholarship eligibility?',
            'Use the search and filter options to explore scholarship eligibility records. Verify the final criteria with the official scheme.',
        ],
    ];
@endphp

<div class="india-scholarship-page">

    {{-- Hero Section --}}
    <section class="india-scholarship-hero">
        <div class="india-scholarship-container">
            <div class="india-scholarship-hero-layout">

                {{-- Hero Content --}}
                <div class="india-scholarship-hero-content">
                    <span class="india-scholarship-tag">SCHOLARSHIP OPPORTUNITIES IN INDIA</span>
                    <h1>Find the Right Scholarship <span>For Your Bright Future</span></h1>
                    <p>Discover scholarship opportunities and explore financial assistance for your education.</p>

                    <form action="{{ route('study-india.india-scholarships.index') }}" method="GET"
                        class="india-scholarship-search">
                        <i class="fas fa-search"></i>
                        <input type="search" name="search" value="{{ request('search') }}"
                            placeholder="Search scholarship name..." aria-label="Search scholarship name">
                        <button type="submit">Search Scholarships <i class="fas fa-arrow-right"></i></button>
                    </form>

                    <div class="india-scholarship-hero-points">
                        <span><i class="fas fa-check-circle"></i> Explore Opportunities</span>
                        <span><i class="fas fa-check-circle"></i> Check Eligibility</span>
                        <span><i class="fas fa-check-circle"></i> Find Scholarships</span>
                    </div>
                </div>

                {{-- Counselling CTA --}}
                <div class="india-scholarship-counselling-card">
                    <div class="india-scholarship-counselling-icon"><i class="fas fa-headset"></i></div>
                    <span class="india-scholarship-counselling-label">NEED EXPERT GUIDANCE?</span>
                    <h2>Find the Right Scholarship for You</h2>
                    <p>Confused about scholarship eligibility? Get expert guidance to explore the right opportunities
                        for your education.</p>
                    <a href="#" class="india-scholarship-counselling-button ign-enquiry-popup-trigger"
                        data-source="India Scholarships - Online Education">Get Free Counselling <i
                            class="fas fa-arrow-right"></i></a>
                    <span class="india-scholarship-counselling-note"><i class="fas fa-check-circle"></i> Take the next
                        step towards your bright future</span>
                </div>

            </div>
        </div>
    </section>

    {{-- Scholarship Categories --}}
    <section class="india-scholarship-categories">
        <div class="india-scholarship-container">
            <div class="india-scholarship-section-heading">
                <span>EXPLORE OPPORTUNITIES</span>
                <h2>Scholarships for Every Student</h2>
                <p>Explore scholarships based on your education and eligibility.</p>
            </div>

            <div class="india-scholarship-category-grid">
                @foreach ($categories as $category)
                    <a href="{{ route('study-india.india-scholarships.index', $category['qualification'] ? ['education_qualification' => $category['qualification']] : []) }}"
                        class="india-scholarship-category-card">
                        <div class="india-scholarship-category-icon"><i class="fas {{ $category['icon'] }}"></i></div>
                        <h3>{{ $category['title'] }}</h3>
                        <span>Explore Scholarships <i class="fas fa-arrow-right"></i></span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Scholarship Listing and Eligibility --}}
    <section class="india-scholarship-listing" id="scholarship-filters">
        <div class="india-scholarship-container">
            <div class="india-scholarship-section-heading">
                <span>DISCOVER SCHOLARSHIPS</span>
                <h2>Find Your Scholarship</h2>
                <p>Use the search and filters to explore matching scholarship opportunities.</p>
            </div>

            <div class="india-scholarship-layout">

                {{-- Scholarship Filters --}}
                <aside class="india-scholarship-filter">
                    <div class="india-scholarship-filter-heading">
                        <h3><i class="fas fa-sliders-h"></i> Filters</h3>
                        <a href="{{ route('study-india.india-scholarships.index') }}">Clear All</a>
                    </div>

                    <form action="{{ route('study-india.india-scholarships.index') }}" method="GET"
                        class="india-scholarship-filter-form">

                        {{-- Dynamic Filters --}}
                        @foreach ($filterGroups as $name => $filter)
                            <div class="india-scholarship-filter-group">
                                <label for="{{ $name }}">{{ $filter['label'] }}</label>
                                <select id="{{ $name }}" name="{{ $name }}">
                                    <option value="">{{ $filter['default'] }}</option>
                                    @foreach ($filter['options'] as $option)
                                        <option value="{{ $option }}" @selected(request($name) == $option)>
                                            {{ $option }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endforeach

                        {{-- Yes/No Filters --}}
                        @foreach ($booleanFilters as $name => $label)
                            <div class="india-scholarship-filter-group">
                                <label for="{{ $name }}">{{ $label }}</label>
                                <select id="{{ $name }}" name="{{ $name }}">
                                    <option value="">Any</option>
                                    <option value="Yes" @selected(request($name) == 'Yes')>Yes</option>
                                    <option value="No" @selected(request($name) == 'No')>No</option>
                                </select>
                            </div>
                        @endforeach

                        {{-- Location Filter --}}
                        <div class="india-scholarship-filter-group">
                            <label for="india">Location</label>
                            <select id="india" name="india">
                                <option value="">All Locations</option>
                                <option value="In" @selected(request('india') == 'In')>India</option>
                                <option value="Out" @selected(request('india') == 'Out')>Outside India</option>
                            </select>
                        </div>

                        {{-- Preserve Existing Search and Scholarship --}}
                        @foreach (['search', 'scholarship'] as $parameter)
                            @if (request()->filled($parameter))
                                <input type="hidden" name="{{ $parameter }}" value="{{ request($parameter) }}">
                            @endif
                        @endforeach

                        <button type="submit" class="india-scholarship-filter-button"><i class="fas fa-filter"></i>
                            Apply Filters</button>
                    </form>
                </aside>

                {{-- Scholarship Results --}}
                <div class="india-scholarship-results">

                    {{-- Results Search --}}
                    <div class="india-scholarship-results-search">
                        <form action="{{ route('study-india.india-scholarships.index') }}" method="GET"
                            class="india-scholarship-results-search-form">
                            <div class="india-scholarship-results-search-input">
                                <i class="fas fa-search"></i>
                                <input type="search" name="search" value="{{ request('search') }}"
                                    placeholder="Search scholarship by name..." aria-label="Search scholarship by name">
                            </div>

                            @if (request()->filled('scholarship'))
                                <input type="hidden" name="scholarship" value="{{ request('scholarship') }}">
                            @endif

                            <button type="submit" class="india-scholarship-results-search-button">Search <i
                                    class="fas fa-arrow-right"></i></button>

                            @if (request()->filled('search'))
                                <a href="{{ route('study-india.india-scholarships.index', request()->only(['scholarship'])) }}"
                                    class="india-scholarship-clear-search">Clear Search</a>
                            @endif
                        </form>
                    </div>

                    {{-- Selected Scholarship Eligibility Details --}}
                    @if ($selectedScholarship)
                        <div class="india-scholarship-eligibility" id="india-scholarship-eligibility">
                            <div class="india-scholarship-eligibility-heading">
                                <div>
                                    <span class="india-scholarship-card-label">SCHOLARSHIP ELIGIBILITY DETAILS</span>
                                    <h3>{{ $selectedScholarship }}</h3>
                                    <p>Review the eligibility requirements and combinations associated with this
                                        scholarship.</p>
                                </div>
                                <span class="india-scholarship-eligibility-count">{{ $eligibilityRecords->total() }}
                                    Total Records</span>
                            </div>

                            @if ($eligibilityRecords->isNotEmpty())
                                {{-- Records Information --}}
                                <div class="india-scholarship-record-info">
                                    <span>Showing <strong>{{ $eligibilityRecords->firstItem() }}</strong> to
                                        <strong>{{ $eligibilityRecords->lastItem() }}</strong> of
                                        <strong>{{ $eligibilityRecords->total() }}</strong> eligibility records</span>
                                </div>

                                {{-- Eligibility Table --}}
                                <div class="india-scholarship-eligibility-table-wrapper">
                                    <table class="india-scholarship-eligibility-table">
                                        <thead>
                                            <tr>
                                                @foreach (['#', 'Education Qualification', 'Gender', 'Community', 'Religion', 'Annual Percentage', 'Annual Family Income', 'Disability', 'Sports', 'Ex-Servicemen', 'Location'] as $heading)
                                                    <th>{{ $heading }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($eligibilityRecords as $record)
                                                <tr>
                                                    <td>{{ $eligibilityRecords->firstItem() + $loop->index }}</td>
                                                    <td>{{ $record->education_qualification ?: '—' }}</td>
                                                    <td>{{ $record->gender ?: '—' }}</td>
                                                    <td>{{ $record->community ?: '—' }}</td>
                                                    <td>{{ $record->religion ?: '—' }}</td>
                                                    <td>{{ $record->annual_percentage ?: '—' }}</td>
                                                    <td>{{ $record->income ?: '—' }}</td>
                                                    <td>{{ $record->disability ?: '—' }}</td>
                                                    <td>{{ $record->sports ?: '—' }}</td>
                                                    <td>{{ $record->exservice_men ?: '—' }}</td>
                                                    <td>{{ $record->india === 'In' ? 'India' : ($record->india === 'Out' ? 'Outside India' : ($record->india ?: '—')) }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>


                                {{-- Eligibility Pagination --}}
                                @if ($eligibilityRecords->hasPages())
                                    <div class="isp-pagination">
                                        {{ $eligibilityRecords->withQueryString()->links('vendor.pagination.india-scholarships') }}
                                    </div>
                                @endif
                            @else
                                <div class="india-scholarship-empty">
                                    <i class="fas fa-info-circle"></i>
                                    <h3>No Eligibility Records Found</h3>
                                    <p>No eligibility combinations are currently available for this scholarship.</p>
                                </div>
                            @endif

                            {{-- Back Button --}}
                            <a href="{{ route('study-india.india-scholarships.index', request()->except(['scholarship', 'page', 'eligibility_page'])) }}"
                                class="india-scholarship-back-button">
                                <i class="fas fa-arrow-left"></i> Back to All Scholarships
                            </a>
                        </div>
                    @else
                        {{-- Available Scholarships --}}
                        <div class="india-scholarship-results-heading">
                            <div>
                                <h3>Available Scholarships</h3>
                                <p>Explore opportunities from our scholarship dataset.</p>
                            </div>
                            <span>{{ $scholarships->total() }} Results</span>
                        </div>

                        <div class="india-scholarship-card-list">
                            @forelse ($scholarships as $scholarship)
                                <article class="india-scholarship-card">
                                    <div class="india-scholarship-card-icon"><i class="fas fa-graduation-cap"></i>
                                    </div>
                                    <div class="india-scholarship-card-content">
                                        <span class="india-scholarship-card-label">SCHOLARSHIP OPPORTUNITY</span>
                                        <h3>{{ $scholarship->name }}</h3>
                                        <div class="india-scholarship-card-meta">
                                            <span><i class="fas fa-list"></i>
                                                {{ $scholarship->eligibility_combinations }} Eligibility Records</span>
                                        </div>
                                        <p>Explore eligibility criteria and check whether your profile matches this
                                            scholarship.</p>
                                    </div>
                                    <div class="india-scholarship-card-action">
                                        <a
                                            href="{{ route('study-india.india-scholarships.index', array_merge(request()->except(['scholarship_page', 'eligibility_page', 'page', 'scholarship']), ['scholarship' => $scholarship->name])) }}#india-scholarship-eligibility">
                                            Explore Eligibility <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </article>
                            @empty
                                <div class="india-scholarship-empty">
                                    <i class="fas fa-search"></i>
                                    <h3>No Scholarships Found</h3>
                                    <p>Try changing your search or filter criteria.</p>
                                    <a href="{{ route('study-india.india-scholarships.index') }}">View All
                                        Scholarships</a>
                                </div>
                            @endforelse
                        </div>

                        {{-- Scholarship Pagination --}}
                        @if ($scholarships->hasPages())
                            <div class="isp-pagination">
                                {{ $scholarships->withQueryString()->links('vendor.pagination.india-scholarships') }}
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- How to Find a Scholarship --}}
    <section class="india-scholarship-how-to">
        <div class="india-scholarship-container">
            <div class="india-scholarship-section-heading">
                <span>SIMPLE PROCESS</span>
                <h2>How to Find Your Scholarship</h2>
                <p>Follow these simple steps to explore and apply for scholarship opportunities.</p>
            </div>

            <div class="india-scholarship-steps">
                @foreach ([['01', 'fa-search', 'Explore Scholarships', 'Search scholarships according to your education level.'], ['02', 'fa-user-check', 'Check Eligibility', 'Review the eligibility requirements for each opportunity.'], ['03', 'fa-file-alt', 'Prepare Documents', 'Keep your academic and identity documents ready.'], ['04', 'fa-paper-plane', 'Apply', 'Visit the official scholarship portal to apply.']] as [$number, $icon, $title, $description])
                    <div class="india-scholarship-step">
                        <span>{{ $number }}</span>
                        <i class="fas {{ $icon }}"></i>
                        <h3>{{ $title }}</h3>
                        <p>{{ $description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Required Documents --}}
    <section class="india-scholarship-documents">
        <div class="india-scholarship-container">
            <div class="india-scholarship-section-heading">
                <span>GET PREPARED</span>
                <h2>Common Documents Required</h2>
                <p>Keep these commonly requested documents ready before applying.</p>
            </div>

            <div class="india-scholarship-document-grid">
                @foreach ($documents as [$icon, $title])
                    <div class="india-scholarship-document-card">
                        <i class="fas {{ $icon }}"></i>
                        <h3>{{ $title }}</h3>
                    </div>
                @endforeach
            </div>

            <p class="india-scholarship-document-note">Document requirements vary depending on the scholarship scheme.
                Always verify the official application guidelines.</p>
        </div>
    </section>

    {{-- Frequently Asked Questions --}}
    <section class="india-scholarship-faq">
        <div class="india-scholarship-container">
            <div class="india-scholarship-section-heading">
                <span>HAVE QUESTIONS?</span>
                <h2>Frequently Asked Questions</h2>
            </div>

            <div class="india-scholarship-faq-list">
                @foreach ($faqs as [$question, $answer])
                    <div class="india-scholarship-faq-item">
                        <button type="button" class="india-scholarship-faq-question" aria-expanded="false">
                            <span>{{ $question }}</span>
                            <i class="fas fa-plus"></i>
                        </button>
                        <div class="india-scholarship-faq-answer">
                            <p>{{ $answer }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

</div>

<x-university-enquiry-popup :courses="$courses ?? []" />

<script src="{{ asset('js/study-india/india-scholarships.js?v=5') }}"></script>

<x-frontend-footer />
