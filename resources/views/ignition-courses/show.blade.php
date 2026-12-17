@php
    /*
    |--------------------------------------------------------------------------
    | MBA COURSE PROFILE
    | Temporary frontend data - database integration can be added later.
    |--------------------------------------------------------------------------
    */

    $course = [
        'name' => 'Master of Business Administration',
        'short_name' => 'MBA',
        'full_form' => 'Master of Business Administration',
        'description' => 'Explore MBA programmes offered by recognised universities. Understand the course structure, explore specializations, compare universities and find a programme that aligns with your career goals.',
        'duration' => '2 Years',
        'level' => 'Postgraduate',
        'stream' => 'Management',
        'eligibility' => "Bachelor's Degree",
    ];

    $universities = [
        [
            'id' => 1,
            'name' => 'NMIMS',
            'location' => 'Mumbai, Maharashtra',
            'state' => 'Maharashtra',
            'type' => 'Deemed',
            'mode' => 'Online',
            'duration' => '2 Years',
            'recognition' => 'UGC',
            'specialization' => 'Marketing',
            'description' => 'Management education with flexible online learning options.',
        ],
        [
            'id' => 2,
            'name' => 'Amity University',
            'location' => 'Noida, Uttar Pradesh',
            'state' => 'Uttar Pradesh',
            'type' => 'Private',
            'mode' => 'Online',
            'duration' => '2 Years',
            'recognition' => 'UGC',
            'specialization' => 'Finance',
            'description' => 'Flexible learning with a range of management specializations.',
        ],
        [
            'id' => 3,
            'name' => 'Manipal University',
            'location' => 'Jaipur, Rajasthan',
            'state' => 'Rajasthan',
            'type' => 'Private',
            'mode' => 'Online',
            'duration' => '2 Years',
            'recognition' => 'UGC',
            'specialization' => 'Human Resource',
            'description' => 'Online MBA programme designed for working professionals.',
        ],
        [
            'id' => 4,
            'name' => 'D.Y. Patil University',
            'location' => 'Navi Mumbai, Maharashtra',
            'state' => 'Maharashtra',
            'type' => 'Private',
            'mode' => 'Online',
            'duration' => '2 Years',
            'recognition' => 'UGC',
            'specialization' => 'Marketing',
            'description' => 'Management programme with flexible study options.',
        ],
    ];

    $specializations = [
        ['name' => 'Marketing Management', 'description' => 'Brand strategy, consumer behaviour and market research.', 'icon' => 'fa-bullhorn'],
        ['name' => 'Finance Management', 'description' => 'Financial planning, investment and business finance.', 'icon' => 'fa-chart-line'],
        ['name' => 'Human Resource Management', 'description' => 'Talent management, recruitment and organisational development.', 'icon' => 'fa-users'],
        ['name' => 'Business Analytics', 'description' => 'Business intelligence, data interpretation and decision-making.', 'icon' => 'fa-chart-pie'],
        ['name' => 'Operations Management', 'description' => 'Supply chains, process management and operations strategy.', 'icon' => 'fa-gears'],
        ['name' => 'International Business', 'description' => 'Global markets, international trade and business strategy.', 'icon' => 'fa-globe'],
    ];

    $syllabus = [
        [
            'semester' => 'Semester 1',
            'subjects' => [
                ['name' => 'Principles of Management', 'description' => 'Understand the fundamentals of management, including planning, organising, leadership, coordination and controlling business activities.'],
                ['name' => 'Business Communication', 'description' => 'Develop professional communication skills through business writing, presentations, interpersonal communication and workplace interactions.'],
                ['name' => 'Financial Accounting', 'description' => 'Learn the fundamentals of financial statements, accounting principles, financial records and interpretation of business transactions.'],
                ['name' => 'Managerial Economics', 'description' => 'Explore economic concepts, market structures, demand analysis and resource allocation for managerial decision-making.'],
            ],
        ],
        [
            'semester' => 'Semester 2',
            'subjects' => [
                ['name' => 'Marketing Management', 'description' => 'Study marketing concepts, consumer behaviour, market segmentation, branding and strategies for developing products and services.'],
                ['name' => 'Human Resource Management', 'description' => 'Understand recruitment, employee development, performance management, workplace relations and organisational behaviour.'],
                ['name' => 'Business Statistics', 'description' => 'Develop an understanding of statistical methods, data interpretation, probability and quantitative techniques used in business.'],
                ['name' => 'Financial Management', 'description' => 'Learn about financial planning, capital budgeting, investment decisions and the management of organisational financial resources.'],
            ],
        ],
        [
            'semester' => 'Semester 3',
            'subjects' => [
                ['name' => 'Strategic Management', 'description' => 'Explore business strategy, competitive analysis, strategic planning and the processes involved in achieving organisational objectives.'],
                ['name' => 'Operations Management', 'description' => 'Understand production planning, quality management, supply chain processes and operational efficiency.'],
                ['name' => 'Business Research Methods', 'description' => 'Learn research design, data collection, analysis methods and interpretation of findings for business-related research.'],
                ['name' => 'Specialization Subjects', 'description' => 'Study advanced subjects based on the selected specialization, depending on the university curriculum.'],
            ],
        ],
        [
            'semester' => 'Semester 4',
            'subjects' => [
                ['name' => 'Business Ethics', 'description' => 'Understand ethical decision-making, corporate responsibility, professional conduct and governance in business organisations.'],
                ['name' => 'Project Work', 'description' => 'Apply management concepts to a business problem through research, analysis, project planning and practical recommendations.'],
                ['name' => 'Elective Subjects', 'description' => 'Explore elective subjects offered by the university to develop additional knowledge in selected management areas.'],
                ['name' => 'Advanced Specialization Subjects', 'description' => 'Develop deeper knowledge of the chosen specialization through advanced topics and applied learning.'],
            ],
        ],
    ];

    $careers = [
        ['name' => 'Business Analyst', 'icon' => 'fa-chart-line', 'description' => 'Analyse business operations, identify improvement opportunities, interpret data and support organisations in making informed strategic decisions.'],
        ['name' => 'Marketing Manager', 'icon' => 'fa-bullhorn', 'description' => 'Plan marketing campaigns, understand customer behaviour, manage brand activities and develop strategies to promote products and services.'],
        ['name' => 'Human Resource Manager', 'icon' => 'fa-users', 'description' => 'Manage recruitment, employee engagement, performance evaluation, workforce planning and organisational development activities.'],
        ['name' => 'Financial Analyst', 'icon' => 'fa-coins', 'description' => 'Evaluate financial information, prepare reports, analyse business performance and assist with budgeting and financial planning.'],
        ['name' => 'Operations Manager', 'icon' => 'fa-gears', 'description' => 'Oversee daily business operations, improve processes, coordinate teams and help organisations achieve operational efficiency.'],
        ['name' => 'Project Manager', 'icon' => 'fa-diagram-project', 'description' => 'Coordinate project activities, manage timelines and resources, monitor progress and work towards achieving project objectives.'],
    ];

    $faqs = [
        ['question' => 'What is the duration of an MBA programme?', 'answer' => 'Many MBA programmes are structured over two years. The exact duration and permitted completion period depend on the university and programme format.'],
        ['question' => 'Who is eligible to apply for an MBA?', 'answer' => "Applicants generally need a recognised bachelor's degree. Minimum marks and other eligibility conditions may vary between universities."],
        ['question' => 'Can I pursue an MBA online?', 'answer' => 'Some universities offer online MBA programmes. Before applying, check the programme recognition, mode of delivery and admission requirements.'],
        ['question' => 'What specializations are available in an MBA?', 'answer' => 'Common areas include Marketing, Finance, Human Resources, Business Analytics, Operations and International Business. Available options vary by university.'],
        ['question' => 'How can I compare MBA universities?', 'answer' => 'Use the university finder on this page to search, apply filters and select up to three universities for a side-by-side comparison.'],
        ['question' => 'Does every university have the same MBA syllabus?', 'answer' => 'No. Universities design their own curriculum. Subjects, semester structure and specialization options can differ between programmes.'],
    ];

    $admissionSteps = [
        [
            'label' => 'UNIVERSITY SELECTION',
            'title' => 'Research and Select the Right University',
            'description' => 'Shortlist universities offering MBA and compare their recognition, curriculum, study modes, academic support and admission schedules.',
            'tasks' => ['Identify universities offering the programme.', 'Verify university recognition and applicable approvals.', 'Compare curriculum, specialisations and learning modes.', 'Review student support and admission deadlines.'],
            'outcome' => 'A shortlist of suitable universities with clear admission requirements.',
        ],
        [
            'label' => 'ELIGIBILITY CHECK',
            'title' => 'Check Your Academic Eligibility',
            'description' => 'Review the admission criteria of your selected universities to ensure that your educational qualifications meet the programme requirements.',
            'tasks' => ['Check the minimum qualifying examination.', 'Verify minimum marks or CGPA requirements.', 'Confirm accepted qualifications and subject requirements.', 'Check final-year admission and entrance exam conditions.'],
            'outcome' => 'Confirmation that you meet the university eligibility criteria.',
        ],
        [
            'label' => 'REGISTRATION',
            'title' => 'Register on the Official University Admission Portal',
            'description' => 'Visit the official university website and create an applicant account to access the online admission application.',
            'tasks' => ['Visit the official university admission portal.', 'Select the MBA programme and academic session.', 'Enter your personal and contact details.', 'Complete OTP verification, if required.', 'Save your applicant ID and login credentials.'],
            'outcome' => 'A successfully created applicant account.',
        ],
        [
            'label' => 'APPLICATION FORM',
            'title' => 'Fill Out the University Application Form',
            'description' => 'Complete the application form with accurate personal, academic and programme-related information.',
            'tasks' => ['Enter personal and contact information.', 'Provide previous academic qualifications and marks.', 'Select your programme and specialisation.', 'Choose the preferred study mode, if available.', 'Review all details before submitting the form.'],
            'outcome' => 'A completed application containing accurate information.',
        ],
        [
            'label' => 'DOCUMENT UPLOAD',
            'title' => 'Upload the Required Documents',
            'description' => 'Prepare clear digital copies of the documents required by the university and upload them through the admission portal.',
            'tasks' => ['Upload qualifying degree certificates and mark sheets.', 'Provide Class 10 and Class 12 records, if requested.', 'Upload accepted identity proof.', 'Submit photograph and signature in the prescribed format.', 'Attach additional certificates wherever applicable.', 'Check file format, size and document readability.'],
            'outcome' => 'All mandatory supporting documents uploaded successfully.',
        ],
        [
            'label' => 'APPLICATION PAYMENT',
            'title' => 'Pay the Application Fee, If Applicable',
            'description' => 'Review the application fee and complete payment through the authorised university payment gateway.',
            'tasks' => ['Check the application fee and additional charges.', 'Review the cancellation and refund policy.', 'Use an authorised payment method.', 'Verify the transaction status.', 'Download and save the payment receipt.'],
            'outcome' => 'Successful payment with a transaction acknowledgement, where required.',
        ],
        [
            'label' => 'SELECTION PROCESS',
            'title' => 'Complete the Entrance or Selection Process',
            'description' => 'Some universities may require an entrance examination, interview, aptitude test or other assessment before granting admission.',
            'tasks' => ['Confirm the applicable selection method.', 'Review the examination pattern and syllabus.', 'Download the admit card or interview invitation, if issued.', 'Attend the required assessment.', 'Check results and selection updates.'],
            'outcome' => 'Completion of the required selection assessment, if applicable.',
        ],
        [
            'label' => 'APPLICATION VERIFICATION',
            'title' => 'Complete Application and Document Verification',
            'description' => 'The university reviews your application, academic records and supporting documents to verify your eligibility.',
            'tasks' => ['Track your application status regularly.', 'Check registered email and mobile notifications.', 'Respond to university queries within the deadline.', 'Correct incomplete or unreadable documents.', 'Complete online or physical verification, if required.'],
            'outcome' => 'Completion of the university verification requirements.',
        ],
        [
            'label' => 'ADMISSION CONFIRMATION',
            'title' => 'Receive and Review Your Admission Offer',
            'description' => 'After evaluating your application, the university may issue an admission offer or provisional admission letter.',
            'tasks' => ['Check your admission or selection status.', 'Verify programme, specialisation and study mode.', 'Confirm the academic session.', 'Review admission conditions and pending requirements.', 'Check the offer acceptance deadline.'],
            'outcome' => 'An official admission offer with clear enrolment instructions.',
        ],
        [
            'label' => 'FINAL ENROLMENT',
            'title' => 'Complete Enrolment and Begin Your Academic Journey',
            'description' => 'Complete the remaining admission formalities and activate your student account to begin the academic programme.',
            'tasks' => ['Accept the admission offer within the deadline.', 'Complete applicable programme fee formalities.', 'Submit pending academic documents.', 'Obtain your student registration or enrolment number.', 'Access the student portal and learning resources.', 'Attend orientation and review the academic calendar.'],
            'outcome' => 'Successful completion of enrolment and official admission confirmation.',
        ],
    ];
@endphp

<link rel="stylesheet" href="{{ asset('css/ignition-courses/ignition-courses-show.css') }}">

<x-study-india-header />

<main class="igmbap-page" id="igmbap-page">

    {{-- HERO --}}
    <section class="igmbap-hero" id="igmbap-top">
        <div class="igmbap-container">

            <nav class="igmbap-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <span>/</span>
                <a href="{{ url('/courses') }}">Courses</a>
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
                        <a href="#igmbap-enquiry" class="igmbap-btn igmbap-btn-outline">
                            Get Free Counselling
                        </a>
                    </div>
                </div>

                <div class="igmbap-hero-visual">
                    <div class="igmbap-hero-image">
                        <img src="{{ asset('img/campus/legacy-excellence.jpg') }}"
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

            <a href="#igmbap-enquiry" class="igmbap-nav-action">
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
                <span class="igmbap-section-tag">01 / Course Overview</span>
                <h2>What is {{ $course['short_name'] }}?</h2>
                <p>Understand the programme, its learning areas and the opportunities it can help you explore.</p>
            </div>

            <div class="igmbap-about-card">
                <p>
                    The {{ $course['full_form'] }} is a postgraduate management programme designed to develop
                    knowledge of business functions, organisational management, leadership and strategic
                    decision-making.
                </p>

                <p>
                    The programme generally covers areas such as finance, marketing, human resources, operations
                    and business strategy. Students can also explore specialised subjects depending on the
                    university and programme.
                </p>

                <p>
                    When selecting an MBA programme, consider the university, curriculum, study mode, admission
                    requirements, recognition and available specializations.
                </p>
            </div>
        </section>

        {{-- SPECIALIZATIONS --}}
        <section class="igmbap-section" id="igmbap-specializations">
            <div class="igmbap-section-heading">
                <span class="igmbap-section-tag">02 / Areas of Study</span>
                <h2>Explore MBA Specializations</h2>
                <p>
                    An MBA offers multiple specialization options that help students develop expertise in a
                    particular business and management discipline. Explore the major areas of study, understand
                    their academic focus and discover the skills each specialization helps you develop.
                </p>
            </div>

            <div class="igmbap-specialization-grid">
                @foreach ($specializations as $specialization)
                    <article class="igmbap-specialization-card">
                        <span class="igmbap-specialization-icon">
                            <i class="fa-solid {{ $specialization['icon'] }}"></i>
                        </span>
                        <div>
                            <h3>{{ $specialization['name'] }}</h3>
                            <p>{{ $specialization['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="igmbap-specialization-info">
                <h3>How Do MBA Specializations Work?</h3>
                <p>
                    MBA specializations allow students to concentrate on a particular business function while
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
                    <li><strong>Personal interests:</strong> Identify the business subjects and professional activities that genuinely interest you.</li>
                    <li><strong>Academic strengths:</strong> Consider your existing knowledge, educational background and subjects in which you perform well.</li>
                    <li><strong>Career direction:</strong> Understand the type of roles and business functions you would like to explore after completing your MBA.</li>
                    <li><strong>Curriculum:</strong> Compare the subjects, electives, projects and practical learning opportunities offered by different universities.</li>
                    <li><strong>Industry relevance:</strong> Explore how the specialization connects with current business practices and industry requirements.</li>
                    <li><strong>University availability:</strong> Check whether your preferred specialization is offered by the selected university and in your chosen study mode.</li>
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
            </div>
        </section>

        {{-- UNIVERSITY FINDER --}}
        <section class="igmbap-section igmbap-university-section" id="igmbap-universities">
            <div class="igmbap-section-heading">
                <span class="igmbap-section-tag">03 / University Discovery</span>
                <h2>Find Universities Offering {{ $course['short_name'] }}</h2>
                <p>Explore universities, narrow your choices with filters and compare programmes before making a decision.</p>
            </div>

            <div class="igmbap-finder">
                <div class="igmbap-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" id="igmbap-search" placeholder="Search by university name..." aria-label="Search universities">
                    <button type="button" id="igmbap-search-btn">Search</button>
                </div>

                <div class="igmbap-filter-grid">
                    <div class="igmbap-filter-field">
                        <label for="igmbap-location">Location</label>
                        <select id="igmbap-location">
                            <option value="">All Locations</option>
                            @foreach (collect($universities)->pluck('state')->unique() as $state)
                                <option value="{{ strtolower($state) }}">{{ $state }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="igmbap-filter-field">
                        <label for="igmbap-mode">Study Mode</label>
                        <select id="igmbap-mode">
                            <option value="">All Modes</option>
                            <option value="online">Online</option>
                            <option value="distance">Distance</option>
                            <option value="regular">Regular</option>
                        </select>
                    </div>

                    <div class="igmbap-filter-field">
                        <label for="igmbap-type">University Type</label>
                        <select id="igmbap-type">
                            <option value="">All Types</option>
                            <option value="private">Private</option>
                            <option value="deemed">Deemed</option>
                            <option value="government">Government</option>
                        </select>
                    </div>

                    <div class="igmbap-filter-field">
                        <label for="igmbap-recognition">Recognition</label>
                        <select id="igmbap-recognition">
                            <option value="">All Recognitions</option>
                            <option value="ugc">UGC</option>
                            <option value="naac">NAAC</option>
                            <option value="aicte">AICTE</option>
                        </select>
                    </div>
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
                @foreach ($universities as $university)
                    <article class="igmbap-university-card"
                        data-name="{{ strtolower($university['name']) }}"
                        data-location="{{ strtolower($university['location']) }}"
                        data-state="{{ strtolower($university['state']) }}"
                        data-type="{{ strtolower($university['type']) }}"
                        data-mode="{{ strtolower($university['mode']) }}"
                        data-recognition="{{ strtolower($university['recognition']) }}">

                        <div class="igmbap-university-top">
                            <div class="igmbap-university-logo">
                                <i class="fa-solid fa-building-columns"></i>
                            </div>
                            <span class="igmbap-recognition">{{ $university['recognition'] }}</span>
                        </div>

                        <h3>{{ $university['name'] }}</h3>

                        <p class="igmbap-university-location">
                            <i class="fa-solid fa-location-dot"></i> {{ $university['location'] }}
                        </p>

                        <p class="igmbap-university-description">{{ $university['description'] }}</p>

                        <div class="igmbap-university-details">
                            <div><span>Study Mode</span><strong>{{ $university['mode'] }}</strong></div>
                            <div><span>Duration</span><strong>{{ $university['duration'] }}</strong></div>
                            <div><span>University Type</span><strong>{{ $university['type'] }}</strong></div>
                        </div>

                        <div class="igmbap-university-actions">
                            <label class="igmbap-compare-check">
                                <input type="checkbox" class="igmbap-compare-input"
                                    value="{{ $university['id'] }}"
                                    data-name="{{ $university['name'] }}"
                                    data-location="{{ $university['location'] }}"
                                    data-mode="{{ $university['mode'] }}"
                                    data-duration="{{ $university['duration'] }}"
                                    data-type="{{ $university['type'] }}"
                                    data-recognition="{{ $university['recognition'] }}"
                                    data-specialization="{{ $university['specialization'] }}">
                                <span>Compare</span>
                            </label>

                            <a href="#igmbap-enquiry" class="igmbap-view-link">
                                Enquire <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </article>
                @endforeach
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
                <span class="igmbap-section-tag">04 / Admission Guide</span>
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
                    <p>Applicants generally need a recognised bachelor's degree from a recognised university.</p>
                </article>

                <article class="igmbap-info-card">
                    <span class="igmbap-info-icon"><i class="fa-solid fa-percent"></i></span>
                    <h3>Minimum Marks</h3>
                    <p>Minimum percentage or grade requirements may differ depending on the university and programme.</p>
                </article>

                <article class="igmbap-info-card">
                    <span class="igmbap-info-icon"><i class="fa-solid fa-file-lines"></i></span>
                    <h3>Required Documents</h3>
                    <p>Applicants may need academic certificates, identity proof, photographs and other documents specified by the university.</p>
                </article>

                <article class="igmbap-info-card">
                    <span class="igmbap-info-icon"><i class="fa-solid fa-clipboard-check"></i></span>
                    <h3>Admission Requirements</h3>
                    <p>Review the application process, eligibility, selection criteria and admission schedule of your chosen university.</p>
                </article>
            </div>

            <div class="igmbap-admission-heading">
                <span class="igmbap-admission-heading-icon"><i class="fa-solid fa-route"></i></span>
                <div>
                    <span class="igmbap-section-tag">Step-by-Step Guide</span>
                    <h3>How to Get Admission in {{ $course['short_name'] }}?</h3>
                    <p>Follow these 10 essential steps to understand the admission process, from selecting a university to completing enrolment.</p>
                </div>
            </div>

            <div class="igmbap-admission-timeline">
                @foreach ($admissionSteps as $index => $step)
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
                @endforeach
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
                <span class="igmbap-section-tag">05 / Course Curriculum</span>
                <h2>{{ $course['short_name'] }} Syllabus & Subjects</h2>
                <p>
                    Explore the semester-wise curriculum, understand the subjects covered in each stage, and
                    discover the knowledge and practical skills you can develop throughout the programme.
                </p>
            </div>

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
                <span class="igmbap-section-tag">06 / Career Pathways</span>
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
                @foreach ($careers as $career)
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
                @endforeach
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
                <span class="igmbap-section-tag">07 / Common Questions</span>
                <h2>Frequently Asked Questions</h2>
                <p>Find answers to common questions about the {{ $course['short_name'] }} programme.</p>
            </div>

            <div class="igmbap-faq-list">
                @foreach ($faqs as $faq)
                    <details class="igmbap-faq-item">
                        <summary>
                            <strong>{{ $faq['question'] }}</strong>
                            <i class="fa-solid fa-plus"></i>
                        </summary>
                        <p>{{ $faq['answer'] }}</p>
                    </details>
                @endforeach
            </div>
        </section>

    </div>
</main>

{{-- UNIVERSITY COMPARISON MODAL --}}
<div class="igmbap-modal" id="igmbap-modal" aria-hidden="true">
    <div class="igmbap-modal-backdrop" id="igmbap-modal-close"></div>

    <div class="igmbap-modal-content"
        role="dialog"
        aria-modal="true"
        aria-labelledby="igmbap-modal-title"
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    const page = document.getElementById('igmbap-page');
    if (!page) return;

    const getElement = id => document.getElementById('igmbap-' + id);

    const searchInput = getElement('search');
    const searchButton = getElement('search-btn');
    const locationFilter = getElement('location');
    const modeFilter = getElement('mode');
    const typeFilter = getElement('type');
    const recognitionFilter = getElement('recognition');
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

    if (!searchInput || !locationFilter || !modeFilter || !typeFilter ||
        !recognitionFilter || !modal || !modalContent || !comparisonTable) {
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
        const recognitionValue = recognitionFilter.value.toLowerCase();

        let visibleCount = 0;

        universityCards.forEach(card => {
            const matchesSearch = (card.dataset.name || '').includes(searchValue);

            const matchesLocation = !locationValue ||
                card.dataset.state === locationValue ||
                (card.dataset.location || '').includes(locationValue);

            const matchesMode = !modeValue || card.dataset.mode === modeValue;
            const matchesType = !typeValue || card.dataset.type === typeValue;
            const matchesRecognition = !recognitionValue ||
                card.dataset.recognition === recognitionValue;

            const isVisible = matchesSearch && matchesLocation &&
                matchesMode && matchesType && matchesRecognition;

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

    [searchInput, locationFilter, modeFilter, typeFilter, recognitionFilter]
        .forEach(element => {
            element.addEventListener('input', filterUniversities);
            element.addEventListener('change', filterUniversities);
        });

    searchButton?.addEventListener('click', filterUniversities);

    searchInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            filterUniversities();
        }
    });

    /* RESET FILTERS */

    resetButton?.addEventListener('click', function () {
        searchInput.value = '';
        locationFilter.value = '';
        modeFilter.value = '';
        typeFilter.value = '';
        recognitionFilter.value = '';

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
        input.addEventListener('change', function () {
            if (getSelectedUniversities().length > 3) {
                this.checked = false;
                alert('You can compare a maximum of 3 universities at a time.');
            }

            updateComparisonBar();
        });
    });

    clearComparisonButton?.addEventListener('click', function () {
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
        return [
            { label: 'University Name', key: 'name' },
            { label: 'Location', key: 'location' },
            { label: 'University Type', key: 'type' },
            { label: 'Recognition', key: 'recognition' },
            { label: 'Study Mode', key: 'mode' },
            { label: 'Course Duration', key: 'duration' },
            { label: 'Specialization', key: 'specialization' }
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

    document.addEventListener('keydown', function (event) {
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
        link.addEventListener('click', function (event) {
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