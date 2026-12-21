<?php

namespace Database\Seeders;

use App\Models\CommonCourse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\CommonCourseUniversity;
use App\Models\CommonUniversity;
use App\Models\CommonUniversityProgram;

class CommonCourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            [
                'name' => 'Master of Business Administration',
                'short_name' => 'MBA',
                'image' => 'img/ign-courses/mba-hero.png',
                'full_form' => 'Master of Business Administration',
                'slug' => 'mba',
                'category' => 'Management',
                'eligibility' => 'Bachelor’s Degree',
                'educational_qualification' => 'Bachelor’s Degree from a recognised university.',
                'level' => 'Postgraduate',
                'duration' => '2 Years',
                'mode' => 'Online / Regular / Distance',
                'description' => 'Develop advanced business knowledge in leadership, marketing, finance, human resources and strategic management to prepare for managerial and leadership roles.',
                'tags' => ['MBA', 'Management', 'Business'],
                'is_popular' => true,
            ],
            [
                'name' => 'Bachelor of Business Administration',
                'short_name' => 'BBA',
                 'image' => 'img/ign-courses/bba-hero.png',
                'full_form' => 'Bachelor of Business Administration',
                'slug' => 'bba',
                'category' => 'Management',
                'eligibility' => '12th Pass',
                'educational_qualification' => '12th Pass from a recognised board.',
                'level' => 'Undergraduate',
                'duration' => '3 Years',
                'mode' => 'Online / Regular / Distance',
                'description' => 'Build a strong foundation in business principles, marketing, finance, organisational behaviour and entrepreneurship while developing essential management skills.',
                'tags' => ['BBA', 'Management', 'Business'],
                'is_popular' => true,
            ],
            [
                'name' => 'Bachelor of Computer Applications',
                'short_name' => 'BCA',
                 'image' => 'img/ign-courses/bca-hero.png',
                'full_form' => 'Bachelor of Computer Applications',
                'slug' => 'bca',
                'category' => 'Computer Applications',
                'eligibility' => '12th Pass',
                'educational_qualification' => '12th Pass from a recognised board, preferably with Mathematics.',
                'level' => 'Undergraduate',
                'duration' => '3 Years',
                'mode' => 'Online / Regular / Distance',
                'description' => 'Learn programming languages, database management, web development, computer networks and software fundamentals to build a career in information technology.',
                'tags' => ['BCA', 'Computer Applications', 'IT'],
                'is_popular' => true,
            ],
            [
                'name' => 'Master of Computer Applications',
                'short_name' => 'MCA',
                 'image' => 'img/ign-courses/mca-hero.png',
                'full_form' => 'Master of Computer Applications',
                'slug' => 'mca',
                'category' => 'Computer Applications',
                'eligibility' => 'Bachelor’s Degree',
                'educational_qualification' => 'Bachelor’s Degree in Computer Applications or a related field.',
                'level' => 'Postgraduate',
                'duration' => '2 Years',
                'mode' => 'Online / Regular / Distance',
                'description' => 'Gain advanced expertise in software engineering, application development, data science, artificial intelligence and modern computing technologies.',
                'tags' => ['MCA', 'Computer Applications', 'IT'],
                'is_popular' => false,
            ],
            [
                'name' => 'Bachelor of Commerce',
                'short_name' => 'B.Com',
                 'image' => 'img/ign-courses/bcom-hero.png',
                'full_form' => 'Bachelor of Commerce',
                'slug' => 'bcom',
                'category' => 'Commerce',
                'eligibility' => '12th Pass',
                'educational_qualification' => '12th Pass from a recognised board.',
                'level' => 'Undergraduate',
                'duration' => '3 Years',
                'mode' => 'Online / Regular / Distance',
                'description' => 'Understand accounting, business economics, taxation, banking and financial management while developing practical knowledge of commerce and business operations.',
                'tags' => ['B.Com', 'Commerce', 'Finance'],
                'is_popular' => false,
            ],
            [
                'name' => 'Master of Commerce',
                'short_name' => 'M.Com',
                 'image' => 'img/ign-courses/mcom-hero.png',
                'full_form' => 'Master of Commerce',
                'slug' => 'mcom',
                'category' => 'Commerce',
                'eligibility' => 'Bachelor’s Degree',
                'educational_qualification' => 'Bachelor’s Degree in Commerce or equivalent.',
                'level' => 'Postgraduate',
                'duration' => '2 Years',
                'mode' => 'Online / Regular / Distance',
                'description' => 'Explore advanced concepts in accounting, corporate finance, taxation, investment management and business research for specialised commerce and finance careers.',
                'tags' => ['M.Com', 'Commerce', 'Finance'],
                'is_popular' => false,
            ],
            [
                'name' => 'Bachelor of Technology',
                'short_name' => 'B.Tech',
                 'image' => 'img/ign-courses/btech-hero.png',
                'full_form' => 'Bachelor of Technology',
                'slug' => 'btech',
                'category' => 'Engineering',
                'eligibility' => '12th Pass',
                'educational_qualification' => '12th Pass with Physics and Mathematics.',
                'level' => 'Undergraduate',
                'duration' => '4 Years',
                'mode' => 'Regular',
                'description' => 'Develop technical and problem-solving skills through engineering fundamentals, practical laboratory work, technical projects and specialised engineering disciplines.',
                'tags' => ['B.Tech', 'Engineering', 'Technology'],
                'is_popular' => false,
            ],
            [
                'name' => 'Master of Technology',
                'short_name' => 'M.Tech',
                 'image' => 'img/ign-courses/mtech-hero.png',
                'full_form' => 'Master of Technology',
                'slug' => 'mtech',
                'category' => 'Engineering',
                'eligibility' => 'Bachelor’s Degree',
                'educational_qualification' => 'B.Tech or B.E. Degree in a relevant discipline.',
                'level' => 'Postgraduate',
                'duration' => '2 Years',
                'mode' => 'Regular',
                'description' => 'Specialise in advanced engineering concepts through technical research, innovation, complex problem-solving and in-depth study of a chosen engineering discipline.',
                'tags' => ['M.Tech', 'Engineering', 'Technology'],
                'is_popular' => false,
            ],
        ];

        DB::transaction(function () use ($courses) {
            foreach ($courses as $index => $courseData) {
                $courseData['sort_order'] = $index + 1;
                $courseData['status'] = true;

                // Remove educational qualification before saving to common_courses.
                $courseAttributes = $courseData;

                unset($courseAttributes['educational_qualification']);

                $course = CommonCourse::updateOrCreate(
                    ['slug' => $courseData['slug']],
                    $courseAttributes
                );



                $course->details()->updateOrCreate(
                    ['common_course_id' => $course->id],
                    [
                        'overview' => $courseData['description'],
                        'eligibility' => $courseData['eligibility'],
                        'educational_qualification' => $courseData['educational_qualification'],
                        'admission_process' => 'Review eligibility, complete the application, submit the required documents and follow the university admission     process.',
                        'syllabus_overview' => 'The syllabus is organised according to the course structure and selected specialization.',
                        'course_structure' => 'Course structure and subjects vary by programme and university.',
                        'career_overview' => 'Career opportunities depend on the course, specialization, skills and experience.',
                        'scope' => 'Explore relevant career paths and higher education opportunities after completing the course.',
                        'average_duration' => $courseData['duration'],
                        'study_mode' => $courseData['mode'],
                        'meta_title' => $courseData['name'] . ' - Course Details',
                        'meta_description' => $courseData['description'],
                    ]
                );

                $this->seedContents($course);
                $this->seedCourseUniversities();
            }
        });
    }


    private function seedContents(CommonCourse $course): void
    {
        $shortName = $course->short_name;
        $courseName = $course->name;

        /*
    |--------------------------------------------------------------------------
    | SPECIALIZATIONS
    |--------------------------------------------------------------------------
    */

        $specializations = [
            'MBA' => [
                ['Marketing Management', 'Brand strategy, consumer behaviour and market research.', 'fa-bullhorn'],
                ['Finance Management', 'Financial planning, investment and business finance.', 'fa-chart-line'],
                ['Human Resource Management', 'Talent management, recruitment and organisational development.', 'fa-users'],
                ['Business Analytics', 'Business intelligence, data interpretation and decision-making.', 'fa-chart-pie'],
                ['Operations Management', 'Supply chains, process management and operations strategy.', 'fa-gears'],
                ['International Business', 'Global markets, international trade and business strategy.', 'fa-globe'],
            ],

            'BBA' => [
                ['Marketing', 'Marketing fundamentals, branding and consumer behaviour.', 'fa-bullhorn'],
                ['Finance', 'Financial planning, accounting and business finance.', 'fa-chart-line'],
                ['Human Resource Management', 'Recruitment, employee development and workplace management.', 'fa-users'],
                ['International Business', 'International markets and global business operations.', 'fa-globe'],
                ['Business Analytics', 'Data analysis, business intelligence and decision-making.', 'fa-chart-pie'],
                ['Entrepreneurship', 'Startup development, business planning and innovation.', 'fa-lightbulb'],
            ],

            'BCA' => [
                ['Cloud Computing', 'Cloud infrastructure, services and computing platforms.', 'fa-cloud'],
                ['Data Science', 'Data analysis, statistics and data-driven applications.', 'fa-chart-pie'],
                ['Artificial Intelligence', 'Intelligent systems, machine learning and automation.', 'fa-brain'],
                ['Cyber Security', 'Information security, network protection and risk management.', 'fa-shield-halved'],
                ['Web Development', 'Website development, frontend and backend technologies.', 'fa-code'],
                ['Mobile Application Development', 'Mobile software development and application technologies.', 'fa-mobile-screen'],
            ],

            'MCA' => [
                ['Data Science', 'Advanced data analysis and computational techniques.', 'fa-chart-pie'],
                ['Artificial Intelligence', 'Advanced AI, machine learning and intelligent applications.', 'fa-brain'],
                ['Cloud Computing', 'Cloud architecture and distributed computing.', 'fa-cloud'],
                ['Cyber Security', 'Advanced security systems and information protection.', 'fa-shield-halved'],
                ['Software Engineering', 'Software architecture, development and quality management.', 'fa-laptop-code'],
                ['Full Stack Development', 'Advanced frontend, backend and application development.', 'fa-code'],
            ],

            'B.Com' => [
                ['Accounting', 'Financial accounting and business records.', 'fa-calculator'],
                ['Finance', 'Financial management and investment fundamentals.', 'fa-chart-line'],
                ['Banking', 'Banking operations and financial services.', 'fa-building-columns'],
                ['Taxation', 'Tax principles and compliance fundamentals.', 'fa-file-invoice'],
                ['Business Administration', 'Business operations, management and organisational practices.', 'fa-briefcase'],
                ['E-Commerce', 'Online business operations and digital commerce management.', 'fa-cart-shopping'],
            ],

            'M.Com' => [
                ['Accounting and Finance', 'Advanced accounting and financial management.', 'fa-calculator'],
                ['Banking and Insurance', 'Banking systems and insurance management.', 'fa-building-columns'],
                ['Taxation', 'Advanced taxation and financial compliance.', 'fa-file-invoice'],
                ['Business Management', 'Business administration and organisational strategy.', 'fa-briefcase'],
                ['International Business', 'International trade, global finance and business operations.', 'fa-globe'],
                ['Financial Management', 'Advanced financial planning, analysis and investment management.', 'fa-chart-line'],
            ],

            'B.Tech' => [
                ['Computer Science Engineering', 'Programming, computing systems and software development.', 'fa-laptop-code'],
                ['Mechanical Engineering', 'Mechanical systems, design and manufacturing.', 'fa-gears'],
                ['Civil Engineering', 'Construction, infrastructure and structural design.', 'fa-building'],
                ['Electrical Engineering', 'Electrical systems, circuits and power technology.', 'fa-bolt'],
                ['Electronics and Communication Engineering', 'Electronic devices, communication systems and circuits.', 'fa-microchip'],
                ['Information Technology', 'Information systems, software and network technologies.', 'fa-network-wired'],
            ],

            'M.Tech' => [
                ['Computer Science Engineering', 'Advanced computing and software technologies.', 'fa-laptop-code'],
                ['Structural Engineering', 'Advanced structural analysis and design.', 'fa-building'],
                ['VLSI Design', 'Integrated circuits and semiconductor design.', 'fa-microchip'],
                ['Mechanical Engineering', 'Advanced mechanical systems and engineering design.', 'fa-gears'],
                ['Artificial Intelligence and Machine Learning', 'Advanced AI algorithms and intelligent computing systems.', 'fa-brain'],
                ['Data Science and Engineering', 'Advanced data analytics, modelling and computational methods.', 'fa-chart-pie'],
            ],
        ];

        foreach ($specializations[$shortName] ?? [] as $index => $item) {
            [$title, $description, $icon] = $item;

            $course->contents()->updateOrCreate(
                [
                    'content_type' => 'specialization',
                    'title' => $title,
                ],
                [
                    'description' => $description,
                    'icon' => $icon,
                    'content_data' => [],
                    'sort_order' => $index + 1,
                    'status' => true,
                ]
            );
        }

        /*
    |--------------------------------------------------------------------------
    | CAREER OPPORTUNITIES
    |--------------------------------------------------------------------------
    */

        $careers = [
            'MBA' => [
                ['Business Analyst', 'Analyse business operations, interpret data and support strategic decisions.', 'fa-chart-line'],
                ['Marketing Manager', 'Manage marketing campaigns, branding and customer engagement.', 'fa-bullhorn'],
                ['Human Resource Manager', 'Manage recruitment, employee engagement and workforce planning.', 'fa-users'],
                ['Financial Analyst', 'Analyse financial information and support business financial planning.', 'fa-coins'],
                ['Operations Manager', 'Coordinate business operations and improve organisational processes.', 'fa-gears'],
                ['Project Manager', 'Coordinate project resources, schedules and delivery.', 'fa-diagram-project'],
            ],

            'BBA' => [
                ['Business Development Executive', 'Support business growth and identify new opportunities.', 'fa-briefcase'],
                ['Marketing Executive', 'Assist with marketing campaigns and promotional activities.', 'fa-bullhorn'],
                ['Operations Executive', 'Coordinate business operations and daily activities.', 'fa-gears'],
                ['HR Executive', 'Support recruitment and employee management activities.', 'fa-users'],
                ['Sales Executive', 'Build customer relationships and achieve sales targets.', 'fa-handshake'],
                ['Business Analyst', 'Study business processes and prepare operational reports.', 'fa-chart-line'],
            ],

            'BCA' => [
                ['Software Developer', 'Develop and maintain software applications.', 'fa-code'],
                ['Web Developer', 'Build and maintain websites and web applications.', 'fa-globe'],
                ['System Analyst', 'Analyse system requirements and improve technology solutions.', 'fa-computer'],
                ['IT Support Executive', 'Provide technical support and troubleshoot IT issues.', 'fa-headset'],
                ['Database Administrator', 'Manage databases, data security and performance.', 'fa-database'],
                ['Mobile App Developer', 'Develop and maintain mobile applications.', 'fa-mobile-screen'],
            ],

            'MCA' => [
                ['Software Engineer', 'Design and develop software systems and applications.', 'fa-code'],
                ['Data Analyst', 'Analyse datasets and generate useful business insights.', 'fa-chart-pie'],
                ['Application Developer', 'Develop and maintain computer and mobile applications.', 'fa-mobile-screen'],
                ['System Architect', 'Design and plan software and technology architecture.', 'fa-diagram-project'],
                ['Database Administrator', 'Manage database systems and ensure data availability.', 'fa-database'],
                ['Cloud Engineer', 'Build, manage and maintain cloud-based technology solutions.', 'fa-cloud'],
            ],

            'B.Com' => [
                ['Accountant', 'Maintain financial records and prepare accounting reports.', 'fa-calculator'],
                ['Tax Consultant', 'Assist with tax documentation and compliance.', 'fa-file-invoice'],
                ['Financial Executive', 'Support financial operations and reporting.', 'fa-coins'],
                ['Banking Associate', 'Support banking operations and customer services.', 'fa-building-columns'],
                ['Audit Assistant', 'Assist with financial audits and verification processes.', 'fa-clipboard-check'],
                ['Accounts Executive', 'Handle invoices, bookkeeping and account reconciliation.', 'fa-file-invoice-dollar'],
            ],

            'M.Com' => [
                ['Financial Analyst', 'Evaluate financial information and business performance.', 'fa-chart-line'],
                ['Accountant', 'Manage financial records and accounting activities.', 'fa-calculator'],
                ['Finance Manager', 'Coordinate financial planning and reporting.', 'fa-coins'],
                ['Tax Consultant', 'Provide taxation and compliance support.', 'fa-file-invoice'],
                ['Audit Manager', 'Manage audit activities and financial compliance.', 'fa-clipboard-check'],
                ['Investment Analyst', 'Evaluate investment opportunities and financial markets.', 'fa-chart-pie'],
            ],

            'B.Tech' => [
                ['Engineer', 'Apply engineering knowledge to technical projects.', 'fa-gears'],
                ['Software Developer', 'Develop software and technology solutions.', 'fa-code'],
                ['Technical Analyst', 'Analyse technical systems and requirements.', 'fa-computer'],
                ['Design Engineer', 'Support engineering design and development.', 'fa-pen-ruler'],
                ['Quality Engineer', 'Monitor product quality and engineering standards.', 'fa-award'],
                ['Project Engineer', 'Assist with planning and execution of engineering projects.', 'fa-diagram-project'],
            ],

            'M.Tech' => [
                ['Research Engineer', 'Conduct technical research and engineering analysis.', 'fa-flask'],
                ['Project Engineer', 'Plan and coordinate engineering projects.', 'fa-diagram-project'],
                ['Technical Specialist', 'Provide advanced technical knowledge and support.', 'fa-microchip'],
                ['Design Engineer', 'Develop and evaluate advanced engineering designs.', 'fa-pen-ruler'],
                ['R&D Engineer', 'Research and develop innovative engineering technologies.', 'fa-lightbulb'],
                ['Engineering Consultant', 'Provide specialised engineering advice and solutions.', 'fa-user-tie'],
            ],
        ];

        foreach ($careers[$shortName] ?? [] as $index => $item) {
            [$title, $description, $icon] = $item;

            $course->contents()->updateOrCreate(
                [
                    'content_type' => 'career',
                    'title' => $title,
                ],
                [
                    'description' => $description,
                    'icon' => $icon,
                    'content_data' => [],
                    'sort_order' => $index + 1,
                    'status' => true,
                ]
            );
        }

        /*
    |--------------------------------------------------------------------------
    | ADMISSION STEPS
    |--------------------------------------------------------------------------
    */

        $admissionSteps = [
            [
                'University Selection',
                'Research and Select the Right University',
                'Shortlist universities offering the programme and compare their recognition, curriculum and study modes.',
                ['Identify universities offering the course.', 'Verify applicable recognition and approvals.', 'Compare curriculum and available study modes.', 'Review admission deadlines.'],
                'A shortlist of suitable universities.',
            ],
            [
                'Eligibility Check',
                'Check Your Academic Eligibility',
                'Review the admission requirements of your selected universities.',
                ['Check the qualifying examination.', 'Verify minimum marks or CGPA.', 'Confirm accepted qualifications.', 'Check entrance examination requirements.'],
                'Confirmation of your eligibility.',
            ],
            [
                'Registration',
                'Register on the Official Admission Portal',
                'Create an applicant account on the university admission portal.',
                ['Visit the official admission portal.', 'Select the programme and academic session.', 'Enter personal and contact details.', 'Complete verification if required.'],
                'A successfully created applicant account.',
            ],
            [
                'Application Form',
                'Complete the Application Form',
                'Provide accurate personal, academic and programme-related information.',
                ['Enter personal details.', 'Provide academic qualifications.', 'Select the preferred programme.', 'Review the information before submission.'],
                'A completed admission application.',
            ],
            [
                'Document Upload',
                'Upload Required Documents',
                'Submit the documents requested by the university.',
                ['Upload academic certificates and mark sheets.', 'Provide identity proof.', 'Upload photograph and signature.', 'Check document formats and readability.'],
                'Successful submission of mandatory documents.',
            ],
            [
                'Application Payment',
                'Complete the Application Payment',
                'Review the applicable application fee and complete payment through the authorised gateway.',
                ['Check the application fee.', 'Review payment conditions.', 'Complete authorised payment.', 'Save the transaction receipt.'],
                'Payment acknowledgement, where applicable.',
            ],
            [
                'Selection Process',
                'Complete the Selection Process',
                'Some universities may require an entrance examination, interview or other assessment.',
                ['Confirm the selection method.', 'Review examination requirements.', 'Attend the required assessment.', 'Check selection updates.'],
                'Completion of the applicable selection process.',
            ],
            [
                'Application Verification',
                'Complete Document Verification',
                'The university reviews your application and supporting documents.',
                ['Track application status.', 'Check email and mobile notifications.', 'Respond to university queries.', 'Submit corrected documents if required.'],
                'Completion of application verification.',
            ],
            [
                'Admission Confirmation',
                'Receive Your Admission Offer',
                'Review the admission offer and its conditions.',
                ['Check admission status.', 'Verify programme details.', 'Review admission conditions.', 'Check the offer acceptance deadline.'],
                'An official admission offer.',
            ],
            [
                'Final Enrolment',
                'Complete Final Enrolment',
                'Complete the remaining admission formalities and activate your student account.',
                ['Accept the admission offer.', 'Complete applicable fee formalities.', 'Submit pending documents.', 'Obtain your enrolment number.', 'Attend orientation.'],
                'Successful completion of enrolment.',
            ],
        ];

        foreach ($admissionSteps as $index => $step) {
            [$label, $title, $description, $tasks, $outcome] = $step;

            $course->contents()->updateOrCreate(
                [
                    'content_type' => 'admission_step',
                    'title' => $title,
                ],
                [
                    'subtitle' => $label,
                    'description' => $description,
                    'content_data' => [
                        'label' => $label,
                        'tasks' => $tasks,
                        'outcome' => $outcome,
                    ],
                    'sort_order' => $index + 1,
                    'status' => true,
                ]
            );
        }

        /*
    |--------------------------------------------------------------------------
    | SYLLABUS
    |--------------------------------------------------------------------------
    */

        $syllabusSubjects = [
            'MBA' => [
                ['Principles of Management', 'Business Communication', 'Financial Accounting', 'Managerial Economics'],
                ['Marketing Management', 'Human Resource Management', 'Business Statistics', 'Financial Management'],
                ['Strategic Management', 'Operations Management', 'Business Research Methods', 'Specialization Subjects'],
                ['Business Ethics', 'Project Work', 'Elective Subjects', 'Advanced Specialization Subjects'],
            ],
            'BBA' => [
                ['Principles of Management', 'Business Communication', 'Business Economics', 'Financial Accounting'],
                ['Marketing Management', 'Business Mathematics', 'Organisational Behaviour', 'Business Statistics'],
                ['Human Resource Management', 'Financial Management', 'Business Law', 'Entrepreneurship'],
                ['Operations Management', 'Business Research', 'Project Work', 'Elective Subjects'],
            ],
            'BCA' => [
                ['Computer Fundamentals', 'Programming in C', 'Mathematics', 'Digital Electronics'],
                ['Data Structures', 'Object Oriented Programming', 'Database Management', 'Computer Networks'],
                ['Operating Systems', 'Web Development', 'Software Engineering', 'Java Programming'],
                ['Cloud Computing', 'Python Programming', 'Project Work', 'Elective Subjects'],
            ],
            'MCA' => [
                ['Advanced Programming', 'Database Systems', 'Computer Networks', 'Mathematical Foundations'],
                ['Software Engineering', 'Advanced Data Structures', 'Operating Systems', 'Web Technologies'],
                ['Cloud Computing', 'Artificial Intelligence', 'Data Analytics', 'Elective Subjects'],
                ['Advanced Computing', 'Project Work', 'Research Methods', 'Specialization Subjects'],
            ],
            'B.Com' => [
                ['Financial Accounting', 'Business Economics', 'Business Law', 'Business Communication'],
                ['Corporate Accounting', 'Business Statistics', 'Cost Accounting', 'Banking'],
                ['Income Tax', 'Auditing', 'Financial Management', 'Marketing Management'],
                ['Management Accounting', 'Business Research', 'Project Work', 'Elective Subjects'],
            ],
            'M.Com' => [
                ['Advanced Accounting', 'Business Economics', 'Financial Management', 'Research Methods'],
                ['Corporate Finance', 'Taxation', 'Auditing', 'Business Statistics'],
                ['Investment Management', 'International Business', 'Banking', 'Elective Subjects'],
                ['Strategic Management', 'Project Work', 'Advanced Accounting', 'Specialization Subjects'],
            ],
            'B.Tech' => [
                ['Engineering Mathematics', 'Engineering Physics', 'Engineering Chemistry', 'Programming Fundamentals'],
                ['Engineering Mechanics', 'Electrical Fundamentals', 'Engineering Drawing', 'Basic Electronics'],
                ['Core Engineering Subjects', 'Applied Mathematics', 'Laboratory Practice', 'Technical Communication'],
                ['Engineering Design', 'Specialization Subjects', 'Practical Training', 'Project Work'],
            ],
            'M.Tech' => [
                ['Advanced Engineering Mathematics', 'Research Methodology', 'Core Technical Subject', 'Computational Methods'],
                ['Advanced Specialization', 'Engineering Analysis', 'Technical Elective', 'Laboratory Work'],
                ['Advanced Research', 'Specialization Elective', 'Seminar', 'Project Work'],
                ['Dissertation', 'Research Analysis', 'Project Evaluation', 'Viva Voce'],
            ],
        ];

        $subjects = $syllabusSubjects[$shortName] ?? [];

        foreach ($subjects as $index => $semesterSubjects) {
            $semester = 'Semester ' . ($index + 1);

            $subjectData = [];

            foreach ($semesterSubjects as $subject) {
                $subjectData[] = [
                    'name' => $subject,
                    'description' => 'Study ' . $subject . ' and understand its concepts, applications and relevance to ' . $courseName . '.',
                ];
            }

            $course->contents()->updateOrCreate(
                [
                    'content_type' => 'syllabus',
                    'title' => $semester,
                ],
                [
                    'subtitle' => $semester,
                    'description' => 'Subjects covered during ' . strtolower($semester) . ' of ' . $courseName . '.',
                    'content_data' => [
                        'semester' => $semester,
                        'subjects' => $subjectData,
                    ],
                    'sort_order' => $index + 1,
                    'status' => true,
                ]
            );
        }

        /*
    |--------------------------------------------------------------------------
    | FAQs
    |--------------------------------------------------------------------------
    */

        $faqs = [
            [
                'What is the duration of ' . $shortName . '?',
                'The typical duration is ' . $course->duration . '. The exact duration and permitted completion period depend on the university and programme format.',
            ],
            [
                'Who is eligible to apply for ' . $shortName . '?',
                'Eligibility depends on the course level and university. Applicants should check the required qualifying examination and minimum marks.',
            ],
            [
                'Can I pursue ' . $shortName . ' online?',
                'Some universities may offer online or distance learning options. Verify the programme mode and applicable approvals before applying.',
            ],
            [
                'What specializations are available in ' . $shortName . '?',
                'Specializations vary by university. Explore the specialization section on this page for the available study areas.',
            ],
            [
                'How can I compare universities offering ' . $shortName . '?',
                'Use the university finder to search, apply filters and compare available university information.',
            ],
            [
                'Do all universities follow the same ' . $shortName . ' syllabus?',
                'No. The syllabus, semester structure and elective subjects can differ between universities.',
            ],
        ];

        foreach ($faqs as $index => $faq) {
            [$question, $answer] = $faq;

            $course->contents()->updateOrCreate(
                [
                    'content_type' => 'faq',
                    'title' => $question,
                ],
                [
                    'description' => $answer,
                    'content_data' => [
                        'question' => $question,
                        'answer' => $answer,
                    ],
                    'sort_order' => $index + 1,
                    'status' => true,
                ]
            );
        }
    }



    // for Existing  universities 

    private function seedCourseUniversities(): void
    {
        $courseMappings = [
            'mba' => ['mba', 'master of business administration'],
            'bba' => ['bba', 'bachelor of business administration'],
            'bca' => ['bca', 'bachelor of computer applications'],
            'mca' => ['mca', 'master of computer applications'],
            'bcom' => ['bcom', 'b.com', 'bachelor of commerce'],
            'mcom' => ['mcom', 'm.com', 'master of commerce'],
            'btech' => ['btech', 'b.tech', 'bachelor of technology'],
            'mtech' => ['mtech', 'm.tech', 'master of technology'],
        ];

        foreach ($courseMappings as $courseSlug => $programNames) {

            $course = CommonCourse::where('slug', $courseSlug)->first();

            if (!$course) {
                continue;
            }

            foreach ($programNames as $programName) {

                $programs = CommonUniversityProgram::with('university')
                    ->where('status', true)
                    ->where(function ($query) use ($programName) {
                        $query->whereRaw('LOWER(name) = ?', [$programName])
                            ->orWhereRaw('LOWER(slug) = ?', [$programName]);
                    })
                    ->get();

                foreach ($programs as $program) {

                    $university = $program->university;

                    if (!$university) {
                        continue;
                    }

                    CommonCourseUniversity::updateOrCreate(
                        [
                            'common_course_id' => $course->id,
                            'university_name' => $university->name,
                        ],
                        [
                            'slug' => $university->slug,
                            // 'location' => $university->location,
                            // 'state' => $university->state,
                            'location' => $university->location ?: match (trim($university->name)) {
                                'Manipal Online' => 'Manipal, Karnataka',
                                'Sikkim Manipal University' => 'Gangtok, Sikkim',
                                default => null,
                            },

                            'state' => $university->state ?: match (trim($university->name)) {
                                'Dr. D.Y. Patil Vidyapeeth' => 'Maharashtra',
                                'Jain Online' => 'Karnataka',
                                'Vellore Institute Of Technology' => 'Tamil Nadu',
                                'Manipal Online' => 'Karnataka',
                                'Sikkim Manipal University' => 'Sikkim',
                                default => null,
                            },
                            'university_type' => $university->university_type
                                ?: 'Private University',
                            'recognition' => DB::table('common_university_recognitions')
                                ->where('common_university_id', $university->id)
                                ->where('status', true)
                                ->pluck('title')
                                ->implode(', '),
                            'study_mode' => $program->mode,
                            'duration' => $program->duration
                                ?: $course->duration,
                            'eligibility' => $program->eligibility,
                            'description' => $program->description,
                            'logo' => $university->logo,
                            'website_url' => $program->url,
                            'status' => $program->status,
                            'sort_order' => $program->sort_order,
                        ]
                    );
                }
            }
        }
    }
}
