<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\CommonUniversity;
use App\Models\CommonUniversityProgram;
use App\Models\CommonUniversityRecognition;
use App\Models\CommonUniversitySpecialization;
use App\Models\CommonUniversityAdmissionStep;
use App\Models\CommonUniversityDocument;
use App\Models\CommonUniversityLearningFeature;
use App\Models\CommonUniversityCareerRole;
use App\Models\CommonUniversityStatistic;
use App\Models\CommonUniversityReview;
use App\Models\CommonUniversityFaq;
use App\Models\CommonUniversityBenefit;

class CommonUniversitySeeder extends Seeder
{
    public function run(): void
    {


        // NMIMS section start here
        DB::transaction(function () {
            /* START: CLEAR OLD NMIMS DATA */
            $oldUniversity = CommonUniversity::whereIn('slug', ['nmims'])->first();
            if ($oldUniversity) {
                $universityId = $oldUniversity->id;
                CommonUniversityProgram::where('common_university_id', $universityId)->delete();
                CommonUniversityRecognition::where('common_university_id', $universityId)->delete();
                CommonUniversitySpecialization::where('common_university_id', $universityId)->delete();
                CommonUniversityAdmissionStep::where('common_university_id', $universityId)->delete();
                CommonUniversityDocument::where('common_university_id', $universityId)->delete();
                CommonUniversityLearningFeature::where('common_university_id', $universityId)->delete();
                CommonUniversityCareerRole::where('common_university_id', $universityId)->delete();
                CommonUniversityStatistic::where('common_university_id', $universityId)->delete();
                CommonUniversityReview::where('common_university_id', $universityId)->delete();
                CommonUniversityFaq::where('common_university_id', $universityId)->delete();
                CommonUniversityBenefit::where('common_university_id', $universityId)->delete();
                $oldUniversity->delete();
            }
            /* END: CLEAR OLD NMIMS DATA */

            $university = CommonUniversity::updateOrCreate(
                ['slug' => 'nmims'],
                [
                    'name' => 'NMIMS CDOE',

                    'logo' => 'img/brand/brand-logos/nmims-logo.png',

                    'hero_image' => 'img/campus/new-hd-images/nmims_hd.png',

                    'about_image' => 'img/campus/new-hd-images/nmims_hd.png',

                    'education_type' => 'Distance and Online Education',

                    'short_description' => 'Explore academic opportunities at NMIMS CDOE. Discover online degree programs designed for students and working professionals who want to advance their education while balancing personal and professional lives.',

                    'established_year' => null,

                    'location' => 'Mumbai, Maharashtra',

                    'mode' => 'Online and Distance Learning',

                    'program_count' => '100+',

                    'about_title' => 'About NMIMS CDOE',

                    'about_intro' => 'NMIMS CDOE offers distance and online education opportunities for students and working professionals.',

                    'about_content' => <<<'TEXT'
                    NMIMS CDOE, the Centre for Distance and Online Education under SVKM’s Narsee Monjee Institute of Management Studies, offers academic programs to students and working professionals. Its online learning approach enables learners to access study materials, attend classes and pursue their education while balancing personal and professional commitments.
                TEXT,

                    'why_title' => 'Why Choose NMIMS CDOE for Distance Education?',

                    'why_intro' => 'Explore flexible learning, industry-oriented curriculum, experienced faculty, academic support and career development opportunities.',

                    'guide_content' => <<<'TEXT'
                    NMIMS CDOE provides flexible online learning with digital study resources, academic guidance, program options and admission assistance. Program eligibility, fees, duration and recognition should be confirmed against the current official university information.
                TEXT,

                    'seo_title' => 'NMIMS Distance Education and Online Degree Programs',

                    'seo_description' => 'Explore NMIMS CDOE online and distance education programs, eligibility, admission process, learning experience and student support.',

                    'status' => true,

                    'sort_order' => 1,
                ]
            );


            // Programs
            $recognitions = [

                [
                    'title' => 'UGC Entitled',
                    'description' => 'NMIMS Online Learning offers UGC entitled online degree programs.',
                    'logo' => 'img/icon/UGC-approved.png',
                    'status' => true,
                    'sort_order' => 1,
                ],

                [
                    'title' => 'NAAC A++ Grade',
                    'description' => 'NMIMS is accredited with the prestigious NAAC A++ grade.',
                    'logo' => 'img/icon/NAAC-A-grade.png',
                    'status' => true,
                    'sort_order' => 2,
                ],

                [
                    'title' => 'AICTE Approved',
                    'description' => 'NMIMS online programs follow the applicable AICTE approval.',
                    'logo' => 'img/icon/AICTE-approved.png',
                    'status' => true,
                    'sort_order' => 3,
                ],

                [
                    'title' => 'Member of AIU',
                    'description' => 'NMIMS is a member of the Association of Indian Universities.',
                    'logo' => 'img/icon/AIU-member.png',
                    'status' => true,
                    'sort_order' => 4,
                ],

            ];

            foreach ($recognitions as $recognition) {
                CommonUniversityRecognition::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $recognition['title'],
                    ],
                    $recognition
                );
            }
            $benefits = [
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/ugc_entitled_online_degree_programs.png',
                    'title' => 'UGC Entitled Online Degree Programs',
                    'description' => 'Access eligible online degree programs offered under the applicable UGC recognition framework.',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/NAAC-A-grade.png',
                    'title' => 'NAAC A+ Accredited University',
                    'description' => 'Study through an institution with an established academic reputation and NAAC A+ accreditation.',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/industry_relevant_curriculum.png',
                    'title' => 'Industry Relevant Curriculum',
                    'description' => 'Programs are designed around practical knowledge and skills relevant to modern professional environments.',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/experienced_faculty_from_top_institutes.png',
                    'title' => 'Experienced Faculty From Top Institutes',
                    'description' => 'Learn through structured academic content and guidance from experienced faculty and subject experts.',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/placement_and_career_support.png',
                    'title' => 'Placement and Career Support',
                    'description' => 'Access career-oriented guidance and support designed to help learners plan their professional growth.',
                    'status' => true,
                    'sort_order' => 5,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/flexible_learning_options.png',
                    'title' => 'Flexible Learning Options',
                    'description' => 'Pursue your education through flexible online and distance learning options suitable for different learner needs.',
                    'status' => true,
                    'sort_order' => 6,
                ],
            ];

            foreach ($benefits as $benefit) {
                CommonUniversityBenefit::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $benefit['title'],
                    ],
                    $benefit
                );
            }

            $programs = [

                [
                    'name' => 'BBA',
                    'slug' => 'bba',
                    'image' => 'img/programs-universities/nmims/business_administration.png',
                    'category' => 'Undergraduate',
                    'level' => 'Undergraduate',
                    'mode' => 'Online',
                    'duration' => '3 Years',
                    'eligibility' => '10+2 or equivalent qualification from a recognized board.',
                    'fee' => null,
                    'description' => 'A comprehensive undergraduate business program designed to build strong foundations in management, business and professional skills.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 1,
                ],

                [
                    'name' => 'B.Com',
                    'slug' => 'bcom',
                    'image' => 'img/programs-universities/nmims/bcom.png',
                    'category' => 'Undergraduate',
                    'level' => 'Undergraduate',
                    'mode' => 'Online',
                    'duration' => '3 Years',
                    'eligibility' => '10+2 or equivalent qualification from a recognized board.',
                    'fee' => null,
                    'description' => 'An undergraduate commerce program covering accounting, finance, business and related commercial disciplines.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 2,
                ],

                [
                    'name' => 'MBA (Finance, Marketing, HR, Operations, Business Analytics)',
                    'slug' => 'mba-finance-marketing-hr-operations-business-analytics',
                    'image' => 'img/programs-universities/nmims/mba.png',
                    'category' => 'Postgraduate',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Bachelor’s degree or equivalent qualification from a recognized university.',
                    'fee' => null,
                    'description' => 'A flexible postgraduate management program with specialization options across finance, marketing, human resources, operations and business analytics.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 3,
                ],

                [
                    'name' => 'MBA WX',
                    'slug' => 'mba-wx',
                    'image' => 'img/programs-universities/nmims/mba_wx.png',
                    'category' => 'Postgraduate',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Bachelor’s degree or equivalent qualification as per program requirements.',
                    'fee' => null,
                    'description' => 'An advanced management program designed for working professionals seeking flexible learning and career advancement.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 4,
                ],

                [
                    'name' => 'MBA Executive in Business Analytics',
                    'slug' => 'mba-executive-business-analytics',
                    'image' => 'img/programs-universities/nmims/mba_executive_in_business_analytics.png',
                    'category' => 'Postgraduate',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Bachelor’s degree with eligibility requirements applicable to the program.',
                    'fee' => null,
                    'description' => 'An executive management program focused on business analytics, strategic decision-making and leadership skills.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 5,
                ],

                [
                    'name' => 'M.Sc Applied Finance',
                    'slug' => 'msc-applied-finance',
                    'image' => 'img/programs-universities/nmims/m_sc_applied_finance.png',
                    'category' => 'Postgraduate',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Bachelor’s degree or equivalent qualification as specified for the program.',
                    'fee' => null,
                    'description' => 'A postgraduate finance program focused on applied financial concepts, analytical skills and practical business applications.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 6,
                ],

                [
                    'name' => 'M.Sc Artificial Intelligence',
                    'slug' => 'msc-artificial-intelligence',
                    'image' => 'img/programs-universities/nmims/m_sc_artificial_intelligence.png',
                    'category' => 'Postgraduate',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Bachelor’s degree or equivalent qualification as specified for the program.',
                    'fee' => null,
                    'description' => 'A postgraduate program focused on artificial intelligence concepts, technologies, analytical capabilities and practical applications.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 7,
                ],

                [
                    'name' => 'Digital Marketing Certificate',
                    'slug' => 'digital-marketing-certificate',
                    'image' => 'img/programs-universities/nmims/digital_marketing_certificate.png',
                    'category' => 'Certificate',
                    'level' => 'Certificate',
                    'mode' => 'Online',
                    'duration' => '3 Months - 1 Year',
                    'eligibility' => 'Eligibility varies according to the applicable certificate program.',
                    'fee' => null,
                    'description' => 'A short-term learning option focused on practical digital marketing concepts and career-oriented skills.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 8,
                ],

                [
                    'name' => 'Project Management / Business Analytics',
                    'slug' => 'project-management-business-analytics',
                    'image' => 'img/programs-universities/nmims/project_management.png',
                    'category' => 'Certificate',
                    'level' => 'Certificate',
                    'mode' => 'Online',
                    'duration' => '3-6 Months',
                    'eligibility' => 'Eligibility varies according to the selected certificate program.',
                    'fee' => null,
                    'description' => 'Short-term professional learning options focused on project management and business analytics skills.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 9,
                ],

                [
                    'name' => 'Diploma in Management / Data Science',
                    'slug' => 'diploma-management-data-science',
                    'image' => 'img/programs-universities/nmims/data_science.png',
                    'category' => 'Diploma',
                    'level' => 'Diploma',
                    'mode' => 'Online',
                    'duration' => '1 Year',
                    'eligibility' => 'Eligibility varies according to the selected diploma program.',
                    'fee' => null,
                    'description' => 'A career-focused diploma option covering management or data science-oriented learning depending on the selected program.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 10,
                ],

            ];


            foreach ($programs as $program) {

                CommonUniversityProgram::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'slug' => $program['slug'],
                    ],
                    $program
                );
            }

            $specializations = [
                [
                    'name' => 'Finance',
                    'description' => 'Develop financial management, analytical and decision-making skills for careers across finance and business.',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Marketing',
                    'description' => 'Build expertise in marketing strategy, customer engagement, branding, digital marketing and business growth.',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Human Resources',
                    'description' => 'Develop skills in people management, organizational behaviour, talent management and human resource practices.',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'name' => 'Operations',
                    'description' => 'Learn business operations, process management, planning and efficiency improvement across organizations.',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'name' => 'Business Analytics',
                    'description' => 'Develop analytical and data-driven decision-making skills for modern business and management environments.',
                    'status' => true,
                    'sort_order' => 5,
                ],
                [
                    'name' => 'Artificial Intelligence',
                    'description' => 'Explore artificial intelligence concepts, technologies, analytical methods and practical business applications.',
                    'status' => true,
                    'sort_order' => 6,
                ],
                [
                    'name' => 'Applied Finance',
                    'description' => 'Focus on practical financial concepts, analysis and applications relevant to modern business environments.',
                    'status' => true,
                    'sort_order' => 7,
                ],
                [
                    'name' => 'Digital Marketing',
                    'description' => 'Build practical knowledge of digital marketing channels, strategies, customer engagement and online business growth.',
                    'status' => true,
                    'sort_order' => 8,
                ],
            ];

            foreach ($specializations as $specialization) {
                CommonUniversitySpecialization::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'name' => $specialization['name'],
                    ],
                    $specialization
                );
            }

            // Learning Features
            $learningFeatures = [
                ['number' => '01', 'title' => 'Flexible Learning', 'description' => 'Learn at your own pace with flexible online and distance learning options designed for students and working professionals.', 'icon' => 'img/icon/book.png', 'status' => true, 'sort_order' => 1],
                ['number' => '02', 'title' => 'Interactive Sessions', 'description' => 'Engage with interactive academic sessions and learning activities designed to make online education more effective.', 'icon' => 'img/icon/interactive-session.png', 'status' => true, 'sort_order' => 2],
                ['number' => '03', 'title' => 'Comprehensive Resources', 'description' => 'Access comprehensive digital study resources and academic materials to support your learning journey.', 'icon' => 'img/icon/resources.png', 'status' => true, 'sort_order' => 3],
                ['number' => '04', 'title' => 'Dedicated Support', 'description' => 'Get access to academic and learner support throughout your online education journey.', 'icon' => 'img/icon/online-support.png', 'status' => true, 'sort_order' => 4],
            ];

            foreach ($learningFeatures as $feature) {
                CommonUniversityLearningFeature::updateOrCreate(
                    ['common_university_id' => $university->id, 'title' => $feature['title']],
                    array_merge($feature, ['common_university_id' => $university->id])
                );
            }

            // Admission Steps
            $admissionSteps = [
                ['title' => 'Register on Admission Portal', 'description' => 'Register on the NMIMS CDOE admission portal using your basic personal and contact details.', 'sort_order' => 1, 'status' => true],
                ['title' => 'Select Desired Course', 'description' => 'Choose the online or distance learning program that best matches your academic background and career goals.', 'sort_order' => 2, 'status' => true],
                ['title' => 'Fill Personal & Academic Details', 'description' => 'Complete the application form with your personal, academic and other required information.', 'sort_order' => 3, 'status' => true],
                ['title' => 'Upload Required Documents', 'description' => 'Upload the required identity, academic and supporting documents in the prescribed format.', 'sort_order' => 4, 'status' => true],
                ['title' => 'Pay Application Fee', 'description' => 'Pay the applicable application or program-related fee through the available payment options.', 'sort_order' => 5, 'status' => true],
                ['title' => 'Submit Application', 'description' => 'Review the information provided and submit the completed application for processing.', 'sort_order' => 6, 'status' => true],
                ['title' => 'Confirm Admission', 'description' => 'Complete the required admission formalities and confirm enrollment after verification.', 'sort_order' => 7, 'status' => true],
            ];

            foreach ($admissionSteps as $step) {
                CommonUniversityAdmissionStep::updateOrCreate(
                    ['common_university_id' => $university->id, 'title' => $step['title']],
                    array_merge($step, ['common_university_id' => $university->id])
                );
            }

            // Documents
            $documents = [
                ['title' => 'Academic Qualification Documents', 'description' => 'Previous qualification certificates, marksheets and academic records required for the selected program.', 'status' => true, 'sort_order' => 1],
                ['title' => 'Identity Proof', 'description' => 'A valid government-issued identity document for applicant verification.', 'status' => true, 'sort_order' => 2],
                ['title' => 'Admission Application Details', 'description' => 'Completed application information and any supporting details requested during admission.', 'status' => true, 'sort_order' => 3],
                ['title' => 'Recent Photograph', 'description' => 'A recent passport-size photograph for the admission application and student records.', 'status' => true, 'sort_order' => 4],
            ];

            foreach ($documents as $document) {
                CommonUniversityDocument::updateOrCreate(
                    ['common_university_id' => $university->id, 'title' => $document['title']],
                    array_merge($document, ['common_university_id' => $university->id])
                );
            }

            $careerRoles = [
                [
                    'role' => 'Hiring Partners',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'role' => 'Alumni Success',
                    'status' => true,
                    'sort_order' => 2,
                ],
            ];

            foreach ($careerRoles as $careerRole) {
                CommonUniversityCareerRole::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'role' => $careerRole['role'],
                    ],
                    $careerRole
                );
            }

            $statistics = [
                [
                    'value' => '10,000+',
                    'label' => 'Happy Learners',
                    'icon' => 'img/icon/student.png',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'value' => '500+',
                    'label' => 'Hiring Partners',
                    'icon' => 'img/icon/onboarding.png',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'value' => '100+',
                    'label' => 'Programs Offered',
                    'icon' => 'img/icon/educational-programs.png',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'value' => '95%',
                    'label' => 'Learner Satisfaction',
                    'icon' => 'img/icon/customer-satisfaction.png',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'value' => '2+',
                    'label' => 'Decades Legacy of Excellence',
                    'icon' => 'img/icon/grade.png',
                    'status' => true,
                    'sort_order' => 5,
                ],
            ];

            foreach ($statistics as $statistic) {
                CommonUniversityStatistic::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'label' => $statistic['label'],
                    ],
                    $statistic
                );
            }

            $reviews = [
                [
                    'student_name' => 'Rohan Mehta',
                    'program' => 'MBA (Marketing)',
                    'review' => 'The flexible learning format helped me continue my professional career while pursuing my MBA. The learning resources and academic support made the overall experience convenient and structured.',
                    'rating' => 5.0,
                    'student_image' => 'img/live/review-01.jpg',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'student_name' => 'Priya Deshmukh',
                    'program' => 'Executive MBA (WX)',
                    'review' => 'The program offered the flexibility I needed as a working professional. The course structure and learning experience helped me manage my studies alongside my professional responsibilities.',
                    'rating' => 5.0,
                    'student_image' => 'img/live/review-03.jpg',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'student_name' => 'Ankit Verma',
                    'program' => 'BBA Graduate',
                    'review' => 'The online learning experience gave me the flexibility to continue my education while building my professional skills. The program structure was convenient and easy to follow.',
                    'rating' => 5.0,
                    'student_image' => 'img/live/review-02.jpg',
                    'status' => true,
                    'sort_order' => 3,
                ],
            ];

            foreach ($reviews as $review) {
                CommonUniversityReview::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'student_name' => $review['student_name'],
                    ],
                    $review
                );
            }

            $faqs = [
                [
                    'question' => 'What are NMIMS distance education programs?',
                    'answer' => 'NMIMS CDOE offers online and distance learning programs across undergraduate, postgraduate and professional learning categories. Available programs can include management, commerce, finance, business analytics and other career-oriented areas.',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'question' => 'Is NMIMS good for online degree courses?',
                    'answer' => 'NMIMS CDOE provides flexible online learning options supported by digital learning resources, academic guidance and structured programs. Students should select a program according to their academic background and career goals.',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'question' => 'Are NMIMS online degree courses UGC approved?',
                    'answer' => 'Eligible NMIMS CDOE online and distance learning programs are offered under the applicable UGC and UGC-DEB framework. Recognition and approval can vary by program, so students should verify the current status of their selected program before admission.',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'question' => 'What is the difference between NMIMS distance learning and NMIMS online learning?',
                    'answer' => 'Both modes provide flexible higher education, but the learning delivery format can differ. Online learning generally uses digital platforms for classes, resources and interaction, while distance learning may use a broader combination of self-learning materials and supported learning methods.',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'question' => 'Which NMIMS online courses are best for working professionals?',
                    'answer' => 'Management and career-oriented programs such as MBA, Executive MBA and business-focused programs can be suitable for working professionals. The best option depends on your experience, educational background and career objectives.',
                    'status' => true,
                    'sort_order' => 5,
                ],
                [
                    'question' => 'What is the eligibility for NMIMS distance learning courses in India?',
                    'answer' => 'Eligibility depends on the selected program. Undergraduate programs generally require completion of 10+2 or an equivalent qualification, while postgraduate programs generally require a bachelor’s degree or equivalent qualification.',
                    'status' => true,
                    'sort_order' => 6,
                ],

            ];

            foreach ($faqs as $faq) {
                CommonUniversityFaq::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'question' => $faq['question'],
                    ],
                    $faq
                );
            }
        });
        // NMIMS section End here


        // VIT UNIVERSITIES START FROM HERE


        DB::transaction(function () {
            /* START: CLEAR OLD VIT ONLINE DATA */
            $oldUniversity = CommonUniversity::whereIn('slug', ['vit-online'])->first();
            if ($oldUniversity) {
                $universityId = $oldUniversity->id;
                CommonUniversityProgram::where('common_university_id', $universityId)->delete();
                CommonUniversityRecognition::where('common_university_id', $universityId)->delete();
                CommonUniversitySpecialization::where('common_university_id', $universityId)->delete();
                CommonUniversityAdmissionStep::where('common_university_id', $universityId)->delete();
                CommonUniversityDocument::where('common_university_id', $universityId)->delete();
                CommonUniversityLearningFeature::where('common_university_id', $universityId)->delete();
                CommonUniversityCareerRole::where('common_university_id', $universityId)->delete();
                CommonUniversityStatistic::where('common_university_id', $universityId)->delete();
                CommonUniversityReview::where('common_university_id', $universityId)->delete();
                CommonUniversityFaq::where('common_university_id', $universityId)->delete();
                CommonUniversityBenefit::where('common_university_id', $universityId)->delete();
                $oldUniversity->delete();
            }
            /* END: CLEAR OLD VIT ONLINE DATA */

            $university = CommonUniversity::updateOrCreate(
                ['slug' => 'vit-online'],
                [
                    'name' => 'Vellore Institute Of Technology',

                    'logo' => 'img/brand/university-07.png',

                    'hero_image' => 'img/campus/new-hd-images/vit_hd.png',

                    'about_image' => 'img/campus/new-hd-images/vit_hd.png',

                    'education_type' => 'Online Education',

                    'short_description' => 'Established in 2019, VIT Online Learning (VITOL) is the digital education initiative of Vellore Institute of Technology, delivering UGC approved online degree courses and certificate programs with flexibility, accessibility and academic excellence.',

                    'established_year' => 2019,

                    'location' => 'Vellore, Tamil Nadu',

                    'mode' => 'Online Learning',

                    'program_count' => '5',

                    'about_title' => 'About VIT Online Learning',

                    'about_intro' => 'VIT Online Learning (VITOL) is the digital education initiative of Vellore Institute of Technology, extending VIT’s academic excellence through fully online degree programs.',

                    'about_content' => <<<'TEXT'
    VIT Online Learning (VITOL) is the digital education initiative of Vellore Institute of Technology, one of India's leading private universities. Established in 2019, VITOL extends VIT's academic excellence in engineering, management, and technology through fully online degree programs that allow students and working professionals to study from anywhere in India.

    VITOL delivers UGC approved online postgraduate degrees and professional certificate programs through an advanced digital learning platform. Students benefit from experienced faculty, live online classes, recorded lectures, industry-focused curriculum and flexible learning schedules.
    TEXT,

                    'why_title' => 'Education That Empowers Your Future',

                    'why_intro' => 'VIT Online Learning combines accredited education, flexible learning, experienced faculty, structured curriculum and ongoing student support to help learners advance their careers.',

                    'guide_content' => <<<'TEXT'
    VITOL offers flexible online learning through weekend live classes, recorded lectures, online assignments and digital assessments. Students can select postgraduate degree programs or short-term certificate programs according to their academic background and career goals.
    TEXT,

                    'seo_title' => 'VIT Online Learning Programs, UGC Approved VIT Online Degree Courses',

                    'seo_description' => 'Explore VIT Online Learning programs including MBA, MCA, M.Sc Data Science and certificate courses, along with eligibility, admission process, learning features and career opportunities.',

                    'status' => true,

                    'sort_order' => 2,
                ]
            );


            // VIT Programs
            $recognitions = [

                [
                    'title' => 'UGC Entitled',
                    'description' => 'Vellore Institute of Technology (VIT) Online Learning offers UGC entitled online degree programs.',
                    'logo' => 'img/icon/UGC-approved.png',
                    'status' => true,
                    'sort_order' => 1,
                ],

                [
                    'title' => 'NAAC A++ Grade',
                    'description' => 'Vellore Institute of Technology (VIT) is accredited with the prestigious NAAC A++ grade.',
                    'logo' => 'img/icon/NAAC-A-grade.png',
                    'status' => true,
                    'sort_order' => 2,
                ],

                [
                    'title' => 'AICTE Approved',
                    'description' => 'Vellore Institute of Technology (VIT) online programs follow the applicable AICTE approval.',
                    'logo' => 'img/icon/AICTE-approved.png',
                    'status' => true,
                    'sort_order' => 3,
                ],

                [
                    'title' => 'Member of AIU',
                    'description' => 'Vellore Institute of Technology (VIT) is a member of the Association of Indian Universities.',
                    'logo' => 'img/icon/AIU-member.png',
                    'status' => true,
                    'sort_order' => 4,
                ],

            ];

            foreach ($recognitions as $recognition) {
                CommonUniversityRecognition::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $recognition['title'],
                    ],
                    $recognition
                );
            }

            $benefits = [

                [
                    'icon' => 'img/icon/ugc_entitled_online_degree_programs.png',
                    'title' => 'UGC Entitled Online Degree Programs',
                    'description' => 'Access VIT online degree programs offered under the applicable UGC framework.',
                    'status' => true,
                    'sort_order' => 1,
                ],

                [
                    'icon' => 'img/icon/NAAC-A-grade.png',
                    'title' => 'NAAC A++ Accredited University',
                    'description' => 'Study through VIT, an institution accredited with the prestigious NAAC A++ grade.',
                    'status' => true,
                    'sort_order' => 2,
                ],

                [
                    'icon' => 'img/icon/AICTE-approved.png',
                    'title' => 'AICTE Approved Curriculum',
                    'description' => 'Study through curriculum aligned with the applicable AICTE approval requirements.',
                    'status' => true,
                    'sort_order' => 3,
                ],

                [
                    'icon' => 'img/icon/industry_relevant_curriculum.png',
                    'title' => 'Industry Relevant Curriculum',
                    'description' => 'Learn through career-focused programs designed around industry-relevant skills and knowledge.',
                    'status' => true,
                    'sort_order' => 4,
                ],

                [
                    'icon' => 'img/icon/experienced_faculty_from_top_institutes.png',
                    'title' => 'Experienced Faculty',
                    'description' => 'Learn through experienced faculty and structured academic content.',
                    'status' => true,
                    'sort_order' => 5,
                ],

                [
                    'icon' => 'img/icon/flexible_learning_options.png',
                    'title' => 'Flexible Learning Options',
                    'description' => 'Study through live sessions, recorded lectures and flexible online learning schedules.',
                    'status' => true,
                    'sort_order' => 6,
                ],

                [
                    'icon' => 'img/icon/placement_and_career_support.png',
                    'title' => 'Dedicated Student Support',
                    'description' => 'Receive mentor guidance and student support throughout your learning journey.',
                    'status' => true,
                    'sort_order' => 7,
                ],

            ];

            foreach ($benefits as $benefit) {
                CommonUniversityBenefit::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $benefit['title'],
                    ],
                    $benefit
                );
            }

            $programs = [

                [
                    'name' => 'Master of Business Administration (MBA)',
                    'slug' => 'mba',
                    'image' => 'img/campus/master-business-01.jpg',
                    'category' => 'Postgraduate',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => "Bachelor's degree with at least 50% marks.",
                    'fee' => null,
                    'description' => 'Focuses on developing leadership and managerial skills for students and working professionals.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 1,
                ],

                [
                    'name' => 'Master of Computer Application (MCA)',
                    'slug' => 'mca',
                    'image' => 'img/campus/master-business-02.jpg',
                    'category' => 'Postgraduate',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => "Bachelor's degree with 50% marks and usually Mathematics at 10+2 or graduation level.",
                    'fee' => null,
                    'description' => 'Focuses on advanced computing and application development for graduates and working professionals moving into software and IT roles.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 2,
                ],

                [
                    'name' => 'Master of Science in Data Science',
                    'slug' => 'msc-data-science',
                    'image' => 'img/campus/master-business-03.jpg',
                    'category' => 'Postgraduate',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Engineering degree or a STEM-based B.Sc with 50% marks.',
                    'fee' => null,
                    'description' => 'Focuses on data analytics, machine learning and statistical modeling for data-driven careers.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 3,
                ],

                [
                    'name' => 'Certificate in Data Science and AI',
                    'slug' => 'certificate-data-science-ai',
                    'image' => 'img/campus/data-science-and-AI.jpg',
                    'category' => 'Certificate',
                    'level' => 'Certificate',
                    'mode' => 'Online',
                    'duration' => '16 Weeks',
                    'eligibility' => 'Generally open to graduates and professionals.',
                    'fee' => null,
                    'description' => 'A short-term certificate program covering foundational concepts in data science and artificial intelligence through live and recorded learning.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 4,
                ],

                [
                    'name' => 'Certificate in Artificial Intelligence and Machine Learning',
                    'slug' => 'certificate-ai-machine-learning',
                    'image' => 'img/campus/machine-learning.jpg',
                    'category' => 'Certificate',
                    'level' => 'Certificate',
                    'mode' => 'Online',
                    'duration' => '16 Weeks',
                    'eligibility' => 'Generally open to graduates and professionals.',
                    'fee' => null,
                    'description' => 'Focuses on artificial intelligence principles and machine learning techniques through live and recorded learning in collaboration with Emeritus.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 5,
                ],

            ];

            foreach ($programs as $program) {
                CommonUniversityProgram::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'slug' => $program['slug'],
                    ],
                    $program
                );
            }

            $specializations = [

                [
                    'name' => 'Management',
                    'description' => 'Develop leadership, managerial and business skills through VIT online management education.',
                    'status' => true,
                    'sort_order' => 1,
                ],

                [
                    'name' => 'Computer Applications',
                    'description' => 'Build advanced computing and application development skills through the online MCA program.',
                    'status' => true,
                    'sort_order' => 2,
                ],

                [
                    'name' => 'Data Science',
                    'description' => 'Develop skills in data analytics, machine learning and statistical modeling.',
                    'status' => true,
                    'sort_order' => 3,
                ],

                [
                    'name' => 'Artificial Intelligence',
                    'description' => 'Explore artificial intelligence concepts, technologies and practical applications.',
                    'status' => true,
                    'sort_order' => 4,
                ],

                [
                    'name' => 'Machine Learning',
                    'description' => 'Learn machine learning principles and techniques through specialized certificate learning.',
                    'status' => true,
                    'sort_order' => 5,
                ],

            ];

            foreach ($specializations as $specialization) {
                CommonUniversitySpecialization::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'name' => $specialization['name'],
                    ],
                    $specialization
                );
            }

            // Learning Features
            $learningFeatures = [
                ['number' => '01', 'title' => 'Flexible Learning', 'description' => 'Learn at your own pace with flexible online and distance learning options designed for students and working professionals.', 'icon' => 'img/icon/book.png', 'status' => true, 'sort_order' => 1],
                ['number' => '02', 'title' => 'Interactive Sessions', 'description' => 'Engage with interactive academic sessions and learning activities designed to make online education more effective.', 'icon' => 'img/icon/interactive-session.png', 'status' => true, 'sort_order' => 2],
                ['number' => '03', 'title' => 'Comprehensive Resources', 'description' => 'Access comprehensive digital study resources and academic materials to support your learning journey.', 'icon' => 'img/icon/resources.png', 'status' => true, 'sort_order' => 3],
                ['number' => '04', 'title' => 'Dedicated Support', 'description' => 'Get access to academic and learner support throughout your online education journey.', 'icon' => 'img/icon/online-support.png', 'status' => true, 'sort_order' => 4],
            ];

            foreach ($learningFeatures as $feature) {
                CommonUniversityLearningFeature::updateOrCreate(
                    ['common_university_id' => $university->id, 'title' => $feature['title']],
                    array_merge($feature, ['common_university_id' => $university->id])
                );
            }

            // Admission Steps
            $admissionSteps = [
                ['title' => 'Register on Admission Portal', 'description' => 'Register on the VIT Online Learning admission portal using your basic personal and contact details.', 'sort_order' => 1, 'status' => true],
                ['title' => 'Select Desired Course', 'description' => 'Choose the online program that best matches your academic background and career goals.', 'sort_order' => 2, 'status' => true],
                ['title' => 'Fill Personal & Academic Details', 'description' => 'Complete the application form with your personal, academic and other required information.', 'sort_order' => 3, 'status' => true],
                ['title' => 'Upload Required Documents', 'description' => 'Upload the required identity, academic and supporting documents in the prescribed format.', 'sort_order' => 4, 'status' => true],
                ['title' => 'Pay Application Fee', 'description' => 'Pay the applicable application or program-related fee through the available payment options.', 'sort_order' => 5, 'status' => true],
                ['title' => 'Submit Application', 'description' => 'Review the information provided and submit the completed application for processing.', 'sort_order' => 6, 'status' => true],
                ['title' => 'Confirm Admission', 'description' => 'Complete the required admission formalities and confirm enrollment after verification.', 'sort_order' => 7, 'status' => true],
            ];

            foreach ($admissionSteps as $step) {
                CommonUniversityAdmissionStep::updateOrCreate(
                    ['common_university_id' => $university->id, 'title' => $step['title']],
                    array_merge($step, ['common_university_id' => $university->id])
                );
            }

            // Documents
            $documents = [
                ['title' => 'Academic Qualification Documents', 'description' => 'Previous qualification certificates, marksheets and academic records required for the selected program.', 'status' => true, 'sort_order' => 1],
                ['title' => 'Identity Proof', 'description' => 'A valid government-issued identity document for applicant verification.', 'status' => true, 'sort_order' => 2],
                ['title' => 'Admission Application Details', 'description' => 'Completed application information and any supporting details requested during admission.', 'status' => true, 'sort_order' => 3],
                ['title' => 'Recent Photograph', 'description' => 'A recent passport-size photograph for the admission application and student records.', 'status' => true, 'sort_order' => 4],
            ];

            foreach ($documents as $document) {
                CommonUniversityDocument::updateOrCreate(
                    ['common_university_id' => $university->id, 'title' => $document['title']],
                    array_merge($document, ['common_university_id' => $university->id])
                );
            }

            $careerRoles = [

                [
                    'role' => 'Information Technology',
                    'status' => true,
                    'sort_order' => 1,
                ],

                [
                    'role' => 'Software Development',
                    'status' => true,
                    'sort_order' => 2,
                ],

                [
                    'role' => 'Data Science',
                    'status' => true,
                    'sort_order' => 3,
                ],

                [
                    'role' => 'Banking',
                    'status' => true,
                    'sort_order' => 4,
                ],

                [
                    'role' => 'Analytics',
                    'status' => true,
                    'sort_order' => 5,
                ],

                [
                    'role' => 'Business Management',
                    'status' => true,
                    'sort_order' => 6,
                ],

            ];

            foreach ($careerRoles as $careerRole) {
                CommonUniversityCareerRole::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'role' => $careerRole['role'],
                    ],
                    $careerRole
                );
            }

            // Statistics
            $statistics = [
                ['value' => '12,000+', 'label' => 'Happy Learners', 'icon' => 'img/icon/student.png', 'status' => true, 'sort_order' => 1],
                ['value' => '600+', 'label' => 'Hiring Partners', 'icon' => 'img/icon/onboarding.png', 'status' => true, 'sort_order' => 2],
                ['value' => '100+', 'label' => 'Programs Offered', 'icon' => 'img/icon/educational-programs.png', 'status' => true, 'sort_order' => 3],
                ['value' => '96%', 'label' => 'Learner Satisfaction', 'icon' => 'img/icon/customer-satisfaction.png', 'status' => true, 'sort_order' => 4],
                ['value' => '10', 'label' => 'Years of Excellence', 'icon' => 'img/icon/grade.png', 'status' => true, 'sort_order' => 5],
            ];

            foreach ($statistics as $statistic) {
                CommonUniversityStatistic::updateOrCreate(
                    ['common_university_id' => $university->id, 'label' => $statistic['label']],
                    array_merge($statistic, ['common_university_id' => $university->id])
                );
            }


            // Reviews
            $reviews = [
                ['student_name' => 'Rohan Mehta', 'program' => 'MBA (Marketing)', 'review' => 'The flexible learning format helped me continue my professional career while pursuing my MBA. The learning resources and academic support made the overall experience convenient and structured.', 'rating' => 5.0, 'student_image' => 'img/live/review-01.jpg', 'status' => true, 'sort_order' => 1],
                ['student_name' => 'Priya Deshmukh', 'program' => 'Executive MBA (WX)', 'review' => 'The program offered the flexibility I needed as a working professional. The course structure and learning experience helped me manage my studies alongside my professional responsibilities.', 'rating' => 5.0, 'student_image' => 'img/live/review-03.jpg', 'status' => true, 'sort_order' => 2],
                ['student_name' => 'Ankit Verma', 'program' => 'BBA Graduate', 'review' => 'The online learning experience gave me the flexibility to continue my education while building my professional skills. The program structure was convenient and easy to follow.', 'rating' => 5.0, 'student_image' => 'img/live/review-02.jpg', 'status' => true, 'sort_order' => 3],
            ];

            foreach ($reviews as $review) {
                CommonUniversityReview::updateOrCreate(
                    ['common_university_id' => $university->id, 'student_name' => $review['student_name']],
                    array_merge($review, ['common_university_id' => $university->id])
                );
            }


            $faqs = [

                [
                    'question' => 'What is VIT Online Learning (VITOL)?',
                    'answer' => 'VITOL is the digital education arm of Vellore Institute of Technology, launched in 2019 to deliver UGC approved VIT online degree courses and certificate programs to students and working professionals across India.',
                    'status' => true,
                    'sort_order' => 1,
                ],

                [
                    'question' => 'What VIT online learning programs are available?',
                    'answer' => 'VITOL currently offers three postgraduate degrees, MBA, MCA and M.Sc Data Science, along with two certificate programs, Certificate in Data Science and AI and Certificate in Artificial Intelligence and Machine Learning.',
                    'status' => true,
                    'sort_order' => 2,
                ],

                [
                    'question' => 'Are VIT online classes suitable for working professionals?',
                    'answer' => 'Yes. Live weekend sessions and recorded lectures allow working professionals to balance their studies with their professional responsibilities.',
                    'status' => true,
                    'sort_order' => 3,
                ],

                [
                    'question' => 'What is the eligibility for VIT online degree courses?',
                    'answer' => "MBA requires a bachelor's degree with at least 50% marks. MCA requires a bachelor's degree with 50% marks and usually Mathematics at 10+2 or graduation level. M.Sc Data Science requires an engineering degree or a STEM-based B.Sc with 50% marks. Certificate programs are generally open to graduates and professionals.",
                    'status' => true,
                    'sort_order' => 4,
                ],

                [
                    'question' => 'Do VIT online courses with certificate hold real value?',
                    'answer' => 'The certificate programs are delivered with VIT faculty involvement in partnership with Emeritus, and the completion certificate states the university and program name.',
                    'status' => true,
                    'sort_order' => 5,
                ],

                [
                    'question' => 'How do I apply now for VIT online degree?',
                    'answer' => 'Register on the VITOL admission portal, select your preferred program, upload the required documents, pay the registration fee, complete document verification and then pay the program fee after admission confirmation.',
                    'status' => true,
                    'sort_order' => 6,
                ],



            ];

            foreach ($faqs as $faq) {
                CommonUniversityFaq::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'question' => $faq['question'],
                    ],
                    $faq
                );
            }
        });

        // VIT UNIVERSITIES END HERE 


        // Amity UNIVERSITIES START HERE 

        DB::transaction(function () {
            /* START: CLEAR OLD AMITY DATA */
            $oldUniversity = CommonUniversity::whereIn('slug', ['amity-onlinee', 'amity-online'])->first();

            if ($oldUniversity) {
                $universityId = $oldUniversity->id;

                CommonUniversityProgram::where('common_university_id', $universityId)->delete();
                CommonUniversityRecognition::where('common_university_id', $universityId)->delete();
                CommonUniversitySpecialization::where('common_university_id', $universityId)->delete();
                CommonUniversityAdmissionStep::where('common_university_id', $universityId)->delete();
                CommonUniversityDocument::where('common_university_id', $universityId)->delete();
                CommonUniversityLearningFeature::where('common_university_id', $universityId)->delete();
                CommonUniversityCareerRole::where('common_university_id', $universityId)->delete();
                CommonUniversityStatistic::where('common_university_id', $universityId)->delete();
                CommonUniversityReview::where('common_university_id', $universityId)->delete();
                CommonUniversityFaq::where('common_university_id', $universityId)->delete();
                CommonUniversityBenefit::where('common_university_id', $universityId)->delete();

                $oldUniversity->delete();
            }
            /* END: CLEAR OLD AMITY DATA */

            // Amity University Online
            $university = CommonUniversity::updateOrCreate(
                ['slug' => 'amity-online'],
                [
                    'name' => 'Amity University Online',
                    'logo' => 'img/brand/university-02.png',
                    'hero_image' => 'img/campus/new-hd-images/amity_hd.png',
                    'about_image' => 'img/campus/new-hd-images/amity_hd.png',
                    'education_type' => 'UG Courses and PG Programs',
                    'short_description' => 'Amity University Online offers UGC-entitled undergraduate and postgraduate degree programs designed for students, working professionals and career changers seeking flexible online education.',
                    'established_year' => null,
                    'location' => 'Noida, Uttar Pradesh',
                    'mode' => 'Online Learning',
                    'program_count' => '8+',
                    'about_title' => 'About Amity University Online',
                    'about_intro' => 'Amity University Online offers flexible online undergraduate and postgraduate degree programs through a digital learning platform.',
                    'about_content' => <<<'TEXT'
                    Amity University Online is the online learning arm of Amity University and offers undergraduate and postgraduate programs through a flexible digital learning environment. The university provides online programs across management, commerce, computer applications and arts, supporting students and working professionals through live classes, recorded lectures, digital learning resources and academic support.
                TEXT,
                    'why_title' => 'Why Choose Amity University Online?',
                    'why_intro' => 'Explore industry-relevant curriculum, flexible learning, recognized online degrees, career development support and dedicated student assistance.',
                    'guide_content' => <<<'TEXT'
                    Amity University Online provides flexible online learning for students, working professionals and career changers. Learners can access live classes, recorded lectures, e-books, assignments and other digital resources while receiving academic and career guidance. Program eligibility, fees, scholarships and admission requirements should be confirmed against the latest official university information.
                TEXT,
                    'seo_title' => 'Amity University Online UG and PG Courses | Apply Now',
                    'seo_description' => 'Explore Amity University Online undergraduate and postgraduate programs, eligibility, fees, admission process, scholarships and career opportunities.',
                    'status' => true,
                    'sort_order' => 3,
                ]
            );

            // Programs

            $recognitions = [

                [
                    'title' => 'UGC Entitled',
                    'description' => 'Amity University Online Online Learning offers UGC entitled online degree programs.',
                    'logo' => 'img/icon/UGC-approved.png',
                    'status' => true,
                    'sort_order' => 1,
                ],

                [
                    'title' => 'NAAC A++ Grade',
                    'description' => 'Amity University Online is accredited with the prestigious NAAC A++ grade.',
                    'logo' => 'img/icon/NAAC-A-grade.png',
                    'status' => true,
                    'sort_order' => 2,
                ],

                [
                    'title' => 'AICTE Approved',
                    'description' => 'Amity University Online online programs follow the applicable AICTE approval.',
                    'logo' => 'img/icon/AICTE-approved.png',
                    'status' => true,
                    'sort_order' => 3,
                ],

                [
                    'title' => 'Member of AIU',
                    'description' => 'Amity University Online is a member of the Association of Indian Universities.',
                    'logo' => 'img/icon/AIU-member.png',
                    'status' => true,
                    'sort_order' => 4,
                ],

            ];

            foreach ($recognitions as $recognition) {
                CommonUniversityRecognition::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $recognition['title'],
                    ],
                    $recognition
                );
            }

            $benefits = [
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/ugc_entitled_online_degree_programs.png',
                    'title' => 'UGC-Entitled Online Degree Programs',
                    'description' => 'Explore online undergraduate and postgraduate degree programs offered under the applicable UGC-DEB recognition framework.',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/industry_relevant_curriculum.png',
                    'title' => 'Industry-Relevant Curriculum',
                    'description' => 'Learn through curriculum designed around practical knowledge, business skills, technology and real-world applications.',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/flexible_learning_options.png',
                    'title' => 'Flexible Online Learning',
                    'description' => 'Access live classes, recorded lectures, e-books, assignments and digital learning resources from anywhere.',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/placement_and_career_support.png',
                    'title' => 'Career Development Support',
                    'description' => 'Access career-oriented services such as resume development, interview preparation and recruiter connections.',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/amity/student_support3.png',
                    'title' => 'Student Support',
                    'description' => 'Receive academic guidance and student assistance throughout the online learning journey.',
                    'status' => true,
                    'sort_order' => 5,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/amity/global_learning_opportunities.png',
                    'title' => 'Global Learning Opportunities',
                    'description' => 'Build qualifications that can support career and higher education opportunities in India and abroad, subject to applicable requirements.',
                    'status' => true,
                    'sort_order' => 6,
                ],
            ];

            foreach ($benefits as $benefit) {
                CommonUniversityBenefit::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $benefit['title'],
                    ],
                    $benefit
                );
            }

            $programs = [
                [
                    'name' => 'Online BBA',
                    'slug' => 'online-bba',
                    'image' => 'img/programs-universities/nmims/business_administration.png',
                    'category' => 'Undergraduate',
                    'level' => 'Undergraduate',
                    'mode' => 'Online',
                    'duration' => '3 Years',
                    'eligibility' => 'Class 12 passed from a recognized board with minimum qualifying marks as prescribed by the university.',
                    'fee' => null,
                    'description' => 'Build core business and management skills through a UGC-entitled online bachelor degree focused on leadership, marketing and workplace decision-making.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Online BCA',
                    'slug' => 'online-bca',
                    'image' => 'img/programs-universities/nmims/bca.png',
                    'category' => 'Undergraduate',
                    'level' => 'Undergraduate',
                    'mode' => 'Online',
                    'duration' => '3 Years',
                    'eligibility' => 'Class 12 passed from a recognized board. Mathematics may be preferred or required as prescribed for the program.',
                    'fee' => null,
                    'description' => 'Learn programming, application development and computer fundamentals through an online undergraduate program designed for technology-focused careers.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Online B.Com',
                    'slug' => 'online-bcom',
                    'image' => 'img/programs-universities/nmims/bcom.png',
                    'category' => 'Undergraduate',
                    'level' => 'Undergraduate',
                    'mode' => 'Online',
                    'duration' => '3 Years',
                    'eligibility' => 'Class 12 passed from a recognized board with minimum qualifying marks as prescribed by the university.',
                    'fee' => null,
                    'description' => 'Cover accounting, finance and commerce fundamentals through a flexible online bachelor degree designed for students and working professionals.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'name' => 'Online B.A',
                    'slug' => 'online-ba',
                    'image' => 'img/programs-universities/nmims/ba.png',
                    'category' => 'Undergraduate',
                    'level' => 'Undergraduate',
                    'mode' => 'Online',
                    'duration' => '3 Years',
                    'eligibility' => 'Class 12 passed from a recognized board with minimum qualifying marks as prescribed by the university.',
                    'fee' => null,
                    'description' => 'Build a strong academic foundation across arts, humanities, journalism and mass communication for careers in media, writing and public communication.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'name' => 'Online MBA',
                    'slug' => 'online-mba',
                    'image' => 'img/programs-universities/nmims/mba.png',
                    'category' => 'Postgraduate',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Bachelor’s degree of at least 3 years from a recognized university with minimum qualifying marks as prescribed by the university.',
                    'fee' => null,
                    'description' => 'Develop expertise in business management, leadership, finance, marketing, operations and strategic decision-making through an industry-focused online MBA program.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 5,
                ],
                [
                    'name' => 'Online MCA',
                    'slug' => 'online-mca',
                    'image' => 'img/programs-universities/nmims/mca.png',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Bachelor’s degree of at least 3 years from a recognized university with minimum qualifying marks as prescribed by the university.',
                    'fee' => null,
                    'description' => 'Develop expertise in software development, programming, cloud computing, artificial intelligence, cybersecurity and emerging technologies.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 6,
                ],
                [
                    'name' => 'Online M.Com',
                    'slug' => 'online-mcom',
                    'image' => 'img/programs-universities/nmims/bcom.png',
                    'category' => 'Postgraduate',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Bachelor’s degree of at least 3 years from a recognized university with minimum qualifying marks as prescribed by the university.',
                    'fee' => null,
                    'description' => 'Advance knowledge in commerce, accounting, finance and related business disciplines through a flexible online postgraduate program.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 7,
                ],
                [
                    'name' => 'Online MA Journalism and Mass Communication',
                    'slug' => 'online-ma-journalism-mass-communication',
                    'image' => 'img/programs-universities/nmims/mass_communication.png',
                    'category' => 'Postgraduate',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Bachelor’s degree from a recognized university with minimum qualifying marks as prescribed by the university.',
                    'fee' => null,
                    'description' => 'Develop advanced skills in journalism, media, communication, content creation and public communication through online postgraduate learning.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 8,
                ],
            ];

            foreach ($programs as $program) {
                CommonUniversityProgram::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'slug' => $program['slug'],
                    ],
                    $program
                );
            }

            $specializations = [
                [
                    'name' => 'Business Management',
                    'description' => 'Develop business, leadership, management and strategic decision-making skills for modern organizations.',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Marketing',
                    'description' => 'Build practical knowledge in marketing strategy, customer engagement, branding and digital business.',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Finance',
                    'description' => 'Develop financial analysis, accounting, investment and financial management skills.',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'name' => 'Computer Applications',
                    'description' => 'Build technical expertise in programming, software development, databases and modern computing technologies.',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'name' => 'Data Science',
                    'description' => 'Develop skills in data analytics, machine learning, artificial intelligence, visualization and business intelligence.',
                    'status' => true,
                    'sort_order' => 5,
                ],
                [
                    'name' => 'Journalism and Mass Communication',
                    'description' => 'Develop communication, journalism, media production, writing and public communication capabilities.',
                    'status' => true,
                    'sort_order' => 6,
                ],
            ];

            foreach ($specializations as $specialization) {
                CommonUniversitySpecialization::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'name' => $specialization['name'],
                    ],
                    $specialization
                );
            }

            // Learning Features
            $learningFeatures = [
                ['number' => '01', 'title' => 'Flexible Learning', 'description' => 'Learn at your own pace with flexible online and distance learning options designed for students and working professionals.', 'icon' => 'img/icon/book.png', 'status' => true, 'sort_order' => 1],
                ['number' => '02', 'title' => 'Interactive Sessions', 'description' => 'Engage with interactive academic sessions and learning activities designed to make online education more effective.', 'icon' => 'img/icon/interactive-session.png', 'status' => true, 'sort_order' => 2],
                ['number' => '03', 'title' => 'Comprehensive Resources', 'description' => 'Access comprehensive digital study resources and academic materials to support your learning journey.', 'icon' => 'img/icon/resources.png', 'status' => true, 'sort_order' => 3],
                ['number' => '04', 'title' => 'Dedicated Support', 'description' => 'Get access to academic and learner support throughout your online education journey.', 'icon' => 'img/icon/online-support.png', 'status' => true, 'sort_order' => 4],
            ];

            foreach ($learningFeatures as $feature) {
                CommonUniversityLearningFeature::updateOrCreate(
                    ['common_university_id' => $university->id, 'title' => $feature['title']],
                    array_merge($feature, ['common_university_id' => $university->id])
                );
            }

            // Admission Steps
            $admissionSteps = [
                ['title' => 'Register on Admission Portal', 'description' => 'Register on the Amity University Online admission portal using your basic personal and contact details.', 'sort_order' => 1, 'status' => true],
                ['title' => 'Select Desired Course', 'description' => 'Choose the online undergraduate or postgraduate program that best matches your academic background and career goals.', 'sort_order' => 2, 'status' => true],
                ['title' => 'Fill Personal & Academic Details', 'description' => 'Complete the application form with your personal, academic and other required information.', 'sort_order' => 3, 'status' => true],
                ['title' => 'Upload Required Documents', 'description' => 'Upload the required identity, academic and supporting documents in the prescribed format.', 'sort_order' => 4, 'status' => true],
                ['title' => 'Pay Application Fee', 'description' => 'Pay the applicable application or program-related fee through the available payment options.', 'sort_order' => 5, 'status' => true],
                ['title' => 'Submit Application', 'description' => 'Review the information provided and submit the completed application for processing.', 'sort_order' => 6, 'status' => true],
                ['title' => 'Confirm Admission', 'description' => 'Complete the required admission formalities and confirm enrollment after verification.', 'sort_order' => 7, 'status' => true],
            ];

            foreach ($admissionSteps as $step) {
                CommonUniversityAdmissionStep::updateOrCreate(
                    ['common_university_id' => $university->id, 'title' => $step['title']],
                    array_merge($step, ['common_university_id' => $university->id])
                );
            }

            // Documents
            $documents = [
                ['title' => 'Academic Qualification Documents', 'description' => 'Previous qualification certificates, marksheets and academic records required for the selected program.', 'status' => true, 'sort_order' => 1],
                ['title' => 'Identity Proof', 'description' => 'A valid government-issued identity document for applicant verification.', 'status' => true, 'sort_order' => 2],
                ['title' => 'Admission Application Details', 'description' => 'Completed application information and any supporting details requested during admission.', 'status' => true, 'sort_order' => 3],
                ['title' => 'Recent Photograph', 'description' => 'A recent passport-size photograph for the admission application and student records.', 'status' => true, 'sort_order' => 4],
            ];

            foreach ($documents as $document) {
                CommonUniversityDocument::updateOrCreate(
                    ['common_university_id' => $university->id, 'title' => $document['title']],
                    array_merge($document, ['common_university_id' => $university->id])
                );
            }

            $careerRoles = [
                [
                    'role' => 'Business Analyst',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'role' => 'Marketing Manager',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'role' => 'Operations Manager',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'role' => 'HR Manager',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'role' => 'Financial Analyst',
                    'status' => true,
                    'sort_order' => 5,
                ],
                [
                    'role' => 'Project Manager',
                    'status' => true,
                    'sort_order' => 6,
                ],
                [
                    'role' => 'Software Developer',
                    'status' => true,
                    'sort_order' => 7,
                ],
                [
                    'role' => 'Full Stack Developer',
                    'status' => true,
                    'sort_order' => 8,
                ],
                [
                    'role' => 'Data Engineer',
                    'status' => true,
                    'sort_order' => 9,
                ],
                [
                    'role' => 'Cloud Specialist',
                    'status' => true,
                    'sort_order' => 10,
                ],
                [
                    'role' => 'Cybersecurity Analyst',
                    'status' => true,
                    'sort_order' => 11,
                ],
                [
                    'role' => 'Data Scientist',
                    'status' => true,
                    'sort_order' => 12,
                ],
                [
                    'role' => 'Machine Learning Engineer',
                    'status' => true,
                    'sort_order' => 13,
                ],
                [
                    'role' => 'Business Intelligence Analyst',
                    'status' => true,
                    'sort_order' => 14,
                ],
                [
                    'role' => 'Data Analyst',
                    'status' => true,
                    'sort_order' => 15,
                ],
                [
                    'role' => 'AI Specialist',
                    'status' => true,
                    'sort_order' => 16,
                ],
                [
                    'role' => 'Business Development Executive',
                    'status' => true,
                    'sort_order' => 17,
                ],
                [
                    'role' => 'Junior Accountant',
                    'status' => true,
                    'sort_order' => 18,
                ],
                [
                    'role' => 'IT Support Analyst',
                    'status' => true,
                    'sort_order' => 19,
                ],
                [
                    'role' => 'Content and Communications Associate',
                    'status' => true,
                    'sort_order' => 20,
                ],
                [
                    'role' => 'Client Servicing Executive',
                    'status' => true,
                    'sort_order' => 21,
                ],
            ];

            foreach ($careerRoles as $careerRole) {
                CommonUniversityCareerRole::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'role' => $careerRole['role'],
                    ],
                    $careerRole
                );
            }

            $statistics = [
                ['value' => '15,000+', 'label' => 'Happy Learners', 'icon' => 'img/icon/student.png', 'status' => true, 'sort_order' => 1],
                ['value' => '300+', 'label' => 'Hiring Partners', 'icon' => 'img/icon/onboarding.png', 'status' => true, 'sort_order' => 2],
                ['value' => '120+', 'label' => 'Programs Offered', 'icon' => 'img/icon/educational-programs.png', 'status' => true, 'sort_order' => 3],
                ['value' => '94%', 'label' => 'Learner Satisfaction', 'icon' => 'img/icon/customer-satisfaction.png', 'status' => true, 'sort_order' => 4],
                ['value' => '15+', 'label' => 'Years of Excellence', 'icon' => 'img/icon/grade.png', 'status' => true, 'sort_order' => 5],
            ];

            foreach ($statistics as $statistic) {
                CommonUniversityStatistic::updateOrCreate(
                    ['common_university_id' => $university->id, 'label' => $statistic['label']],
                    array_merge($statistic, ['common_university_id' => $university->id])
                );
            }

            $reviews = [
                ['student_name' => 'Rohan Mehta', 'program' => 'MBA (Marketing)', 'review' => 'The flexible learning format helped me continue my professional career while pursuing my MBA. The learning resources and academic support made the overall experience convenient and structured.', 'rating' => 5.0, 'student_image' => 'img/live/review-01.jpg', 'status' => true, 'sort_order' => 1],
                ['student_name' => 'Priya Deshmukh', 'program' => 'Executive MBA (WX)', 'review' => 'The program offered the flexibility I needed as a working professional. The course structure and learning experience helped me manage my studies alongside my professional responsibilities.', 'rating' => 5.0, 'student_image' => 'img/live/review-03.jpg', 'status' => true, 'sort_order' => 2],
                ['student_name' => 'Ankit Verma', 'program' => 'BBA Graduate', 'review' => 'The online learning experience gave me the flexibility to continue my education while building my professional skills. The program structure was convenient and easy to follow.', 'rating' => 5.0, 'student_image' => 'img/live/review-02.jpg', 'status' => true, 'sort_order' => 3],
            ];

            foreach ($reviews as $review) {
                CommonUniversityReview::updateOrCreate(
                    ['common_university_id' => $university->id, 'student_name' => $review['student_name']],
                    array_merge($review, ['common_university_id' => $university->id])
                );
            }

            $faqs = [
                [
                    'question' => 'What UG courses does Amity University Online offer?',
                    'answer' => 'Amity University Online UG courses include BBA, BCA, B.Com and BA, with specializations available in some programs such as Journalism and Mass Communication under the BA stream.',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'question' => 'What PG programs does Amity University offer online?',
                    'answer' => 'Amity University PG programs online include MBA, MCA, M.Com and MA, each running for 2 years and available with a UGC-entitled degree on completion.',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'question' => 'Is an Amity University online bachelor degree valid?',
                    'answer' => 'Amity online undergraduate programs are offered under the applicable UGC-DEB framework. Recognition and equivalence for specific employment, government or higher education purposes may depend on the applicable rules and requirements.',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'question' => 'How do I apply for Amity online degree admission?',
                    'answer' => 'Register on the applicable Amity Online admission portal, select your program, fill in your academic details, upload the required documents, complete the applicable application fee payment and follow the university admission and verification process.',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'question' => 'How can I apply for Amity online UG courses specifically?',
                    'answer' => 'You can apply for Amity online UG courses such as BBA, BCA, B.Com or BA through the Amity Online admission process by selecting the relevant undergraduate program and completing registration, document submission and fee payment steps.',
                    'status' => true,
                    'sort_order' => 5,
                ],
                [
                    'question' => 'Is there an entrance exam for Amity online undergraduate programs?',
                    'answer' => 'Admission to the listed Amity online undergraduate programs is generally based on the applicant’s academic eligibility rather than a separate entrance examination, subject to the current university admission requirements.',
                    'status' => true,
                    'sort_order' => 6,
                ],


            ];

            foreach ($faqs as $faq) {
                CommonUniversityFaq::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'question' => $faq['question'],
                    ],
                    $faq
                );
            }
        });
        // Amity UNIVERSITIES END HERE 



        // MANIPAL UNIVERSITIES START HERE 

        DB::transaction(function () {
            /* START: CLEAR OLD MANIPAL ONLINE DATA */
            $oldUniversity = CommonUniversity::whereIn('slug', ['manipal-online-course'])->first();

            if ($oldUniversity) {
                $universityId = $oldUniversity->id;
                CommonUniversityProgram::where('common_university_id', $universityId)->delete();
                CommonUniversityRecognition::where('common_university_id', $universityId)->delete();
                CommonUniversitySpecialization::where('common_university_id', $universityId)->delete();
                CommonUniversityAdmissionStep::where('common_university_id', $universityId)->delete();
                CommonUniversityDocument::where('common_university_id', $universityId)->delete();
                CommonUniversityLearningFeature::where('common_university_id', $universityId)->delete();
                CommonUniversityCareerRole::where('common_university_id', $universityId)->delete();
                CommonUniversityStatistic::where('common_university_id', $universityId)->delete();
                CommonUniversityReview::where('common_university_id', $universityId)->delete();
                CommonUniversityFaq::where('common_university_id', $universityId)->delete();
                CommonUniversityBenefit::where('common_university_id', $universityId)->delete();
                $oldUniversity->delete();
            }
            /* END: CLEAR OLD MANIPAL ONLINE DATA */

            // Manipal Online

            $university = CommonUniversity::updateOrCreate(
                ['slug' => 'manipal-online-course'],
                [
                    'name' => 'Manipal Online ',
                    'logo' => 'img/brand/university-04.png',
                    'hero_image' => 'img/campus/new-hd-images/manipal_hd.png',
                    'about_image' => 'img/campus/new-hd-images/manipal_hd.png',
                    'education_type' => 'Learning',
                    'short_description' => 'Explore UGC-entitled online programs from the Manipal ecosystem with flexible schedules, academic support, and counselling-led guidance designed for working professionals, graduates, and career switchers.',
                    'established_year' => null,
                    'location' => null,
                    'mode' => 'Online Learning',
                    'program_count' => '5',
                    'about_title' => 'About Manipal Online',
                    'about_intro' => 'Manipal Online provides flexible learning pathways designed around career growth, academic progression and professional development.',
                    'about_content' => <<<'TEXT'
                    Manipal Online offers UGC-entitled online programs through a flexible digital learning environment designed for working professionals, graduates, ambitious career switchers and learners seeking structured higher education. The learning journey combines academic support, digital resources, structured programs and counselling-led guidance to help learners choose qualifications aligned with their career goals.
                TEXT,
                    'why_title' => 'Why Choose Manipal Online?',
                    'why_intro' => 'Choose a more structured online learning journey built around flexibility, career goals, academic support and industry-relevant learning.',
                    'guide_content' => <<<'TEXT'
                    Manipal Online supports learners from program discovery through admission and ongoing learning. Students can receive guidance on selecting the right degree or certificate, understanding eligibility and documentation, preparing for the learning commitment, and accessing classes and digital resources throughout their program.
                TEXT,
                    'seo_title' => 'Manipal Online Courses | Online Degree Programs | Ignition Edutech',
                    'seo_description' => 'Explore Manipal Online programs, flexible learning options, career-focused courses, academic support and counselling guidance for working professionals and graduates.',
                    'status' => true,
                    'sort_order' => 1,
                ]
            );

            // Programs

            $recognitions = [

                [
                    'title' => 'UGC Entitled',
                    'description' => 'Manipal Online presents UGC-entitled online learning pathways for eligible programs.',
                    'logo' => 'img/icon/UGC-approved.png',
                    'status' => true,
                    'sort_order' => 1,
                ],

                [
                    'title' => 'NAAC A++ Grade',
                    'description' => 'Refer to the applicable NAAC accreditation and current institutional status.',
                    'logo' => 'img/icon/NAAC-A-grade.png',
                    'status' => true,
                    'sort_order' => 2,
                ],

                [
                    'title' => 'AICTE Approved',
                    'description' => 'Refer to the applicable approval status for the selected program.',
                    'logo' => 'img/icon/AICTE-approved.png',
                    'status' => true,
                    'sort_order' => 3,
                ],

                [
                    'title' => 'Member of AIU',
                    'description' => 'Refer to the applicable membership status with the Association of Indian Universities.',
                    'logo' => 'img/icon/AIU-member.png',
                    'status' => true,
                    'sort_order' => 4,
                ],

            ];

            foreach ($recognitions as $recognition) {
                CommonUniversityRecognition::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $recognition['title'],
                    ],
                    $recognition
                );
            }

            $benefits = [
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/ugc_entitled_online_degree_programs.png',
                    'title' => 'UGC-Entitled Online Programs',
                    'description' => 'Explore online learning pathways presented as UGC-entitled programs within the Manipal university ecosystem.',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/structured_learning_experience.png',
                    'title' => 'Structured Learning Experience',
                    'description' => 'Programs are organised around curriculum, specialization options, career outcomes and clear academic pathways.',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/flexible_learning_options.png',
                    'title' => 'Flexible Learning',
                    'description' => 'Access learning resources and academic activities through a flexible online environment designed for modern professionals.',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/personalized_career_counselling.png',
                    'title' => 'Personalized Career Counselling',
                    'description' => 'Receive guidance based on your educational background, career aspirations, industry interests and professional goals.',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/industry_relevant_skills.png',
                    'title' => 'Industry-Relevant Skills',
                    'description' => 'Develop practical knowledge, problem-solving abilities, leadership capabilities and job-ready skills.',
                    'status' => true,
                    'sort_order' => 5,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/ongoing_student_support.png',
                    'title' => 'Ongoing Student Support',
                    'description' => 'Experience structured academic engagement and support throughout the online learning journey.',
                    'status' => true,
                    'sort_order' => 6,
                ],
            ];

            foreach ($benefits as $benefit) {
                CommonUniversityBenefit::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $benefit['title'],
                    ],
                    $benefit
                );
            }

            $programs = [
                [
                    'name' => 'MBA',
                    'slug' => 'mba',
                    'image' => 'img/programs-universities/nmims/mba_executive_in_business_analytics.png',
                    'category' => 'Postgraduate',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => null,
                    'eligibility' => null,
                    'fee' => null,
                    'description' => 'A leadership-focused online pathway for professionals targeting management roles, cross-functional growth, promotion opportunities and formal business credentials.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'MCA',
                    'slug' => 'mca',
                    'image' => 'img/programs-universities/nmims/mca.png',
                    'category' => 'Postgraduate',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => null,
                    'eligibility' => null,
                    'fee' => null,
                    'description' => 'An online technology-focused pathway for learners seeking deeper capability in software, systems and application-oriented technical roles.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'M.Sc Data Science',
                    'slug' => 'msc-data-science',
                    'image' => 'img/programs-universities/nmims/data_science.png',
                    'category' => 'Postgraduate',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => null,
                    'eligibility' => null,
                    'fee' => null,
                    'description' => 'A data-focused online pathway covering analytics, insights and modern digital decision-making for learners targeting data-driven roles.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'name' => 'BBA',
                    'slug' => 'bba',
                    'image' => 'img/programs-universities/nmims/mba_wx.png',
                    'category' => 'Undergraduate',
                    'level' => 'Undergraduate',
                    'mode' => 'Online',
                    'duration' => null,
                    'eligibility' => null,
                    'fee' => null,
                    'description' => 'An undergraduate pathway designed for learners seeking early-career credibility in business, management and long-term professional growth.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'name' => 'BCA',
                    'slug' => 'bca',
                    'image' => 'img/programs-universities/nmims/bca.png',
                    'category' => 'Undergraduate',
                    'level' => 'Undergraduate',
                    'mode' => 'Online',
                    'duration' => null,
                    'eligibility' => null,
                    'fee' => null,
                    'description' => 'An undergraduate computing pathway for learners seeking structured technical advancement and long-term opportunities in technology.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 5,
                ],
            ];

            foreach ($programs as $program) {
                CommonUniversityProgram::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'slug' => $program['slug'],
                    ],
                    $program
                );
            }

            $specializations = [
                [
                    'name' => 'Business Management',
                    'description' => 'A leadership and management-oriented pathway for professionals targeting business growth and managerial progression.',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Technology',
                    'description' => 'A technology-focused pathway covering software, systems and application-oriented learning.',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Data Science',
                    'description' => 'A data-focused learning pathway covering analytics, insights and modern digital decision-making.',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'name' => 'Business and Computing',
                    'description' => 'Undergraduate pathways designed around business, management and computing foundations.',
                    'status' => true,
                    'sort_order' => 4,
                ],
            ];

            foreach ($specializations as $specialization) {
                CommonUniversitySpecialization::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'name' => $specialization['name'],
                    ],
                    $specialization
                );
            }

            $careerRoles = [
                [
                    'role' => 'Management Roles',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'role' => 'Technical Roles',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'role' => 'Data-Driven Roles',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'role' => 'Analytical Roles',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'role' => 'Business Roles',
                    'status' => true,
                    'sort_order' => 5,
                ],
                [
                    'role' => 'Professional Advancement Roles',
                    'status' => true,
                    'sort_order' => 6,
                ],
            ];

            foreach ($careerRoles as $careerRole) {
                CommonUniversityCareerRole::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'role' => $careerRole['role'],
                    ],
                    $careerRole
                );
            }

            $statistics = [
                ['value' => '13,000+', 'label' => 'Happy Learners', 'icon' => 'img/icon/student.png', 'status' => true, 'sort_order' => 1],
                ['value' => '1k+', 'label' => 'Hiring Partners', 'icon' => 'img/icon/onboarding.png', 'status' => true, 'sort_order' => 2],
                ['value' => '80+', 'label' => 'Programs Offered', 'icon' => 'img/icon/educational-programs.png', 'status' => true, 'sort_order' => 3],
                ['value' => '93%', 'label' => 'Learner Satisfaction', 'icon' => 'img/icon/customer-satisfaction.png', 'status' => true, 'sort_order' => 4],
                ['value' => '9+', 'label' => 'Years of Excellence', 'icon' => 'img/icon/grade.png', 'status' => true, 'sort_order' => 5],
            ];

            foreach ($statistics as $statistic) {
                CommonUniversityStatistic::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'label' => $statistic['label'],
                    ],
                    $statistic
                );
            }

            $reviews = [
                ['student_name' => 'Rohan Mehta', 'program' => 'MBA (Marketing)', 'review' => 'The flexible learning format helped me continue my professional career while pursuing my MBA. The learning resources and academic support made the overall experience convenient and structured.', 'rating' => 5.0, 'student_image' => 'img/live/review-01.jpg', 'status' => true, 'sort_order' => 1],
                ['student_name' => 'Priya Deshmukh', 'program' => 'Executive MBA (WX)', 'review' => 'The program offered the flexibility I needed as a working professional. The course structure and learning experience helped me manage my studies alongside my professional responsibilities.', 'rating' => 5.0, 'student_image' => 'img/live/review-03.jpg', 'status' => true, 'sort_order' => 2],
                ['student_name' => 'Ankit Verma', 'program' => 'BBA Graduate', 'review' => 'The online learning experience gave me the flexibility to continue my education while building my professional skills. The program structure was convenient and easy to follow.', 'rating' => 5.0, 'student_image' => 'img/live/review-02.jpg', 'status' => true, 'sort_order' => 3],
            ];

            foreach ($reviews as $review) {
                CommonUniversityReview::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'student_name' => $review['student_name'],
                    ],
                    $review
                );
            }

            $faqs = [
                [
                    'question' => 'What is Manipal Online?',
                    'answer' => 'Manipal Online provides online learning pathways through the Manipal ecosystem, including degree and skill-focused options designed for working professionals, graduates and career-focused learners.',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'question' => 'Are Manipal Online programs UGC-entitled?',
                    'answer' => 'The page presents Manipal Online as offering UGC-entitled online programs. Students should verify the current recognition and applicability for their selected program before admission.',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'question' => 'Which programs are available through Manipal Online?',
                    'answer' => 'The page highlights MBA, MCA, M.Sc Data Science, BBA and BCA, along with certificates and specialisations for short-term upskilling.',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'question' => 'Is Manipal Online suitable for working professionals?',
                    'answer' => 'Yes. The learning model is designed around flexible delivery and digital resources, making it suitable for professionals balancing work, family and higher education.',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'question' => 'Does Manipal Online provide career counselling?',
                    'answer' => 'Yes. The page highlights personalized academic and career counselling to help learners choose programs aligned with their career aspirations, academic background and industry interests.',
                    'status' => true,
                    'sort_order' => 5,
                ],
                [
                    'question' => 'How does the Manipal Online learning experience work?',
                    'answer' => 'The learning experience combines structured academic engagement with online lectures, digital resources, assignments and assessments that can be accessed through a flexible learning environment.',
                    'status' => true,
                    'sort_order' => 6,
                ],
                
            ];

            foreach ($faqs as $faq) {
                CommonUniversityFaq::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'question' => $faq['question'],
                    ],
                    $faq
                );
            }

            /* START: SHARED UNIVERSITY DATA */

            /* START: SHARED LEARNING, ADMISSION AND DOCUMENT DATA */
            $learningFeatures = [
                ['number' => '01', 'title' => 'Flexible Learning', 'description' => 'Learn at your own pace with flexible online and distance learning options designed for students and working professionals.', 'icon' => 'img/icon/book.png', 'status' => true, 'sort_order' => 1],
                ['number' => '02', 'title' => 'Interactive Sessions', 'description' => 'Engage with interactive academic sessions and learning activities designed to make online education more effective.', 'icon' => 'img/icon/interactive-session.png', 'status' => true, 'sort_order' => 2],
                ['number' => '03', 'title' => 'Comprehensive Resources', 'description' => 'Access comprehensive digital study resources and academic materials to support your learning journey.', 'icon' => 'img/icon/resources.png', 'status' => true, 'sort_order' => 3],
                ['number' => '04', 'title' => 'Dedicated Support', 'description' => 'Get access to academic and learner support throughout your online education journey.', 'icon' => 'img/icon/online-support.png', 'status' => true, 'sort_order' => 4],
            ];
            $admissionSteps = [
                ['title' => 'Register on Admission Portal', 'description' => 'Register on the applicable university admission portal using your basic personal and contact details.', 'sort_order' => 1, 'status' => true],
                ['title' => 'Select Desired Course', 'description' => 'Choose the online or distance learning program you wish to pursue based on your academic and career goals.', 'sort_order' => 2, 'status' => true],
                ['title' => 'Fill Personal & Academic Details', 'description' => 'Complete the application form with your personal, academic and other required information.', 'sort_order' => 3, 'status' => true],
                ['title' => 'Upload Required Documents', 'description' => 'Upload the required identity, academic and supporting documents in the prescribed format.', 'sort_order' => 4, 'status' => true],
                ['title' => 'Pay Application Fee', 'description' => 'Pay the applicable application or registration fee through the available online payment options.', 'sort_order' => 5, 'status' => true],
                ['title' => 'Submit Application', 'description' => 'Review the information provided in your application and submit it after completing all required details.', 'sort_order' => 6, 'status' => true],
                ['title' => 'Confirm Admission', 'description' => 'Complete the required admission formalities and confirm your enrollment after the application and document verification process.', 'sort_order' => 7, 'status' => true],
            ];
            $documents = [
                ['title' => 'Academic Qualification Documents', 'description' => 'Previous qualification certificates, marksheets and academic records required for the selected program.', 'status' => true, 'sort_order' => 1],
                ['title' => 'Identity Proof', 'description' => 'A valid government-issued identity document for applicant verification.', 'status' => true, 'sort_order' => 2],
                ['title' => 'Admission Application Details', 'description' => 'Completed application information and any supporting details requested during admission.', 'status' => true, 'sort_order' => 3],
                ['title' => 'Recent Photograph', 'description' => 'A recent passport-size photograph for the admission application and student records.', 'status' => true, 'sort_order' => 4],
            ];
            foreach ($learningFeatures as $feature) {
                CommonUniversityLearningFeature::updateOrCreate(
                    ['common_university_id' => $university->id, 'title' => $feature['title']],
                    $feature
                );
            }
            foreach ($admissionSteps as $step) {
                CommonUniversityAdmissionStep::updateOrCreate(
                    ['common_university_id' => $university->id, 'title' => $step['title']],
                    $step
                );
            }
            foreach ($documents as $document) {
                CommonUniversityDocument::updateOrCreate(
                    ['common_university_id' => $university->id, 'title' => $document['title']],
                    $document
                );
            }
            /* END: SHARED LEARNING, ADMISSION AND DOCUMENT DATA */
        });
        // MANIPAL UNIVERSITIES END HERE 


        // Sikkim Manipal University Online Start Here 



        DB::transaction(function () {
            // sikkim-manipal- University

             $oldUniversity = CommonUniversity::whereIn('slug', ['sikkim-manipal-university-online'])->first();

            if ($oldUniversity) {
                $universityId = $oldUniversity->id;
                CommonUniversityProgram::where('common_university_id', $universityId)->delete();
                CommonUniversityRecognition::where('common_university_id', $universityId)->delete();
                CommonUniversitySpecialization::where('common_university_id', $universityId)->delete();
                CommonUniversityAdmissionStep::where('common_university_id', $universityId)->delete();
                CommonUniversityDocument::where('common_university_id', $universityId)->delete();
                CommonUniversityLearningFeature::where('common_university_id', $universityId)->delete();
                CommonUniversityCareerRole::where('common_university_id', $universityId)->delete();
                CommonUniversityStatistic::where('common_university_id', $universityId)->delete();
                CommonUniversityReview::where('common_university_id', $universityId)->delete();
                CommonUniversityFaq::where('common_university_id', $universityId)->delete();
                CommonUniversityBenefit::where('common_university_id', $universityId)->delete();
                $oldUniversity->delete();
            }

            $university = CommonUniversity::updateOrCreate(
                ['slug' => 'sikkim-manipal-university-online'],
                [
                    'name' => 'Sikkim Manipal University',
                    'logo' => 'img/brand/university-04.png',
                    'hero_image' => 'img/campus/new-hd-images/sikkim_hd.png',
                    'about_image' => 'img/campus/new-hd-images/sikkim_hd.png',
                    'education_type' => 'Online Education',
                    'short_description' => 'Gain a UGC-entitled, industry-recognized higher education with flexible delivery. Sikkim Manipal University provides trusted online degrees tailored for career continuity, professional growth, and structured academic progression.',
                    'established_year' => null,
                    'location' => null,
                    'mode' => 'Online Learning',
                    'program_count' => '3',
                    'about_title' => 'A Legacy of Academic Excellence and Career-Focused Higher Education',
                    'about_intro' => 'Choose a credible online degree path backed by SMU\'s long-standing academic identity.',
                    'about_content' => <<<'TEXT'
        Sikkim Manipal University Online provides trusted online degree pathways for learners looking to continue their education while balancing professional and personal responsibilities.

        The online learning approach is designed for career continuity, professional growth, and structured academic progression, making it suitable for working professionals, ambitious learners, and students seeking flexible higher education.

        The learning experience combines digital access, academic structure, recorded lectures, masterclasses, live industry interaction, mentorship, and career-focused guidance.
        TEXT,
                    'why_title' => 'Why Choose Sikkim Manipal University Online?',
                    'why_intro' => 'A flexible online education pathway designed around institutional credibility, career direction, academic structure, and learner support.',
                    'guide_content' => <<<'TEXT'
        Begin by discussing your career intent and identifying the type of qualification that supports your next professional move.

        Review your academic eligibility, timelines, workload, and career alignment before selecting a program.

        Once the right pathway is confirmed, move into guided online learning with digital access, academic structure, recorded lectures, masterclasses, live interaction, and ongoing support.
        TEXT,
                    'seo_title' => 'Sikkim Manipal University Online | SMU Online Programs',
                    'seo_description' => 'Explore Sikkim Manipal University Online programs including MBA, MCA and M.Sc Data Science with flexible online learning, academic support and career-focused guidance.',
                    'status' => true,
                    'sort_order' => 1,
                ]
            );

            // Programs

            $programs = [
                [
                    'name' => 'Master of Business Administration',
                    'slug' => 'mba',
                    'image' => 'img/programs-universities/nmims/project_management.png',
                    'category' => 'Postgraduate',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => null,
                    'eligibility' => null,
                    'fee' => null,
                    'description' => 'For learners preparing for management responsibility, business visibility, or broader strategic roles.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Master of Computer Applications',
                    'slug' => 'mca',
                    'image' => 'img/programs-universities/nmims/mca.png',
                    'category' => 'Postgraduate',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => null,
                    'eligibility' => null,
                    'fee' => null,
                    'description' => 'A stronger route for learners who want to deepen their computing foundation and technical role readiness.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'M.Sc Data Science',
                    'slug' => 'msc-data-science',
                    'image' => 'img/programs-universities/nmims/data_science.png',
                    'category' => 'Postgraduate',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => null,
                    'eligibility' => null,
                    'fee' => null,
                    'description' => 'Useful for career paths that increasingly depend on analytics, insight generation, and digital problem solving.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 3,
                ],
            ];

            foreach ($programs as $program) {
                CommonUniversityProgram::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'slug' => $program['slug'],
                    ],
                    $program
                );
            }

            // Recognitions

            $recognitions = [
                [
                    'title' => 'UGC Entitled',
                    'description' => 'SMU Online Learning offers UGC entitled online degree programs.',
                    'logo' => 'img/icon/UGC-approved.png',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'title' => 'NAAC A++ Grade',
                    'description' => 'SMU Online Learning is accredited with the prestigious NAAC A++ grade.',
                    'logo' => 'img/icon/NAAC-A-grade.png',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'title' => 'AICTE Approved',
                    'description' => 'SMU Online Learning programs follow the applicable AICTE approval.',
                    'logo' => 'img/icon/AICTE-approved.png',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'title' => 'Member of AIU',
                    'description' => 'SMU Online Learning is a member of the Association of Indian Universities.',
                    'logo' => 'img/icon/AIU-member.png',
                    'status' => true,
                    'sort_order' => 4,
                ],
            ];

            foreach ($recognitions as $recognition) {
                CommonUniversityRecognition::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $recognition['title'],
                    ],
                    $recognition
                );
            }

            // Specializations

            $specializations = [
                [
                    'name' => 'Business Management',
                    'description' => 'A leadership-focused route for learners preparing for management responsibility, business visibility, and strategic roles.',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Information Technology',
                    'description' => 'A technical pathway designed for learners seeking deeper computing knowledge and technical career progression.',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Data Science',
                    'description' => 'An analytics-focused route for careers involving data, insights, digital problem solving, and decision-making.',
                    'status' => true,
                    'sort_order' => 3,
                ],
            ];

            foreach ($specializations as $specialization) {
                CommonUniversitySpecialization::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'name' => $specialization['name'],
                    ],
                    $specialization
                );
            }

            // Admission Steps

            $admissionSteps = [
                [
                    'title' => 'Register on Admission Portal',
                    'description' => 'Register on the applicable SMU Online Learning admission portal using your basic personal and contact details.',
                    'sort_order' => 1,
                    'status' => true,
                ],
                [
                    'title' => 'Select Desired Course',
                    'description' => 'Choose the online or distance learning program you wish to pursue based on your academic and career goals.',
                    'sort_order' => 2,
                    'status' => true,
                ],
                [
                    'title' => 'Fill Personal & Academic Details',
                    'description' => 'Complete the application form with your personal, academic and other required information.',
                    'sort_order' => 3,
                    'status' => true,
                ],
                [
                    'title' => 'Upload Required Documents',
                    'description' => 'Upload the required identity, academic and supporting documents in the prescribed format.',
                    'sort_order' => 4,
                    'status' => true,
                ],
                [
                    'title' => 'Pay Application Fee',
                    'description' => 'Pay the applicable application or program-related fee through the available online payment options.',
                    'sort_order' => 5,
                    'status' => true,
                ],
                [
                    'title' => 'Submit Application',
                    'description' => 'Review the information provided in your application and submit it after completing all required details.',
                    'sort_order' => 6,
                    'status' => true,
                ],
                [
                    'title' => 'Confirm Admission',
                    'description' => 'Complete the required admission formalities and confirm your enrollment after the application and document verification process.',
                    'sort_order' => 7,
                    'status' => true,
                ],
            ];

            foreach ($admissionSteps as $step) {
                CommonUniversityAdmissionStep::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $step['title'],
                    ],
                    $step
                );
            }

            // Documents

            $documents = [
                [
                    'title' => 'REQUIRED DOCUMENTS',
                    'description' => 'Documents required for completing the online university admission process.',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'title' => 'Academic Qualification Documents',
                    'description' => 'Submit the required academic qualification and educational documents for the selected program.',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'title' => 'Identity Proof',
                    'description' => 'Provide the required identity proof during the admission process.',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'title' => 'Admission Application Details',
                    'description' => 'Complete the required admission application information and supporting details.',
                    'status' => true,
                    'sort_order' => 4,
                ],
            ];

            foreach ($documents as $document) {
                CommonUniversityDocument::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $document['title'],
                    ],
                    $document
                );
            }

            // Learning Features

            $learningFeatures = [
                [
                    'number' => '01',
                    'title' => 'Flexible Learning',
                    'description' => 'Learn at your own pace with flexible online and distance learning options designed for students and working professionals.',
                    'icon' => 'img/icon/book.png',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'number' => '02',
                    'title' => 'Interactive Sessions',
                    'description' => 'Engage with interactive academic sessions and learning activities designed to make online education more effective.',
                    'icon' => 'img/icon/interactive-session.png',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'number' => '03',
                    'title' => 'Comprehensive Resources',
                    'description' => 'Access comprehensive digital study resources and academic materials to support your learning journey.',
                    'icon' => 'img/icon/resources.png',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'number' => '04',
                    'title' => 'Dedicated Support',
                    'description' => 'Get access to academic and learner support throughout your online education journey.',
                    'icon' => 'img/icon/online-support.png',
                    'status' => true,
                    'sort_order' => 4,
                ],
            ];

            foreach ($learningFeatures as $feature) {
                CommonUniversityLearningFeature::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $feature['title'],
                    ],
                    $feature
                );
            }

            // Career Roles

            $careerRoles = [
                [
                    'role' => 'Management Roles',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'role' => 'Strategic Business Roles',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'role' => 'Technical Roles',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'role' => 'IT Roles',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'role' => 'Data & Analytics Roles',
                    'status' => true,
                    'sort_order' => 5,
                ],
                [
                    'role' => 'Career Growth & Promotion',
                    'status' => true,
                    'sort_order' => 6,
                ],
            ];

            foreach ($careerRoles as $careerRole) {
                CommonUniversityCareerRole::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'role' => $careerRole['role'],
                    ],
                    $careerRole
                );
            }

            // Statistics

            $statistics = [
                [
                    'value' => '16,000+',
                    'label' => 'Happy Learners',
                    'icon' => 'img/icon/student.png',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'value' => '700+',
                    'label' => 'Hiring Partners',
                    'icon' => 'img/icon/onboarding.png',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'value' => '120+',
                    'label' => 'Programs Offered',
                    'icon' => 'img/icon/educational-programs.png',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'value' => '98%',
                    'label' => 'Learner Satisfaction',
                    'icon' => 'img/icon/customer-satisfaction.png',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'value' => '16+',
                    'label' => 'Years of Excellence',
                    'icon' => 'img/icon/grade.png',
                    'status' => true,
                    'sort_order' => 5,
                ],
            ];

            foreach ($statistics as $statistic) {
                CommonUniversityStatistic::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'label' => $statistic['label'],
                    ],
                    $statistic
                );
            }

            // Reviews

            $reviews = [
                [
                    'student_name' => 'Rohan Mehta',
                    'program' => 'MBA (Marketing)',
                    'review' => 'The flexible learning format helped me continue my professional career while pursuing my MBA. The learning resources and academic support made the overall experience convenient and structured.',
                    'rating' => 5.0,
                    'student_image' => 'img/live/review-01.jpg',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'student_name' => 'Priya Deshmukh',
                    'program' => 'Executive MBA (WX)',
                    'review' => 'The program offered the flexibility I needed as a working professional. The course structure and learning experience helped me manage my studies alongside my professional responsibilities.',
                    'rating' => 5.0,
                    'student_image' => 'img/live/review-03.jpg',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'student_name' => 'Ankit Verma',
                    'program' => 'BBA Graduate',
                    'review' => 'The online learning experience gave me the flexibility to continue my education while building my professional skills. The program structure was convenient and easy to follow.',
                    'rating' => 5.0,
                    'student_image' => 'img/live/review-02.jpg',
                    'status' => true,
                    'sort_order' => 3,
                ],
            ];

            foreach ($reviews as $review) {
                CommonUniversityReview::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'student_name' => $review['student_name'],
                    ],
                    $review
                );
            }

            // FAQs

            $faqs = [
                [
                    'question' => 'What is Sikkim Manipal University Online?',
                    'answer' => 'Sikkim Manipal University Online provides flexible online degree pathways designed for career continuity, professional growth, and structured academic progression.',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'question' => 'Is Sikkim Manipal University Online UGC entitled?',
                    'answer' => 'The SMU Online page highlights UGC-entitled higher education and online degree pathways.',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'question' => 'Which programs are available?',
                    'answer' => 'The page highlights MBA, MCA, and M.Sc Data Science as the main postgraduate program routes.',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'question' => 'Is SMU Online suitable for working professionals?',
                    'answer' => 'Yes. The page is designed around learners balancing work, family responsibilities, and academic ambitions.',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'question' => 'What are the main study routes offered?',
                    'answer' => 'The main routes highlighted are management through MBA, technical progression through MCA, and data and analytics through M.Sc Data Science.',
                    'status' => true,
                    'sort_order' => 5,
                ],
                [
                    'question' => 'Does SMU Online provide career guidance?',
                    'answer' => 'Yes. The page promotes counselling and guidance to help learners compare programs according to academic background, workload, and long-term career intent.',
                    'status' => true,
                    'sort_order' => 6,
                ],

            ];

            foreach ($faqs as $faq) {
                CommonUniversityFaq::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'question' => $faq['question'],
                    ],
                    $faq
                );
            }

            // Benefits

            $benefits = [

                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/industry_relevant_curriculum.png',
                    'title' => 'Academic Credibility',
                    'description' => 'A university-focused online learning pathway built around academic continuity and structured progression.',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/flexible_learning_options.png',
                    'title' => 'Flexible Learning',
                    'description' => 'Designed for learners balancing professional, family, and academic commitments.',
                    'status' => true,
                    'sort_order' => 2,
                ],

                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/ongoing_student_support.png',
                    'title' => 'Ongoing Academic Support',
                    'description' => 'Continue your online learning journey with digital access, structured academic support, and learning resources.',
                    'status' => true,
                    'sort_order' => 3,
                ],
            ];

            foreach ($benefits as $benefit) {
                CommonUniversityBenefit::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $benefit['title'],
                    ],
                    $benefit
                );
            }
        });


        // Sikkim Manipal University Online End Here 


        // Dr. D.Y. Patil Vidyapeeth Start Here 


        DB::transaction(function () {

            /* START: CLEAR OLD DPU-COL DATA */

            $oldUniversity = CommonUniversity::where('slug', 'dpu-col')->first();

            if ($oldUniversity) {
                $universityId = $oldUniversity->id;

                CommonUniversityProgram::where('common_university_id', $universityId)->delete();
                CommonUniversityRecognition::where('common_university_id', $universityId)->delete();
                CommonUniversitySpecialization::where('common_university_id', $universityId)->delete();
                CommonUniversityAdmissionStep::where('common_university_id', $universityId)->delete();
                CommonUniversityDocument::where('common_university_id', $universityId)->delete();
                CommonUniversityLearningFeature::where('common_university_id', $universityId)->delete();
                CommonUniversityCareerRole::where('common_university_id', $universityId)->delete();
                CommonUniversityStatistic::where('common_university_id', $universityId)->delete();
                CommonUniversityReview::where('common_university_id', $universityId)->delete();
                CommonUniversityFaq::where('common_university_id', $universityId)->delete();
                CommonUniversityBenefit::where('common_university_id', $universityId)->delete();

                $oldUniversity->delete();
            }

            /* END: CLEAR OLD DPU-COL DATA */
            // dpu-col University 

            $university = CommonUniversity::updateOrCreate(
                ['slug' => 'dpu-col'],
                [
                    'name' => 'Dr. D.Y. Patil Vidyapeeth',
                    'logo' => 'img/brand/university-03.png',
                    'hero_image' => 'img/campus/new-hd-images/dypatil_hd.png',
                    'about_image' => 'img/campus/new-hd-images/dypatil_hd.png',
                    'education_type' => 'Online Education',
                    'short_description' => 'Dr. D.Y. Patil Vidyapeeth Centre for Online Learning offers a career-focused online learning environment designed for professionals and learners seeking academic progression, flexibility, and industry-relevant skills.',
                    'established_year' => '1983',
                    'location' => 'Pune, Maharashtra',
                    'mode' => 'Online Learning',
                    'program_count' => '3+',
                    'about_title' => 'DPU-COL: A Career-Forward Digital Campus',
                    'about_intro' => 'Present DPU-COL as a career-forward digital campus for ambitious professionals.',
                    'about_content' => <<<'TEXT'
Dr. D.Y. Patil Vidyapeeth Centre for Online Learning is designed for learners who want to connect higher education with professional growth and long-term career progression.

The online learning environment combines structured academic learning with digital flexibility, making it suitable for working professionals, graduates, skill builders, and learners evaluating their next qualification.

DPU-COL focuses on helping learners make informed program decisions based on their career goals, academic readiness, preferred learning style, and professional commitments.

The platform brings together academic progression, modern digital learning, career-oriented thinking, and counselling support to create a more focused online education journey.
TEXT,
                    'why_title' => 'Why Choose DPU-COL?',
                    'why_intro' => 'A modern online learning experience designed around career progression, industry relevance, professional growth, and clear decision-making.',
                    'guide_content' => <<<'TEXT'
Start by identifying your career objective and the type of professional progression you want to achieve.

Review your academic background, eligibility, preferred learning format, available study time, and expected career direction.

Compare the available program pathways and select the route that provides the strongest alignment with your current profile and future goals.

Before completing your admission decision, discuss your requirements with an academic counsellor so you have greater clarity about program fit and learning expectations.
TEXT,
                    'seo_title' => 'DPU-COL Online Programs | Dr. D.Y. Patil Vidyapeeth Online Learning',
                    'seo_description' => 'Explore online programs from Dr. D.Y. Patil Vidyapeeth Centre for Online Learning with flexible digital education, career-focused pathways, academic guidance, and professional learning support.',
                    'status' => true,
                    'sort_order' => 1,
                ]
            );


            // Programs

            $programs = [
                [
                    'name' => 'Master of Business Administration',
                    'slug' => 'mba',
                    'image' => 'img/programs-universities/nmims/business_administration.png',
                    'category' => 'Management',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Graduation from a recognised university; program-specific eligibility criteria may apply.',
                    'fee' => 0,
                    'description' => 'A career-focused management pathway for professionals and graduates seeking leadership capability, business exposure, managerial skills, and stronger career progression.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Master of Computer Applications',
                    'slug' => 'mca',
                    'image' => 'img/programs-universities/nmims/bca.png',
                    'category' => 'Information Technology',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Graduation with the required academic background as prescribed for the program.',
                    'fee' => 0,
                    'description' => 'A technology-oriented postgraduate pathway for learners seeking deeper technical grounding, software development knowledge, and technology-focused career growth.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Data Science & Digital Domains',
                    'slug' => 'data-science-digital-domains',
                    'image' => 'img/programs-universities/nmims/data_science.png',
                    'category' => 'Data Science & Technology',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => 'Program-specific',
                    'eligibility' => 'Eligibility depends on the selected program and academic background.',
                    'fee' => 0,
                    'description' => 'A future-oriented pathway covering analytics, applied technology, data-driven decision-making, and evolving digital career opportunities.',
                    'url' => null,
                    'status' => true,
                    'sort_order' => 3,
                ],
            ];

            foreach ($programs as $program) {
                CommonUniversityProgram::updateOrCreate(
                    ['common_university_id' => $university->id, 'slug' => $program['slug']],
                    $program
                );
            }

            // Recognitions

            $recognitions = [
                [
                    'title' => 'UGC Entitled',
                    'description' => 'Dr. D.Y. Patil Vidyapeeth offers UGC-entitled online degree programs.',
                    'logo' => 'img/icon/UGC-approved.png',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'title' => 'NAAC A++ Grade',
                    'description' => 'Dr. D.Y. Patil Vidyapeeth is accredited with the prestigious NAAC A++ grade.',
                    'logo' => 'img/icon/NAAC-A-grade.png',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'title' => 'AICTE Approved',
                    'description' => 'Dr. D.Y. Patil Vidyapeeth online programs follow the applicable AICTE approval.',
                    'logo' => 'img/icon/AICTE-approved.png',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'title' => 'Member of AIU',
                    'description' => 'Dr. D.Y. Patil Vidyapeeth is a member of the Association of Indian Universities.',
                    'logo' => 'img/icon/AIU-member.png',
                    'status' => true,
                    'sort_order' => 4,
                ],
            ];

            foreach ($recognitions as $recognition) {
                CommonUniversityRecognition::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $recognition['title'],
                    ],
                    $recognition
                );
            }

            $specializations = [
                [
                    'name' => 'Business Management',
                    'description' => 'Management-focused learning for professionals targeting leadership, business operations, and managerial progression.',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Leadership & Management',
                    'description' => 'Develop managerial thinking, leadership capability, decision-making, and professional ownership.',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Information Technology',
                    'description' => 'Technology-focused learning for professionals seeking stronger technical and software-oriented career opportunities.',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'name' => 'Software Development',
                    'description' => 'Build technical knowledge relevant to software-focused roles and digital technology careers.',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'name' => 'Data Science',
                    'description' => 'Analytics and data-oriented learning for professionals exploring data-driven business and technology roles.',
                    'status' => true,
                    'sort_order' => 5,
                ],
                [
                    'name' => 'Digital Technology',
                    'description' => 'Future-focused learning around evolving digital technologies and applied professional skills.',
                    'status' => true,
                    'sort_order' => 6,
                ],
            ];

            foreach ($specializations as $specialization) {
                CommonUniversitySpecialization::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'name' => $specialization['name'],
                    ],
                    $specialization
                );
            }

            $admissionSteps = [
                ['title' => 'Register on Admission Portal', 'description' => 'Register on the applicable Dr. D.Y. Patil Vidyapeeth admission portal using your basic personal and contact details.', 'sort_order' => 1, 'status' => true],
                ['title' => 'Select Desired Course', 'description' => 'Choose the online program that best matches your academic background and career goals.', 'sort_order' => 2, 'status' => true],
                ['title' => 'Fill Personal & Academic Details', 'description' => 'Complete the application form with your personal, academic and other required information.', 'sort_order' => 3, 'status' => true],
                ['title' => 'Upload Required Documents', 'description' => 'Upload the required identity, academic and supporting documents in the prescribed format.', 'sort_order' => 4, 'status' => true],
                ['title' => 'Pay Application Fee', 'description' => 'Pay the applicable application or program-related fee through the available payment options.', 'sort_order' => 5, 'status' => true],
                ['title' => 'Submit Application', 'description' => 'Review the information provided and submit the completed application for processing.', 'sort_order' => 6, 'status' => true],
                ['title' => 'Confirm Admission', 'description' => 'Complete the required admission formalities and confirm enrollment after verification.', 'sort_order' => 7, 'status' => true],
            ];

            foreach ($admissionSteps as $step) {
                CommonUniversityAdmissionStep::updateOrCreate(['common_university_id' => $university->id, 'title' => $step['title']], $step);
            }

            // Documents
            $documents = [
                ['title' => 'Academic Qualification Documents', 'description' => 'Previous qualification certificates, marksheets and academic records required for the selected program.', 'status' => true, 'sort_order' => 1],
                ['title' => 'Identity Proof', 'description' => 'A valid government-issued identity document for applicant verification.', 'status' => true, 'sort_order' => 2],
                ['title' => 'Admission Application Details', 'description' => 'Completed application information and any supporting details requested during admission.', 'status' => true, 'sort_order' => 3],
                ['title' => 'Recent Photograph', 'description' => 'A recent passport-size photograph for the admission application and student records.', 'status' => true, 'sort_order' => 4],
            ];

            foreach ($documents as $document) {
                CommonUniversityDocument::updateOrCreate(['common_university_id' => $university->id, 'title' => $document['title']], $document);
            }

            // Learning Features
            $learningFeatures = [
                ['number' => '01', 'title' => 'Flexible Learning', 'description' => 'Learn at your own pace with flexible online learning options designed for students and working professionals.', 'icon' => 'img/icon/book.png', 'status' => true, 'sort_order' => 1],
                ['number' => '02', 'title' => 'Interactive Sessions', 'description' => 'Engage with interactive academic sessions and learning activities designed to make online education effective.', 'icon' => 'img/icon/interactive-session.png', 'status' => true, 'sort_order' => 2],
                ['number' => '03', 'title' => 'Comprehensive Resources', 'description' => 'Access digital study resources and academic materials to support your learning journey.', 'icon' => 'img/icon/resources.png', 'status' => true, 'sort_order' => 3],
                ['number' => '04', 'title' => 'Dedicated Support', 'description' => 'Get access to academic and learner support throughout your online education journey.', 'icon' => 'img/icon/online-support.png', 'status' => true, 'sort_order' => 4],
            ];

            foreach ($learningFeatures as $feature) {
                CommonUniversityLearningFeature::updateOrCreate(['common_university_id' => $university->id, 'title' => $feature['title']], $feature);
            }

            $careerRoles = [
                [
                    'role' => 'Business Manager',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'role' => 'Project Manager',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'role' => 'Operations Manager',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'role' => 'Business Analyst',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'role' => 'Software Developer',
                    'status' => true,
                    'sort_order' => 5,
                ],
                [
                    'role' => 'IT Professional',
                    'status' => true,
                    'sort_order' => 6,
                ],
                [
                    'role' => 'Data Analyst',
                    'status' => true,
                    'sort_order' => 7,
                ],
                [
                    'role' => 'Data Science Professional',
                    'status' => true,
                    'sort_order' => 8,
                ],
                [
                    'role' => 'Digital Technology Professional',
                    'status' => true,
                    'sort_order' => 9,
                ],
            ];

            foreach ($careerRoles as $careerRole) {
                CommonUniversityCareerRole::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'role' => $careerRole['role'],
                    ],
                    $careerRole
                );
            }

            // Statistics

            $statistics = [
                [
                    'value' => '10,000+',
                    'label' => 'Happy Learners',
                    'icon' => 'img/icon/student.png',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'value' => '400+',
                    'label' => 'Hiring Partners',
                    'icon' => 'img/icon/onboarding.png',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'value' => '99+',
                    'label' => 'Programs Offered',
                    'icon' => 'img/icon/educational-programs.png',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'value' => '92%',
                    'label' => 'Learner Satisfaction',
                    'icon' => 'img/icon/customer-satisfaction.png',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'value' => '2+',
                    'label' => 'Decades Legacy of Excellence',
                    'icon' => 'img/icon/grade.png',
                    'status' => true,
                    'sort_order' => 5,
                ],
            ];

            foreach ($statistics as $statistic) {
                CommonUniversityStatistic::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'label' => $statistic['label'],
                    ],
                    $statistic
                );
            }

            // Reviews

            $reviews = [
                [
                    'student_name' => 'Rohan Mehta',
                    'program' => 'MBA (Marketing)',
                    'review' => 'The flexible learning format helped me continue my professional career while pursuing my MBA. The learning resources and academic support made the overall experience convenient and structured.',
                    'rating' => 5.0,
                    'student_image' => 'img/live/review-01.jpg',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'student_name' => 'Priya Deshmukh',
                    'program' => 'Executive MBA (WX)',
                    'review' => 'The program offered the flexibility I needed as a working professional. The course structure and learning experience helped me manage my studies alongside my professional responsibilities.',
                    'rating' => 5.0,
                    'student_image' => 'img/live/review-03.jpg',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'student_name' => 'Ankit Verma',
                    'program' => 'BBA Graduate',
                    'review' => 'The online learning experience gave me the flexibility to continue my education while building my professional skills. The program structure was convenient and easy to follow.',
                    'rating' => 5.0,
                    'student_image' => 'img/live/review-02.jpg',
                    'status' => true,
                    'sort_order' => 3,
                ],
            ];

            foreach ($reviews as $review) {
                CommonUniversityReview::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'student_name' => $review['student_name'],
                    ],
                    $review
                );
            }

            $faqs = [
                [
                    'question' => 'What is DPU-COL?',
                    'answer' => 'DPU-COL is the Dr. D.Y. Patil Vidyapeeth Centre for Online Learning, a digital learning platform designed to provide career-oriented online higher education.',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'question' => 'Who can choose DPU-COL online programs?',
                    'answer' => 'The programs are designed for graduates, working professionals, career-focused learners, skill builders, and students evaluating their next academic qualification.',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'question' => 'Which programs are available?',
                    'answer' => 'The DPU-COL page highlights MBA, MCA, and Data Science & Digital Domains as the main program pathways.',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'question' => 'Is DPU-COL suitable for working professionals?',
                    'answer' => 'Yes. The online learning model is positioned for professionals who want to continue their education while managing work and other responsibilities.',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'question' => 'What is the MBA pathway suitable for?',
                    'answer' => 'The MBA pathway is suitable for learners seeking business knowledge, leadership capability, managerial skills, and professional progression.',
                    'status' => true,
                    'sort_order' => 5,
                ],
                [
                    'question' => 'What is the MCA pathway focused on?',
                    'answer' => 'The MCA pathway is focused on deeper technical knowledge, software-oriented learning, and technology career progression.',
                    'status' => true,
                    'sort_order' => 6,
                ],



            ];

            foreach ($faqs as $faq) {
                CommonUniversityFaq::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'question' => $faq['question'],
                    ],
                    $faq
                );
            }

            // Benefits
            $benefits = [
                ['icon' => 'img/programs-universities/nmims/why_choose_nmims/ugc_entitled_online_degree_programs.png', 'title' => 'UGC Entitled Online Degree Programs', 'description' => 'Explore eligible online degree programs offered under the applicable UGC framework.', 'status' => true, 'sort_order' => 1],
                ['icon' => 'img/programs-universities/nmims/why_choose_nmims/NAAC-A-grade.png', 'title' => 'NAAC A++ Accredited University', 'description' => 'Learn through an institution accredited with the NAAC A++ grade.', 'status' => true, 'sort_order' => 2],
                ['icon' => 'img/programs-universities/nmims/why_choose_nmims/industry_relevant_curriculum.png', 'title' => 'Industry Relevant Curriculum', 'description' => 'Build practical knowledge and skills relevant to modern professional environments.', 'status' => true, 'sort_order' => 3],
                ['icon' => 'img/programs-universities/nmims/why_choose_nmims/experienced_faculty_from_top_institutes.png', 'title' => 'Experienced Faculty From Top Institutes', 'description' => 'Learn through structured academic content and guidance from experienced faculty and subject experts.', 'status' => true, 'sort_order' => 4],
                ['icon' => 'img/programs-universities/nmims/why_choose_nmims/ongoing_student_support.png', 'title' => 'Placement and Career Support', 'description' => 'Access career-oriented guidance and support to help plan professional growth.', 'status' => true, 'sort_order' => 5],
                ['icon' => 'img/programs-universities/nmims/why_choose_nmims/flexible_learning_options.png', 'title' => 'Flexible Learning Options', 'description' => 'Pursue education through flexible online learning options suited to different learner needs.', 'status' => true, 'sort_order' => 6],
            ];

            foreach ($benefits as $benefit) {
                CommonUniversityBenefit::updateOrCreate(['common_university_id' => $university->id, 'title' => $benefit['title']], $benefit);
            }
        });
        // Dr. D.Y. Patil Vidyapeeth End  Here 



        // Jain online Universities Start Here

        DB::transaction(function () {
            /* START: CLEAR OLD JAIN ONLINE DATA */
            $oldUniversity = CommonUniversity::whereIn('slug', ['jain-university', 'jain-col'])->first();

            if ($oldUniversity) {
                $universityId = $oldUniversity->id;

                CommonUniversityProgram::where('common_university_id', $universityId)->delete();
                CommonUniversityRecognition::where('common_university_id', $universityId)->delete();
                CommonUniversitySpecialization::where('common_university_id', $universityId)->delete();
                CommonUniversityAdmissionStep::where('common_university_id', $universityId)->delete();
                CommonUniversityDocument::where('common_university_id', $universityId)->delete();
                CommonUniversityLearningFeature::where('common_university_id', $universityId)->delete();
                CommonUniversityCareerRole::where('common_university_id', $universityId)->delete();
                CommonUniversityStatistic::where('common_university_id', $universityId)->delete();
                CommonUniversityReview::where('common_university_id', $universityId)->delete();
                CommonUniversityFaq::where('common_university_id', $universityId)->delete();
                CommonUniversityBenefit::where('common_university_id', $universityId)->delete();

                $oldUniversity->delete();
            }
            /* END: CLEAR OLD JAIN ONLINE DATA */

            // jain-university University
            $university = CommonUniversity::updateOrCreate(
                ['slug' => 'jain-university'],
                [
                    'name' => 'Jain Online',
                    'logo' => 'img/brand/university03.jpg',
                    'hero_image' => 'img/campus/new-hd-images/jain_hd.png',
                    'about_image' => 'img/campus/new-hd-images/jain_hd.png',
                    'education_type' => 'Education',
                    'short_description' => 'JAIN Online delivers UGC-entitled, NAAC A++ accredited higher education with flexible digital learning, career-focused specializations, and industry-oriented programs for working professionals.',
                    'established_year' => '1990',
                    'location' => 'Bengaluru, Karnataka',
                    'mode' => 'Online Learning',
                    'program_count' => '3+',
                    'about_title' => 'Build Your Future with JAIN Online',
                    'about_intro' => 'A flexible, industry-focused digital learning ecosystem designed for modern professionals.',
                    'about_content' => <<<'TEXT'
                    JAIN Online is designed for ambitious learners and working professionals seeking a flexible, career-oriented higher education experience. The platform combines a prestigious university framework with digital learning, industry-focused curriculum, career support, and specialized academic pathways.

                Its online learning model allows professionals to pursue higher education without taking a career break while gaining access to structured digital learning         resources, interactive sessions, academic support, and career-oriented guidance.
                TEXT,
                    'why_title' => 'Why Choose JAIN Online?',
                    'why_intro' => 'JAIN Online combines academic credibility, career-first specializations, flexible digital delivery, and professional support to help learners make confident decisions about their next qualification.',
                    'guide_content' => <<<'TEXT'
                Choosing the right online degree depends on your current qualification, career direction, eligibility, preferred specialization, study schedule, and long-term professional goals. JAIN Online offers multiple business, technology, and data-oriented pathways supported by structured digital learning and counselling guidance.

            Learners can compare their career goals with the available program pathways and choose an option that aligns with their professional growth, upskilling requirements, and preferred learning format.
            TEXT,
                    'seo_title' => 'JAIN Online | Online MBA, MCA & Data Science Programs',
                    'seo_description' => 'Explore JAIN Online degree programs including MBA, MCA and Data Science pathways with flexible online learning, career support and industry-focused education.',
                    'status' => 1,
                    'sort_order' => 1,
                ]
            );

            // Recognitions

            $recognitions = [
                [
                    'title' => 'UGC Entitled',
                    'description' => 'JAIN Online offers UGC-entitled online degree programs.',
                    'logo' => 'img/icon/UGC-approved.png',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'title' => 'NAAC A++ Grade',
                    'description' => 'JAIN Online is accredited with the prestigious NAAC A++ grade.',
                    'logo' => 'img/icon/NAAC-A-grade.png',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'title' => 'AICTE Approved',
                    'description' => 'JAIN Online programs follow the applicable AICTE approval.',
                    'logo' => 'img/icon/AICTE-approved.png',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'title' => 'Member of AIU',
                    'description' => 'JAIN Online is a member of the Association of Indian Universities.',
                    'logo' => 'img/icon/AIU-member.png',
                    'status' => true,
                    'sort_order' => 4,
                ],
            ];

            foreach ($recognitions as $recognition) {
                CommonUniversityRecognition::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $recognition['title'],
                    ],
                    $recognition
                );
            }
            // Benefits
            $benefits = [
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/future_ready_curriculum.png',
                    'title' => 'Future-Ready Curriculum',
                    'description' => 'Learning pathways designed around current corporate, technology, and digital industry requirements.',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/global_alumni_network.png',
                    'title' => 'Global Alumni Network',
                    'description' => 'Access to a broad professional ecosystem spanning technology, digital, business, and financial industries.',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/tailored_mentorship.png',
                    'title' => 'Tailored Mentorship',
                    'description' => 'Professional guidance designed to help learners prepare for high-growth career sectors.',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/flexible_learning_options.png',
                    'title' => 'Digital Learning Ecosystem',
                    'description' => 'Immersive online resources, HD content, digital libraries, and collaborative learning spaces.',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/career_focused_programs.png',
                    'title' => 'Career-Focused Programs',
                    'description' => 'Program pathways are presented around professional advancement, technology transitions, and emerging opportunities.',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/ongoing_student_support.png',
                    'title' => 'Career Support',
                    'description' => 'Mentorship, interview preparation, portfolio guidance, and virtual hiring support.',
                    'status' => 1,
                    'sort_order' => 6,
                ],
            ];

            foreach ($benefits as $benefit) {
                CommonUniversityBenefit::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $benefit['title'],
                    ],
                    array_merge(
                        $benefit,
                        ['common_university_id' => $university->id]
                    )
                );
            }

            // Programs
            $programs = [
                [
                    'name' => 'MBA',
                    'slug' => 'mba',
                    'image' => 'img/programs-universities/nmims/mba_executive_in_business_analytics.png',
                    'category' => 'Business Growth',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Graduation from a recognized university with the required eligibility criteria.',
                    'fee' => 0,
                    'description' => 'Ideal for learners targeting broader business visibility, enterprise leadership confidence, and corporate executive role advancement.',
                    'url' => '#',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'MCA',
                    'slug' => 'mca',
                    'image' => 'img/programs-universities/nmims/mca.png',
                    'category' => 'Technology Growth',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Graduation with the required academic background and eligibility criteria.',
                    'fee' => 0,
                    'description' => 'Suitable for learners seeking stronger computing depth, cloud architecture mastery, and long-term technical career progression.',
                    'url' => '#',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Data Science Pathways',
                    'slug' => 'data-science-pathways',
                    'image' => 'img/programs-universities/nmims/data_science.png',
                    'category' => 'Digital & Data',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Graduation with the required eligibility criteria depending on the selected pathway.',
                    'fee' => 0,
                    'description' => 'Strong for professionals exploring analytical business modeling, artificial intelligence domains, and future-ready digital engineering.',
                    'url' => '#',
                    'status' => 1,
                    'sort_order' => 3,
                ],
            ];

            foreach ($programs as $program) {
                CommonUniversityProgram::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'slug' => $program['slug'],
                    ],
                    array_merge(
                        $program,
                        ['common_university_id' => $university->id]
                    )
                );
            }

            // Specializations
            $specializations = [
                [
                    'name' => 'Business Management',
                    'description' => 'Management-focused learning for business growth and leadership progression.',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Corporate Leadership',
                    'description' => 'Designed for professionals preparing for managerial and executive responsibilities.',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Cloud Computing',
                    'description' => 'Technology-focused learning around cloud platforms and modern computing environments.',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'name' => 'Software Development',
                    'description' => 'Technical specialization supporting modern software and application development careers.',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'name' => 'Data Science',
                    'description' => 'Analytics, artificial intelligence, data modeling, and digital decision-making skills.',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'name' => 'Digital Technology',
                    'description' => 'Future-focused learning for evolving digital and technology-driven career opportunities.',
                    'status' => 1,
                    'sort_order' => 6,
                ],
            ];

            foreach ($specializations as $specialization) {
                CommonUniversitySpecialization::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'name' => $specialization['name'],
                    ],
                    array_merge(
                        $specialization,
                        ['common_university_id' => $university->id]
                    )
                );
            }

            $learningFeatures = [
                ['number' => '01', 'title' => 'Flexible Learning', 'description' => 'Learn at your own pace with flexible online learning options designed for students and working professionals.', 'icon' => 'img/icon/book.png', 'status' => true, 'sort_order' => 1],
                ['number' => '02', 'title' => 'Interactive Sessions', 'description' => 'Engage with interactive academic sessions and learning activities designed to make online education effective.', 'icon' => 'img/icon/interactive-session.png', 'status' => true, 'sort_order' => 2],
                ['number' => '03', 'title' => 'Comprehensive Resources', 'description' => 'Access digital study resources and academic materials to support your learning journey.', 'icon' => 'img/icon/resources.png', 'status' => true, 'sort_order' => 3],
                ['number' => '04', 'title' => 'Dedicated Support', 'description' => 'Get access to academic and learner support throughout your online education journey.', 'icon' => 'img/icon/online-support.png', 'status' => true, 'sort_order' => 4],
            ];

            foreach ($learningFeatures as $feature) {
                CommonUniversityLearningFeature::updateOrCreate(['common_university_id' => $university->id, 'title' => $feature['title']], $feature);
            }

            $admissionSteps = [
                ['title' => 'Register on Admission Portal', 'description' => 'Register on the applicable JAIN Online admission portal using your basic personal and contact details.', 'sort_order' => 1, 'status' => true],
                ['title' => 'Select Desired Course', 'description' => 'Choose the online program that best matches your academic background and career goals.', 'sort_order' => 2, 'status' => true],
                ['title' => 'Fill Personal & Academic Details', 'description' => 'Complete the application form with your personal, academic and other required information.', 'sort_order' => 3, 'status' => true],
                ['title' => 'Upload Required Documents', 'description' => 'Upload the required identity, academic and supporting documents in the prescribed format.', 'sort_order' => 4, 'status' => true],
                ['title' => 'Pay Application Fee', 'description' => 'Pay the applicable application or program-related fee through the available payment options.', 'sort_order' => 5, 'status' => true],
                ['title' => 'Submit Application', 'description' => 'Review the information provided and submit the completed application for processing.', 'sort_order' => 6, 'status' => true],
                ['title' => 'Confirm Admission', 'description' => 'Complete the required admission formalities and confirm enrollment after verification.', 'sort_order' => 7, 'status' => true],
            ];

            foreach ($admissionSteps as $step) {
                CommonUniversityAdmissionStep::updateOrCreate(['common_university_id' => $university->id, 'title' => $step['title']], $step);
            }

            // Documents
            $documents = [
                ['title' => 'Academic Qualification Documents', 'description' => 'Previous qualification certificates, marksheets and academic records required for the selected program.', 'status' => true, 'sort_order' => 1],
                ['title' => 'Identity Proof', 'description' => 'A valid government-issued identity document for applicant verification.', 'status' => true, 'sort_order' => 2],
                ['title' => 'Admission Application Details', 'description' => 'Completed application information and any supporting details requested during admission.', 'status' => true, 'sort_order' => 3],
                ['title' => 'Recent Photograph', 'description' => 'A recent passport-size photograph for the admission application and student records.', 'status' => true, 'sort_order' => 4],
            ];

            foreach ($documents as $document) {
                CommonUniversityDocument::updateOrCreate(['common_university_id' => $university->id, 'title' => $document['title']], $document);
            }

            // Career Roles
            $careerRoles = [
                [
                    'role' => 'Business Development Manager',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'role' => 'Corporate Manager',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'role' => 'Business Analyst',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'role' => 'Project Manager',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'role' => 'Software Engineer',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'role' => 'Cloud Technology Professional',
                    'status' => 1,
                    'sort_order' => 6,
                ],
                [
                    'role' => 'Data Analyst',
                    'status' => 1,
                    'sort_order' => 7,
                ],
                [
                    'role' => 'Data Science Professional',
                    'status' => 1,
                    'sort_order' => 8,
                ],
                [
                    'role' => 'Digital Technology Professional',
                    'status' => 1,
                    'sort_order' => 9,
                ],
            ];

            foreach ($careerRoles as $careerRole) {
                CommonUniversityCareerRole::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'role' => $careerRole['role'],
                    ],
                    array_merge(
                        $careerRole,
                        ['common_university_id' => $university->id]
                    )
                );
            }

            // Statistics

            $statistics = [
                [
                    'value' => '9,000+',
                    'label' => 'Happy Learners',
                    'icon' => 'img/icon/student.png',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'value' => '200+',
                    'label' => 'Hiring Partners',
                    'icon' => 'img/icon/onboarding.png',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'value' => '120+',
                    'label' => 'Programs Offered',
                    'icon' => 'img/icon/educational-programs.png',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'value' => '95%',
                    'label' => 'Learner Satisfaction',
                    'icon' => 'img/icon/customer-satisfaction.png',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'value' => '25+',
                    'label' => 'Years of Excellence',
                    'icon' => 'img/icon/grade.png',
                    'status' => true,
                    'sort_order' => 5,
                ],
            ];

            foreach ($statistics as $statistic) {
                CommonUniversityStatistic::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'label' => $statistic['label'],
                    ],
                    $statistic
                );
            }

            // Reviews

            $reviews = [
                [
                    'student_name' => 'Rohan Mehta',
                    'program' => 'MBA (Marketing)',
                    'review' => 'The flexible learning format helped me continue my professional career while pursuing my MBA. The learning resources and academic support made the overall experience convenient and structured.',
                    'rating' => 5.0,
                    'student_image' => 'img/live/review-01.jpg',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'student_name' => 'Priya Deshmukh',
                    'program' => 'Executive MBA (WX)',
                    'review' => 'The program offered the flexibility I needed as a working professional. The course structure and learning experience helped me manage my studies alongside my professional responsibilities.',
                    'rating' => 5.0,
                    'student_image' => 'img/live/review-03.jpg',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'student_name' => 'Ankit Verma',
                    'program' => 'BBA Graduate',
                    'review' => 'The online learning experience gave me the flexibility to continue my education while building my professional skills. The program structure was convenient and easy to follow.',
                    'rating' => 5.0,
                    'student_image' => 'img/live/review-02.jpg',
                    'status' => true,
                    'sort_order' => 3,
                ],
            ];

            foreach ($reviews as $review) {
                CommonUniversityReview::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'student_name' => $review['student_name'],
                    ],
                    $review
                );
            }

            // FAQs
            $faqs = [
                [
                    'question' => 'What is JAIN Online?',
                    'answer' => 'JAIN Online is the digital learning platform offering flexible online higher education programs designed for modern learners and working professionals.',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'question' => 'Are JAIN Online degrees UGC entitled?',
                    'answer' => 'The page positions JAIN Online programs as UGC-entitled online degree options within its university framework.',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'question' => 'Is JAIN Online suitable for working professionals?',
                    'answer' => 'Yes. The page is specifically designed around flexible digital learning that allows professionals to continue their careers while pursuing higher education.',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'question' => 'Which programs are highlighted on the JAIN Online page?',
                    'answer' => 'The page highlights MBA, MCA, and Data Science pathways.',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'question' => 'What is the duration of the online programs?',
                    'answer' => 'The postgraduate pathways highlighted on the page are structured around a typical two-year online learning journey.',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'question' => 'Does JAIN Online provide career support?',
                    'answer' => 'The page highlights dedicated placement support, career mentorship, mock interviews, and virtual hiring drives.',
                    'status' => 1,
                    'sort_order' => 6,
                ],

            ];

            foreach ($faqs as $faq) {
                CommonUniversityFaq::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'question' => $faq['question'],
                    ],
                    array_merge(
                        $faq,
                        ['common_university_id' => $university->id]
                    )
                );
            }
        });
        // Jain online Universities End Here



        // NL DALMIA START FROM HERE 


        DB::transaction(function () {
            /* START: CLEAR OLD NLD ONLINE DATA */
            $oldUniversity = CommonUniversity::whereIn('slug', ['nld-online'])->first();

            if ($oldUniversity) {
                $universityId = $oldUniversity->id;
                CommonUniversityProgram::where('common_university_id', $universityId)->delete();
                CommonUniversityRecognition::where('common_university_id', $universityId)->delete();
                CommonUniversitySpecialization::where('common_university_id', $universityId)->delete();
                CommonUniversityAdmissionStep::where('common_university_id', $universityId)->delete();
                CommonUniversityDocument::where('common_university_id', $universityId)->delete();
                CommonUniversityLearningFeature::where('common_university_id', $universityId)->delete();
                CommonUniversityCareerRole::where('common_university_id', $universityId)->delete();
                CommonUniversityStatistic::where('common_university_id', $universityId)->delete();
                CommonUniversityReview::where('common_university_id', $universityId)->delete();
                CommonUniversityFaq::where('common_university_id', $universityId)->delete();
                CommonUniversityBenefit::where('common_university_id', $universityId)->delete();
                $oldUniversity->delete();
            }
            /* END: CLEAR OLD NLD ONLINE DATA */

            // nld-online University
            $university = CommonUniversity::updateOrCreate(
                ['slug' => 'nld-online'],
                [
                    'name' => 'N.L Dalmia Online',
                    'slug' => 'nld-online',
                    'logo' => 'img/brand/nl-dalmia.png',
                    'hero_image' => 'img/campus/new-hd-images/dalmia.png',
                    'about_image' => 'img/campus/new-hd-images/dalmia.png',
                    'education_type' => 'Education',
                    'short_description' => 'Master next-generation competencies with university degrees built for ambitious digital-era careers.',
                    'established_year' => '2000',
                    'location' => 'India',
                    'mode' => 'Online Learning',
                    'program_count' => '3+',
                    'about_title' => 'Build Your Future with NLD Online',
                    'about_intro' => 'An industry-focused online learning ecosystem designed for ambitious professionals, career switchers, and digital-era learners.',
                    'about_content' => <<<'TEXT'
NLD Online is designed around the changing requirements of modern businesses and digital careers. The learning experience combines flexible online education with industry-oriented curriculum, practical projects, expert guidance, and career-focused development.

Learners can explore structured pathways across business management, technology, software development, cloud computing, artificial intelligence, and data science while continuing their professional and personal commitments.

The platform focuses on helping learners build relevant academic knowledge, practical capabilities, and stronger career momentum through an accessible digital learning model.
TEXT,
                    'why_title' => 'Why Choose NLD Online?',
                    'why_intro' => 'A modern online learning experience built around flexibility, industry relevance, technology, and career progression.',
                    'guide_content' => 'Connect with an academic advisor to evaluate your profile, understand suitable program options, and choose a learning path aligned with your career goals.',
                    'seo_title' => 'NLD Online | Online MBA, MCA & Data Science Programs',
                    'seo_description' => 'Explore NLD Online programs across management, technology, software development, cloud computing, AI, and data science with flexible online learning.',
                    'status' => 1,
                    'sort_order' => 1,
                ]
            );

            // Recognitions
            $recognitions = [

                [
                    'title' => 'UGC Entitled',
                    'description' => 'NLD University Online Learning offers UGC entitled online degree programs.',
                    'logo' => 'img/icon/UGC-approved.png',
                    'status' => true,
                    'sort_order' => 1,
                ],

                [
                    'title' => 'NAAC A++ Grade',
                    'description' => 'NLD University is accredited with the prestigious NAAC A++ grade.',
                    'logo' => 'img/icon/NAAC-A-grade.png',
                    'status' => true,
                    'sort_order' => 2,
                ],

                [
                    'title' => 'AICTE Approved',
                    'description' => 'NLD University online programs follow the applicable AICTE approval.',
                    'logo' => 'img/icon/AICTE-approved.png',
                    'status' => true,
                    'sort_order' => 3,
                ],

                [
                    'title' => 'Member of AIU',
                    'description' => 'NLD University is a member of the Association of Indian Universities.',
                    'logo' => 'img/icon/AIU-member.png',
                    'status' => true,
                    'sort_order' => 4,
                ],

            ];

            foreach ($recognitions as $recognition) {
                CommonUniversityRecognition::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $recognition['title'],
                    ],
                    array_merge(
                        $recognition,
                        ['common_university_id' => $university->id]
                    )
                );
            }

            // Benefits
            $benefits = [
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/industry_relevant_curriculum.PNG',
                    'title' => 'Industry-Aligned Curriculum',
                    'description' => 'Learning pathways designed around current business and technology requirements.',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/flexible_learning_options.png',
                    'title' => 'Flexible Learning',
                    'description' => 'Online education designed to fit around professional and personal commitments.',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/career_focused_programs.png',
                    'title' => 'Career Guidance',
                    'description' => 'Support for learners evaluating programs and aligning education with career goals.',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/future_ready_curriculum.png',
                    'title' => 'Technology-Focused Learning',
                    'description' => 'Exposure to modern technology, digital platforms, analytics, AI, and cloud concepts.',
                    'status' => 1,
                    'sort_order' => 4,
                ],


            ];

            foreach ($benefits as $benefit) {
                CommonUniversityBenefit::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $benefit['title'],
                    ],
                    array_merge(
                        $benefit,
                        ['common_university_id' => $university->id]
                    )
                );
            }

            // Programs
            $programs = [
                [
                    'name' => 'Online MBA',
                    'slug' => 'online-mba',
                    'image' => 'img/programs-universities/nmims/business_administration.png',
                    'category' => 'Business Growth',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Graduation from a recognized university.',
                    'fee' => 0,
                    'description' => 'Build capabilities in global market strategy, executive leadership, digital transformation, and modern business management.',
                    'url' => '/study-india/universities-courses',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Online MCA',
                    'slug' => 'online-mca',
                    'image' => 'img/programs-universities/nmims/mca.png',
                    'category' => 'Technology Growth',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Graduation with the required academic background as applicable.',
                    'fee' => 0,
                    'description' => 'Develop advanced capabilities in software engineering, full-stack development, cloud technologies, artificial intelligence, and secure computing.',
                    'url' => '/study-india/universities-courses',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Data Science',
                    'slug' => 'data-science',
                    'image' => 'img/programs-universities/nmims/data_science.png',
                    'category' => 'Digital & Data',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Graduation from a recognized university.',
                    'fee' => 0,
                    'description' => 'Develop expertise in predictive analytics, data environments, machine learning, artificial intelligence, and practical data-driven problem solving.',
                    'url' => '/study-india/universities-courses',
                    'status' => 1,
                    'sort_order' => 3,
                ],
            ];

            foreach ($programs as $program) {
                CommonUniversityProgram::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'slug' => $program['slug'],
                    ],
                    array_merge(
                        $program,
                        ['common_university_id' => $university->id]
                    )
                );
            }

            // Specializations
            $specializations = [
                [
                    'name' => 'Business Management',
                    'description' => 'Modern business strategy, management practices, and organizational decision-making.',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Executive Leadership',
                    'description' => 'Leadership capabilities for professionals targeting managerial and executive roles.',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Technology Management',
                    'description' => 'Technology-driven business transformation and digital management skills.',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'name' => 'Software Development',
                    'description' => 'Software engineering, application development, and modern development practices.',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'name' => 'Cloud Computing',
                    'description' => 'Cloud platforms, architecture, deployment, and modern infrastructure concepts.',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'name' => 'Artificial Intelligence',
                    'description' => 'AI concepts, intelligent systems, automation, and applied machine learning.',
                    'status' => 1,
                    'sort_order' => 6,
                ],
                [
                    'name' => 'Data Science',
                    'description' => 'Data analytics, predictive modelling, machine learning, and data-driven decision-making.',
                    'status' => 1,
                    'sort_order' => 7,
                ],
            ];

            foreach ($specializations as $specialization) {
                CommonUniversitySpecialization::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'name' => $specialization['name'],
                    ],
                    array_merge(
                        $specialization,
                        ['common_university_id' => $university->id]
                    )
                );
            }

            $learningFeatures = [
                ['number' => '01', 'title' => 'Flexible Learning', 'description' => 'Learn at your own pace with flexible online learning options designed for students and working professionals.', 'icon' => 'img/icon/book.png', 'status' => true, 'sort_order' => 1],
                ['number' => '02', 'title' => 'Interactive Sessions', 'description' => 'Engage with interactive academic sessions and learning activities designed to make online education effective.', 'icon' => 'img/icon/interactive-session.png', 'status' => true, 'sort_order' => 2],
                ['number' => '03', 'title' => 'Comprehensive Resources', 'description' => 'Access digital study resources and academic materials to support your learning journey.', 'icon' => 'img/icon/resources.png', 'status' => true, 'sort_order' => 3],
                ['number' => '04', 'title' => 'Dedicated Support', 'description' => 'Get access to academic and learner support throughout your online education journey.', 'icon' => 'img/icon/online-support.png', 'status' => true, 'sort_order' => 4],
            ];

            foreach ($learningFeatures as $feature) {
                CommonUniversityLearningFeature::updateOrCreate(['common_university_id' => $university->id, 'title' => $feature['title']], array_merge($feature, ['common_university_id' => $university->id]));
            }

            $admissionSteps = [
                ['title' => 'Register on Admission Portal', 'description' => 'Register on the applicable JAIN Online admission portal using your basic personal and contact details.', 'sort_order' => 1, 'status' => true],
                ['title' => 'Select Desired Course', 'description' => 'Choose the online program that best matches your academic background and career goals.', 'sort_order' => 2, 'status' => true],
                ['title' => 'Fill Personal & Academic Details', 'description' => 'Complete the application form with your personal, academic and other required information.', 'sort_order' => 3, 'status' => true],
                ['title' => 'Upload Required Documents', 'description' => 'Upload the required identity, academic and supporting documents in the prescribed format.', 'sort_order' => 4, 'status' => true],
                ['title' => 'Pay Application Fee', 'description' => 'Pay the applicable application or program-related fee through the available payment options.', 'sort_order' => 5, 'status' => true],
                ['title' => 'Submit Application', 'description' => 'Review the information provided and submit the completed application for processing.', 'sort_order' => 6, 'status' => true],
                ['title' => 'Confirm Admission', 'description' => 'Complete the required admission formalities and confirm enrollment after verification.', 'sort_order' => 7, 'status' => true],
            ];

            foreach ($admissionSteps as $step) {
                CommonUniversityAdmissionStep::updateOrCreate(['common_university_id' => $university->id, 'title' => $step['title']], array_merge($step, ['common_university_id' => $university->id]));
            }

            // Documents
            $documents = [
                ['title' => 'Academic Qualification Documents', 'description' => 'Previous qualification certificates, marksheets and academic records required for the selected program.', 'status' => true, 'sort_order' => 1],
                ['title' => 'Identity Proof', 'description' => 'A valid government-issued identity document for applicant verification.', 'status' => true, 'sort_order' => 2],
                ['title' => 'Admission Application Details', 'description' => 'Completed application information and any supporting details requested during admission.', 'status' => true, 'sort_order' => 3],
                ['title' => 'Recent Photograph', 'description' => 'A recent passport-size photograph for the admission application and student records.', 'status' => true, 'sort_order' => 4],
            ];

            foreach ($documents as $document) {
                CommonUniversityDocument::updateOrCreate(['common_university_id' => $university->id, 'title' => $document['title']], array_merge($document, ['common_university_id' => $university->id]));
            }

            // Career Roles
            $careerRoles = [
                [
                    'role' => 'Business Manager',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'role' => 'Project Manager',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'role' => 'Operations Manager',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'role' => 'Business Analyst',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'role' => 'Software Developer',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'role' => 'IT Professional',
                    'status' => 1,
                    'sort_order' => 6,
                ],
                [
                    'role' => 'Cloud Engineer',
                    'status' => 1,
                    'sort_order' => 7,
                ],
                [
                    'role' => 'Data Analyst',
                    'status' => 1,
                    'sort_order' => 8,
                ],
                [
                    'role' => 'Data Scientist',
                    'status' => 1,
                    'sort_order' => 9,
                ],

            ];

            foreach ($careerRoles as $careerRole) {
                CommonUniversityCareerRole::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'role' => $careerRole['role'],
                    ],
                    array_merge(
                        $careerRole,
                        ['common_university_id' => $university->id]
                    )
                );
            }

            $statistics = [
                [
                    'value' => '7,000+',
                    'label' => 'Happy Learners',
                    'icon' => 'img/icon/student.png',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'value' => '800+',
                    'label' => 'Hiring Partners',
                    'icon' => 'img/icon/onboarding.png',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'value' => '110+',
                    'label' => 'Programs Offered',
                    'icon' => 'img/icon/educational-programs.png',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'value' => '90%',
                    'label' => 'Learner Satisfaction',
                    'icon' => 'img/icon/customer-satisfaction.png',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'value' => '15+',
                    'label' => 'Years of Excellence',
                    'icon' => 'img/icon/grade.png',
                    'status' => true,
                    'sort_order' => 5,
                ],
            ];



            foreach ($statistics as $statistic) {
                CommonUniversityStatistic::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'label' => $statistic['label'],
                    ],
                    array_merge(
                        $statistic,
                        ['common_university_id' => $university->id]
                    )
                );
            }

            // Reviews
            $reviews = [
                [
                    'student_name' => 'Priya Sharma',
                    'program' => 'MBA Graduate',
                    'review' => 'The flexibility and industry-aligned curriculum allowed me to transition smoothly from a traditional operations role straight into a strategic planning position at a top fintech firm.',
                    'rating' => 5,
                    'student_image' => 'img/live/review-01.jpg',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'student_name' => 'Rahul Verma',
                    'program' => 'MCA Graduate',
                    'review' => 'The program deep dive into cutting-edge architectures like AI and Cloud Security matched our exact engineering demands. I secured an executive promotion mid-program.',
                    'rating' => 5,
                    'student_image' => 'img/live/review-02.jpg',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'student_name' => 'Arjun Iyer',
                    'program' => 'Data Science Alumnus',
                    'review' => 'The production-ready capstone project was transformative. Building machine learning solutions for real industry data gave me the exact portfolio needed for advanced consulting.',
                    'rating' => 5,
                    'student_image' => 'img/live/review-03.jpg',
                    'status' => 1,
                    'sort_order' => 3,
                ],
            ];

            foreach ($reviews as $review) {
                CommonUniversityReview::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'student_name' => $review['student_name'],
                    ],
                    array_merge(
                        $review,
                        ['common_university_id' => $university->id]
                    )
                );
            }

            // FAQs
            $faqs = [
                [
                    'question' => 'What programs are available through NLD Online?',
                    'answer' => 'NLD Online offers structured pathways including Online MBA, Online MCA, and Data Science-oriented programs.',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'question' => 'Who can pursue an online program?',
                    'answer' => 'Graduates, working professionals, career switchers, and learners seeking flexible higher education can explore suitable programs based on eligibility requirements.',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'question' => 'Are the programs completely online?',
                    'answer' => 'The learning model is designed for online delivery, allowing learners to continue their education without needing to follow a traditional classroom schedule.',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'question' => 'Can working professionals study through NLD Online?',
                    'answer' => 'Yes. The flexible online model is designed to support professionals balancing education with work and other commitments.',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'question' => 'What is the duration of the programs?',
                    'answer' => 'Program duration depends on the selected course and applicable academic structure. The standard postgraduate pathway is generally structured around two years.',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'question' => 'What documents are required for admission?',
                    'answer' => 'Applicants generally need academic qualification documents, identity proof, a recent photograph, address details, and any additional documents applicable to the selected program.',
                    'status' => 1,
                    'sort_order' => 6,
                ],

            ];

            foreach ($faqs as $faq) {
                CommonUniversityFaq::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'question' => $faq['question'],
                    ],
                    array_merge(
                        $faq,
                        ['common_university_id' => $university->id]
                    )
                );
            }
        });
        // NL DALMIA START END HERE 




        // Vivekananda Global University (VGU) Online Start here


        DB::transaction(function () {
            /* START: CLEAR OLD VGU ONLINE DATA */
            $oldUniversity = CommonUniversity::whereIn('slug', ['vgu-online'])->first();
            if ($oldUniversity) {
                $universityId = $oldUniversity->id;
                CommonUniversityProgram::where('common_university_id', $universityId)->delete();
                CommonUniversityRecognition::where('common_university_id', $universityId)->delete();
                CommonUniversitySpecialization::where('common_university_id', $universityId)->delete();
                CommonUniversityAdmissionStep::where('common_university_id', $universityId)->delete();
                CommonUniversityDocument::where('common_university_id', $universityId)->delete();
                CommonUniversityLearningFeature::where('common_university_id', $universityId)->delete();
                CommonUniversityCareerRole::where('common_university_id', $universityId)->delete();
                CommonUniversityStatistic::where('common_university_id', $universityId)->delete();
                CommonUniversityReview::where('common_university_id', $universityId)->delete();
                CommonUniversityFaq::where('common_university_id', $universityId)->delete();
                CommonUniversityBenefit::where('common_university_id', $universityId)->delete();
                $oldUniversity->delete();
            }
            /* END: CLEAR OLD VGU ONLINE DATA */

            // University
            $university = CommonUniversity::updateOrCreate(
                ['slug' => 'vgu-online'],
                [
                    'name' => 'Vivekananda Global University (VGU)',
                    'logo' => 'img/brand/university-10.png',
                    'hero_image' => 'img/campus/new-hd-images/vgu_hd.png',
                    'about_image' => 'img/campus/new-hd-images/vgu_hd.png',
                    'education_type' => 'Online Education',
                    'short_description' => 'Unlock your potential with UGC entitled online degrees designed for career growth, flexible learning, expert guidance, and professional advancement.',
                    'established_year' => '2014',
                    'location' => 'India',
                    'mode' => 'Online Learning',
                    'program_count' => '4+',
                    'about_title' => 'Why VGU Online Stands Out',
                    'about_intro' => 'VGU Online brings together flexible digital learning, career-focused programs, expert guidance, and academic support for modern learners.',
                    'about_content' => <<<'TEXT'
VGU Online is designed for learners who want to advance their careers without putting their professional commitments on hold. The platform combines flexible online education with structured academic learning, expert mentorship, career support, and industry-oriented programs.

The learning experience is designed for working professionals, fresh graduates, entrepreneurs, and learners looking to strengthen their academic and professional capabilities.

Students can explore online programs across management, computer applications, data science, and commerce while benefiting from flexible study options and career-oriented support.
TEXT,
                    'why_title' => 'Why Choose VGU Online?',
                    'why_intro' => 'Build your career through flexible online education, recognized academic pathways, expert mentorship, and practical career support.',
                    'guide_content' => 'Connect with an academic advisor to understand your profile, compare suitable programs, review eligibility, and choose the right online learning pathway.',
                    'seo_title' => 'VGU Online | Online MBA, MCA, Data Science & M.Com Programs',
                    'seo_description' => 'Explore VGU Online degrees including MBA, MCA, Data Science, and M.Com with flexible learning, mentorship, and career-focused support.',
                    'status' => 1,
                    'sort_order' => 1,
                ]
            );

            // Recognitions
            $recognitions = [

                [
                    'title' => 'UGC Entitled',
                    'description' => 'VGU Online Online Learning offers UGC entitled online degree programs.',
                    'logo' => 'img/icon/UGC-approved.png',
                    'status' => true,
                    'sort_order' => 1,
                ],

                [
                    'title' => 'NAAC A++ Grade',
                    'description' => 'VGU Online is accredited with the prestigious NAAC A++ grade.',
                    'logo' => 'img/icon/NAAC-A-grade.png',
                    'status' => true,
                    'sort_order' => 2,
                ],

                [
                    'title' => 'AICTE Approved',
                    'description' => 'VGU Online online programs follow the applicable AICTE approval.',
                    'logo' => 'img/icon/AICTE-approved.png',
                    'status' => true,
                    'sort_order' => 3,
                ],

                [
                    'title' => 'Member of AIU',
                    'description' => 'VGU Online is a member of the Association of Indian Universities.',
                    'logo' => 'img/icon/AIU-member.png',
                    'status' => true,
                    'sort_order' => 4,
                ],

            ];

            foreach ($recognitions as $recognition) {
                CommonUniversityRecognition::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $recognition['title'],
                    ],
                    array_merge($recognition, ['common_university_id' => $university->id])
                );
            }

            // Benefits
            $benefits = [
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/flexible_learning_options.png',
                    'title' => 'Flexible Learning',
                    'description' => 'Study through an online model designed to fit around your professional and personal commitments.',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/career_focused_programs.png',
                    'title' => 'Career Growth',
                    'description' => 'Career-focused programs designed to help learners strengthen professional capabilities and progress toward new opportunities.',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/industry_relevant_curriculum.png',
                    'title' => 'Expert Mentorship',
                    'description' => 'Academic and professional guidance throughout the online learning journey.',
                    'status' => 1,
                    'sort_order' => 3,
                ],
               
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/ongoing_student_support.png',
                    'title' => 'Placement Assistance',
                    'description' => 'Career-oriented support including professional preparation and placement assistance.',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/global_alumni_network.png',
                    'title' => 'Global Alumni Network',
                    'description' => 'Become part of a broader professional learning and alumni ecosystem.',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'icon' => 'img/programs-universities/nmims/why_choose_nmims/industry_relevant_programs.png',
                    'title' => 'Industry-Relevant Programs',
                    'description' => 'Programs designed around current business, technology, analytics, and finance requirements.',
                    'status' => 1,
                    'sort_order' => 6,
                ],
            ];

            foreach ($benefits as $benefit) {
                CommonUniversityBenefit::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $benefit['title'],
                    ],
                    array_merge($benefit, ['common_university_id' => $university->id])
                );
            }

            // Programs
            $programs = [
                [
                    'name' => 'Online MBA',
                    'slug' => 'online-mba',
                    'image' => 'img/programs-universities/nmims/project_management.png',
                    'category' => 'Leadership & Management',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Graduation from a recognized university.',
                    'fee' => 0,
                    'description' => 'Develop strategic thinking, leadership capabilities, business management knowledge, and decision-making skills for modern corporate environments.',
                    'url' => '/study-india/universities-courses',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Online MCA',
                    'slug' => 'online-mca',
                    'image' => 'img/programs-universities/nmims/mca.png',
                    'category' => 'Software Development',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Graduation with the required academic background.',
                    'fee' => 0,
                    'description' => 'Build advanced technical capabilities across software development, application technologies, modern programming, and computer applications.',
                    'url' => '/study-india/universities-courses',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Data Science',
                    'slug' => 'data-science',
                    'image' => 'img/programs-universities/nmims/data_science.png',
                    'category' => 'Analytics & AI',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Graduation from a recognized university.',
                    'fee' => 0,
                    'description' => 'Develop practical capabilities in analytics, artificial intelligence, data interpretation, predictive modelling, and data-driven decision-making.',
                    'url' => '/study-india/universities-courses',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'name' => 'Online M.Com',
                    'slug' => 'online-mcom',
                    'image' => 'img/programs-universities/nmims/bcom.png',
                    'category' => 'Strategic Finance',
                    'level' => 'Postgraduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Graduation from a recognized university.',
                    'fee' => 0,
                    'description' => 'Strengthen financial, accounting, commerce, business, and strategic decision-making capabilities through flexible online learning.',
                    'url' => '/study-india/universities-courses',
                    'status' => 1,
                    'sort_order' => 4,
                ],
            ];

            foreach ($programs as $program) {
                CommonUniversityProgram::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'slug' => $program['slug'],
                    ],
                    array_merge($program, ['common_university_id' => $university->id])
                );
            }

            // Specializations
            $specializations = [
                [
                    'name' => 'Leadership & Management',
                    'description' => 'Business leadership, strategic thinking, management practices, and organizational decision-making.',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Business Administration',
                    'description' => 'Core business administration and management capabilities for modern organizations.',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Software Development',
                    'description' => 'Programming, application development, software engineering, and modern digital technologies.',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'name' => 'Computer Applications',
                    'description' => 'Advanced computing concepts, applications, programming, and technology management.',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'name' => 'Data Analytics',
                    'description' => 'Data interpretation, analytics, predictive modelling, and data-driven decision-making.',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'name' => 'Artificial Intelligence',
                    'description' => 'AI concepts, intelligent systems, automation, and applied machine learning.',
                    'status' => 1,
                    'sort_order' => 6,
                ],
                [
                    'name' => 'Strategic Finance',
                    'description' => 'Financial management, accounting, commerce, and strategic business finance.',
                    'status' => 1,
                    'sort_order' => 7,
                ],
            ];

            foreach ($specializations as $specialization) {
                CommonUniversitySpecialization::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'name' => $specialization['name'],
                    ],
                    array_merge($specialization, ['common_university_id' => $university->id])
                );
            }


            // Learning Features
            $learningFeatures = [
                ['number' => '01', 'title' => 'Flexible Learning', 'description' => 'Learn at your own pace with flexible online and distance learning options designed for students and working professionals.', 'icon' => 'img/icon/book.png', 'status' => true, 'sort_order' => 1],
                ['number' => '02', 'title' => 'Interactive Sessions', 'description' => 'Engage with interactive academic sessions and learning activities designed to make online education more effective.', 'icon' => 'img/icon/interactive-session.png', 'status' => true, 'sort_order' => 2],
                ['number' => '03', 'title' => 'Comprehensive Resources', 'description' => 'Access comprehensive digital study resources and academic materials to support your learning journey.', 'icon' => 'img/icon/resources.png', 'status' => true, 'sort_order' => 3],
                ['number' => '04', 'title' => 'Dedicated Support', 'description' => 'Get access to academic and learner support throughout your online education journey.', 'icon' => 'img/icon/online-support.png', 'status' => true, 'sort_order' => 4],
            ];
            foreach ($learningFeatures as $feature) {
                CommonUniversityLearningFeature::updateOrCreate(['common_university_id' => $university->id, 'title' => $feature['title']], array_merge($feature, ['common_university_id' => $university->id]));
            }

            // Admission Steps
            $admissionSteps = [
                ['title' => 'Register on Admission Portal', 'description' => 'Register on the VGU Online admission portal using your basic personal and contact details.', 'sort_order' => 1, 'status' => true],
                ['title' => 'Select Desired Course', 'description' => 'Choose the online program that best matches your academic background and career goals.', 'sort_order' => 2, 'status' => true],
                ['title' => 'Fill Personal & Academic Details', 'description' => 'Complete the application form with your personal, academic and other required information.', 'sort_order' => 3, 'status' => true],
                ['title' => 'Upload Required Documents', 'description' => 'Upload the required identity, academic and supporting documents in the prescribed format.', 'sort_order' => 4, 'status' => true],
                ['title' => 'Pay Application Fee', 'description' => 'Pay the applicable application or program-related fee through the available payment options.', 'sort_order' => 5, 'status' => true],
                ['title' => 'Submit Application', 'description' => 'Review the information provided and submit the completed application for processing.', 'sort_order' => 6, 'status' => true],
                ['title' => 'Confirm Admission', 'description' => 'Complete the required admission formalities and confirm enrollment after verification.', 'sort_order' => 7, 'status' => true],
            ];
            foreach ($admissionSteps as $step) {
                CommonUniversityAdmissionStep::updateOrCreate(['common_university_id' => $university->id, 'title' => $step['title']], array_merge($step, ['common_university_id' => $university->id]));
            }

            // Documents
            $documents = [
                ['title' => 'Academic Qualification Documents', 'description' => 'Previous qualification certificates, marksheets and academic records required for the selected program.', 'status' => true, 'sort_order' => 1],
                ['title' => 'Identity Proof', 'description' => 'A valid government-issued identity document for applicant verification.', 'status' => true, 'sort_order' => 2],
                ['title' => 'Admission Application Details', 'description' => 'Completed application information and any supporting details requested during admission.', 'status' => true, 'sort_order' => 3],
                ['title' => 'Recent Photograph', 'description' => 'A recent passport-size photograph for the admission application and student records.', 'status' => true, 'sort_order' => 4],
            ];
            foreach ($documents as $document) {
                CommonUniversityDocument::updateOrCreate(['common_university_id' => $university->id, 'title' => $document['title']], array_merge($document, ['common_university_id' => $university->id]));
            }

            // Career Roles
            $careerRoles = [
                [
                    'role' => 'Business Manager',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'role' => 'Product Manager',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'role' => 'Project Manager',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'role' => 'Business Analyst',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'role' => 'Software Developer',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'role' => 'Full Stack Developer',
                    'status' => 1,
                    'sort_order' => 6,
                ],
                [
                    'role' => 'Data Analyst',
                    'status' => 1,
                    'sort_order' => 7,
                ],
                [
                    'role' => 'Data Scientist',
                    'status' => 1,
                    'sort_order' => 8,
                ],
                [
                    'role' => 'AI Professional',
                    'status' => 1,
                    'sort_order' => 9,
                ],
                [
                    'role' => 'Financial Analyst',
                    'status' => 1,
                    'sort_order' => 10,
                ],
                [
                    'role' => 'Finance Manager',
                    'status' => 1,
                    'sort_order' => 11,
                ],
            ];

            foreach ($careerRoles as $careerRole) {
                CommonUniversityCareerRole::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'role' => $careerRole['role'],
                    ],
                    array_merge($careerRole, ['common_university_id' => $university->id])
                );
            }

            // Statistics
            $statistics = [
                [
                    'value' => '8,000+',
                    'label' => 'Happy Learners',
                    'icon' => 'img/icon/student.png',
                    'status' => true,
                    'sort_order' => 1,
                ],
                [
                    'value' => '600+',
                    'label' => 'Hiring Partners',
                    'icon' => 'img/icon/onboarding.png',
                    'status' => true,
                    'sort_order' => 2,
                ],
                [
                    'value' => '130+',
                    'label' => 'Programs Offered',
                    'icon' => 'img/icon/educational-programs.png',
                    'status' => true,
                    'sort_order' => 3,
                ],
                [
                    'value' => '96%',
                    'label' => 'Learner Satisfaction',
                    'icon' => 'img/icon/customer-satisfaction.png',
                    'status' => true,
                    'sort_order' => 4,
                ],
                [
                    'value' => '10+',
                    'label' => 'Years of Excellence',
                    'icon' => 'img/icon/grade.png',
                    'status' => true,
                    'sort_order' => 5,
                ],
            ];

            foreach ($statistics as $statistic) {
                CommonUniversityStatistic::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'label' => $statistic['label'],
                    ],
                    array_merge($statistic, ['common_university_id' => $university->id])
                );
            }

            // Reviews
            $reviews = [
                [
                    'student_name' => 'Arjun Mehta',
                    'program' => 'MBA Graduate',
                    'review' => 'The MBA program provided me with the strategic thinking skills needed to move from a senior developer role to a product management position.',
                    'rating' => 5,
                    'student_image' => 'img/live/review-01.jpg',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'student_name' => 'Sarah Williams',
                    'program' => 'MCA Graduate',
                    'review' => 'The flexibility of VGU Online allowed me to pursue my MCA while working full-time. The curriculum is incredibly relevant to modern software engineering.',
                    'rating' => 5,
                    'student_image' => 'img/live/review-02.jpg',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'student_name' => 'Priya Sharma',
                    'program' => 'Marketing Associate',
                    'review' => 'The career support was the highlight for me. They helped me polish my resume and connected me with top recruiters. I landed a job before graduation!',
                    'rating' => 5,
                    'student_image' => 'img/live/review-03.jpg',
                    'status' => 1,
                    'sort_order' => 3,
                ],
            ];

            foreach ($reviews as $review) {
                CommonUniversityReview::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'student_name' => $review['student_name'],
                    ],
                    array_merge($review, ['common_university_id' => $university->id])
                );
            }

            // FAQs
            $faqs = [
                [
                    'question' => 'What programs are available through VGU Online?',
                    'answer' => 'VGU Online provides online learning pathways including MBA, MCA, Data Science, and M.Com programs.',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'question' => 'Who can pursue VGU Online programs?',
                    'answer' => 'Graduates, working professionals, fresh graduates, entrepreneurs, and eligible learners looking to advance their careers can explore suitable programs.',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'question' => 'Are VGU Online programs flexible?',
                    'answer' => 'Yes. The online learning model is designed to provide flexibility for learners balancing education with work and other responsibilities.',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'question' => 'Can working professionals pursue an online MBA?',
                    'answer' => 'Yes. The flexible learning format allows working professionals to continue their education while managing their existing professional commitments.',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'question' => 'What is the duration of the online programs?',
                    'answer' => 'The standard postgraduate programs are generally structured around two years, subject to the applicable academic structure.',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'question' => 'What documents are required for admission?',
                    'answer' => 'Applicants generally need academic qualification documents, identity proof, a recent photograph, address details, and other applicable supporting documents.',
                    'status' => 1,
                    'sort_order' => 6,
                ],
                
            ];

            foreach ($faqs as $faq) {
                CommonUniversityFaq::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'question' => $faq['question'],
                    ],
                    array_merge($faq, ['common_university_id' => $university->id])
                );
            }
        });
        // Vivekananda Global University (VGU) Online End here


        // GLA university Start Here

        DB::transaction(function () {
            /* START: CLEAR OLD GLA ONLINE DATA */
            $oldUniversity = CommonUniversity::whereIn('slug', ['gla-online'])->first();

            if ($oldUniversity) {
                $universityId = $oldUniversity->id;
                CommonUniversityProgram::where('common_university_id', $universityId)->delete();
                CommonUniversityRecognition::where('common_university_id', $universityId)->delete();
                CommonUniversitySpecialization::where('common_university_id', $universityId)->delete();
                CommonUniversityAdmissionStep::where('common_university_id', $universityId)->delete();
                CommonUniversityDocument::where('common_university_id', $universityId)->delete();
                CommonUniversityLearningFeature::where('common_university_id', $universityId)->delete();
                CommonUniversityCareerRole::where('common_university_id', $universityId)->delete();
                CommonUniversityStatistic::where('common_university_id', $universityId)->delete();
                CommonUniversityReview::where('common_university_id', $universityId)->delete();
                CommonUniversityFaq::where('common_university_id', $universityId)->delete();
                CommonUniversityBenefit::where('common_university_id', $universityId)->delete();
                $oldUniversity->delete();
            }
            /* END: CLEAR OLD GLA ONLINE DATA */

            // GLA Online University
            $university = CommonUniversity::updateOrCreate(
                ['slug' => 'gla-online'],
                [
                    'name' => 'GLA University',
                    'logo' => 'img/brand/gla-university_logo.png',
                    'hero_image' => 'img/campus/new-hd-images/gla_hd.png',
                    'about_image' => 'img/campus/new-hd-images/gla_hd.png',
                    'education_type' => 'Online Education',
                    'short_description' => 'Industry-focused online learning designed around real-world technology, engineering, design, and digital skills.',
                    'established_year' => null,
                    'location' => 'India',
                    'mode' => 'Online Learning',
                    'program_count' => '4+',
                    'about_title' => 'Engineered for Real-World Impact',
                    'about_intro' => 'Learn through production-grade projects, interactive labs, modern development practices, and direct mentorship from engineers and digital builders.',
                    'about_content' => <<<'TEXT'
GLA Online focuses on practical digital learning designed around the demands of modern technology and engineering environments.

The learning experience moves beyond generic slide-based education and emphasizes production-ready coding, modern UI/UX practices, scalable systems, cloud infrastructure, database performance, and portfolio development.

Students work through immersive learning paths designed to help them build practical technical capabilities and prepare for real-world digital opportunities.
TEXT,
                    'why_title' => 'Why Choose GLA Online?',
                    'why_intro' => 'Build practical skills through project-based learning, industry-vetted curriculum, production environments, and career-focused technical development.',
                    'guide_content' => 'GLA Online provides intensive technical learning tracks supported by structured roadmaps, practical projects, portfolio development, code reviews, and career-oriented guidance.',
                    'seo_title' => 'GLA Online | Industry-Focused Online Technical Learning',
                    'seo_description' => 'Explore GLA Online technical learning tracks focused on full-stack engineering, cloud systems, database performance, UI/UX engineering, and real-world digital skills.',
                    'status' => 1,
                    'sort_order' => 1,
                ]
            );

            // Recognitions
            $recognitions = [

                [
                    'title' => 'UGC Entitled',
                    'description' => 'GLA Online Online Learning offers UGC entitled online degree programs.',
                    'logo' => 'img/icon/UGC-approved.png',
                    'status' => true,
                    'sort_order' => 1,
                ],

                [
                    'title' => 'NAAC A++ Grade',
                    'description' => 'GLA Online is accredited with the prestigious NAAC A++ grade.',
                    'logo' => 'img/icon/NAAC-A-grade.png',
                    'status' => true,
                    'sort_order' => 2,
                ],

                [
                    'title' => 'AICTE Approved',
                    'description' => 'GLA Online online programs follow the applicable AICTE approval.',
                    'logo' => 'img/icon/AICTE-approved.png',
                    'status' => true,
                    'sort_order' => 3,
                ],

                [
                    'title' => 'Member of AIU',
                    'description' => 'GLA Online is a member of the Association of Indian Universities.',
                    'logo' => 'img/icon/AIU-member.png',
                    'status' => true,
                    'sort_order' => 4,
                ],

            ];

            foreach ($recognitions as $recognition) {
                CommonUniversityRecognition::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $recognition['title'],
                    ],
                    $recognition
                );
            }

            // Benefits
            $benefits = [
                [
                    'icon' => 'img/campus/master-business-01.jpg',
                    'title' => 'Production-Ready Coding',
                    'description' => 'Build structured and optimized code, real APIs, migrations, and scalable systems.',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'icon' => 'img/campus/master-business.jpg',
                    'title' => 'Modern UI/UX Focus',
                    'description' => 'Learn responsive design, modern styling, interactive behaviors, Bento grids, and component animations.',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'icon' => 'img/campus/hiring-partners.jpg',
                    'title' => 'Placement Architecture',
                    'description' => 'Strengthen your portfolio, code quality, resume, and technical recruitment readiness.',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'icon' => 'img/campus/industry-relevant-curriculum.jpg',
                    'title' => 'Industry-Vetted Curriculum',
                    'description' => 'Follow a curriculum designed around modern engineering and digital industry requirements.',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'icon' => 'img/campus/integrated-programs03.jpg',
                    'title' => 'Interactive Labs',
                    'description' => 'Apply technical concepts through hands-on environments and production-oriented projects.',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'icon' => 'img/campus/dedicated-support.jpg',
                    'title' => 'Career-Focused Development',
                    'description' => 'Prepare for digital career opportunities through portfolio and recruitment-focused learning.',
                    'status' => 1,
                    'sort_order' => 6,
                ],
            ];

            foreach ($benefits as $benefit) {
                CommonUniversityBenefit::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $benefit['title'],
                    ],
                    $benefit
                );
            }

            // Programs
            $programs = [
                [
                    'name' => 'Advanced Full-Stack Engineering Track',
                    'slug' => 'advanced-full-stack-engineering',
                    'image' => 'img/programs-universities/nmims/full-stack.png',
                    'category' => 'Engineering',
                    'level' => 'Advanced',
                    'mode' => 'Online',
                    'duration' => '6 Months',
                    'eligibility' => 'Suitable for learners and professionals interested in full-stack development.',
                    'fee' => 0,
                    'description' => 'Build production-ready applications through MVC frameworks, API development, scalable architecture, and practical engineering projects.',
                    'url' => null,
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Cloud Systems & Infrastructure Automation',
                    'slug' => 'cloud-systems-infrastructure-automation',
                    'image' => 'img/programs-universities/nmims/cloud_systems.png',
                    'category' => 'Cloud & DevOps',
                    'level' => 'Advanced',
                    'mode' => 'Online',
                    'duration' => '4 Months',
                    'eligibility' => 'Suitable for learners interested in cloud infrastructure, automation, and DevOps practices.',
                    'fee' => 0,
                    'description' => 'Develop practical knowledge of cloud systems, infrastructure automation, CI/CD pipelines, and modern deployment environments.',
                    'url' => null,
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Database Systems & High-Scale Performance',
                    'slug' => 'database-systems-high-scale-performance',
                    'image' => 'img/programs-universities/nmims/database_systems.png',
                    'category' => 'Database & Performance',
                    'level' => 'Advanced',
                    'mode' => 'Online',
                    'duration' => '4 Months',
                    'eligibility' => 'Suitable for learners interested in database architecture, optimization, and scalable systems.',
                    'fee' => 0,
                    'description' => 'Learn database architecture, query scaling, caching strategies, and performance optimization for high-scale digital systems.',
                    'url' => null,
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'name' => 'Interface Architecture & Component Systems',
                    'slug' => 'interface-architecture-component-systems',
                    'image' => 'img/programs-universities/nmims/interface_architecture.png',
                    'category' => 'UI/UX Engineering',
                    'level' => 'Advanced',
                    'mode' => 'Online',
                    'duration' => '3 Months',
                    'eligibility' => 'Suitable for learners interested in modern interface development and component-based design systems.',
                    'fee' => 0,
                    'description' => 'Develop modern interface architecture skills covering responsive layouts, Bento structures, component systems, styling, and interactive experiences.',
                    'url' => null,
                    'status' => 1,
                    'sort_order' => 4,
                ],
            ];

            foreach ($programs as $program) {
                CommonUniversityProgram::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'slug' => $program['slug'],
                    ],
                    $program
                );
            }

            // Specializations
            $specializations = [
                [
                    'name' => 'Full-Stack Development',
                    'description' => 'Production-ready web development using modern frameworks, APIs, and scalable application architecture.',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Cloud & DevOps',
                    'description' => 'Cloud systems, infrastructure automation, CI/CD pipelines, and modern deployment workflows.',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Database Engineering',
                    'description' => 'Database architecture, query optimization, caching, and high-scale performance.',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'name' => 'UI/UX Engineering',
                    'description' => 'Modern interface architecture, responsive design, component systems, and interactive experiences.',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'name' => 'API Development',
                    'description' => 'Design and implementation of structured, scalable, production-ready APIs.',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'name' => 'Modern Web Architecture',
                    'description' => 'Scalable systems, component-based development, responsive layouts, and modern digital architecture.',
                    'status' => 1,
                    'sort_order' => 6,
                ],
            ];

            foreach ($specializations as $specialization) {
                CommonUniversitySpecialization::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'name' => $specialization['name'],
                    ],
                    $specialization
                );
            }

            // Learning Features
            $learningFeatures = [
                ['number' => '01', 'title' => 'Flexible Learning', 'description' => 'Learn at your own pace with flexible online and distance learning options designed for students and working professionals.', 'icon' => 'img/icon/book.png', 'status' => true, 'sort_order' => 1],
                ['number' => '02', 'title' => 'Interactive Sessions', 'description' => 'Engage with interactive academic sessions and learning activities designed to make online education more effective.', 'icon' => 'img/icon/interactive-session.png', 'status' => true, 'sort_order' => 2],
                ['number' => '03', 'title' => 'Comprehensive Resources', 'description' => 'Access comprehensive digital study resources and academic materials to support your learning journey.', 'icon' => 'img/icon/resources.png', 'status' => true, 'sort_order' => 3],
                ['number' => '04', 'title' => 'Dedicated Support', 'description' => 'Get access to academic and learner support throughout your online education journey.', 'icon' => 'img/icon/online-support.png', 'status' => true, 'sort_order' => 4],
            ];
            foreach ($learningFeatures as $feature) {
                CommonUniversityLearningFeature::updateOrCreate(
                    ['common_university_id' => $university->id, 'title' => $feature['title']],
                    array_merge($feature, ['common_university_id' => $university->id])
                );
            }

            // Admission Steps
            $admissionSteps = [
                ['title' => 'Register on Admission Portal', 'description' => 'Register on the GLA Online admission portal using your basic personal and contact details.', 'sort_order' => 1, 'status' => true],
                ['title' => 'Select Desired Course', 'description' => 'Choose the learning track that best matches your technical interests and career goals.', 'sort_order' => 2, 'status' => true],
                ['title' => 'Fill Personal & Academic Details', 'description' => 'Complete the application form with your personal, academic and other required information.', 'sort_order' => 3, 'status' => true],
                ['title' => 'Upload Required Documents', 'description' => 'Upload the required identity, academic and supporting documents in the prescribed format.', 'sort_order' => 4, 'status' => true],
                ['title' => 'Pay Application Fee', 'description' => 'Pay the applicable application or program-related fee through the available payment options.', 'sort_order' => 5, 'status' => true],
                ['title' => 'Submit Application', 'description' => 'Review the information provided and submit the completed application for processing.', 'sort_order' => 6, 'status' => true],
                ['title' => 'Confirm Admission', 'description' => 'Complete the required admission formalities and confirm enrollment after verification.', 'sort_order' => 7, 'status' => true],
            ];
            foreach ($admissionSteps as $step) {
                CommonUniversityAdmissionStep::updateOrCreate(
                    ['common_university_id' => $university->id, 'title' => $step['title']],
                    array_merge($step, ['common_university_id' => $university->id])
                );
            }

            // Documents
            $documents = [
                ['title' => 'Academic Qualification Documents', 'description' => 'Previous qualification certificates, marksheets and academic records required for the selected program.', 'status' => true, 'sort_order' => 1],
                ['title' => 'Identity Proof', 'description' => 'A valid government-issued identity document for applicant verification.', 'status' => true, 'sort_order' => 2],
                ['title' => 'Admission Application Details', 'description' => 'Completed application information and any supporting details requested during admission.', 'status' => true, 'sort_order' => 3],
                ['title' => 'Recent Photograph', 'description' => 'A recent passport-size photograph for the admission application and student records.', 'status' => true, 'sort_order' => 4],
            ];
            foreach ($documents as $document) {
                CommonUniversityDocument::updateOrCreate(
                    ['common_university_id' => $university->id, 'title' => $document['title']],
                    array_merge($document, ['common_university_id' => $university->id])
                );
            }

            // Career Roles
            $careerRoles = [
                [
                    'role' => 'Full-Stack Developer',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'role' => 'Software Engineer',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'role' => 'Cloud Engineer',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'role' => 'DevOps Engineer',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'role' => 'Database Engineer',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'role' => 'Backend Developer',
                    'status' => 1,
                    'sort_order' => 6,
                ],
                [
                    'role' => 'Frontend Developer',
                    'status' => 1,
                    'sort_order' => 7,
                ],
                [
                    'role' => 'UI/UX Engineer',
                    'status' => 1,
                    'sort_order' => 8,
                ],
                [
                    'role' => 'Software Architect',
                    'status' => 1,
                    'sort_order' => 9,
                ],
                [
                    'role' => 'Technical Consultant',
                    'status' => 1,
                    'sort_order' => 10,
                ],
            ];

            foreach ($careerRoles as $careerRole) {
                CommonUniversityCareerRole::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'role' => $careerRole['role'],
                    ],
                    $careerRole
                );
            }

            // Statistics
            $statistics = [
                ['value' => '5,000+', 'label' => 'Happy Learners', 'icon' => 'img/icon/student.png', 'status' => true, 'sort_order' => 1],
                ['value' => '250+', 'label' => 'Hiring Partners', 'icon' => 'img/icon/onboarding.png', 'status' => true, 'sort_order' => 2],
                ['value' => '110+', 'label' => 'Programs Offered', 'icon' => 'img/icon/educational-programs.png', 'status' => true, 'sort_order' => 3],
                ['value' => '92%', 'label' => 'Learner Satisfaction', 'icon' => 'img/icon/customer-satisfaction.png', 'status' => true, 'sort_order' => 4],
                ['value' => '17+', 'label' => 'Years of Excellence', 'icon' => 'img/icon/grade.png', 'status' => true, 'sort_order' => 5],
            ];
            foreach ($statistics as $statistic) {
                CommonUniversityStatistic::updateOrCreate(
                    ['common_university_id' => $university->id, 'label' => $statistic['label']],
                    array_merge($statistic, ['common_university_id' => $university->id])
                );
            }

            // Reviews
            $reviews = [
                ['student_name' => 'Rohan Mehta', 'program' => 'MBA (Marketing)', 'review' => 'The flexible learning format helped me continue my professional career while pursuing my MBA. The learning resources and academic support made the overall experience convenient and structured.', 'rating' => 5.0, 'student_image' => 'img/live/review-01.jpg', 'status' => true, 'sort_order' => 1],
                ['student_name' => 'Priya Deshmukh', 'program' => 'Executive MBA (WX)', 'review' => 'The program offered the flexibility I needed as a working professional. The course structure and learning experience helped me manage my studies alongside my professional responsibilities.', 'rating' => 5.0, 'student_image' => 'img/live/review-03.jpg', 'status' => true, 'sort_order' => 2],
                ['student_name' => 'Ankit Verma', 'program' => 'BBA Graduate', 'review' => 'The online learning experience gave me the flexibility to continue my education while building my professional skills. The program structure was convenient and easy to follow.', 'rating' => 5.0, 'student_image' => 'img/live/review-02.jpg', 'status' => true, 'sort_order' => 3],
            ];
            foreach ($reviews as $review) {
                CommonUniversityReview::updateOrCreate(
                    ['common_university_id' => $university->id, 'student_name' => $review['student_name']],
                    array_merge($review, ['common_university_id' => $university->id])
                );
            }

            // FAQs
            $faqs = [
                [
                    'question' => 'What type of learning does GLA Online provide?',
                    'answer' => 'GLA Online focuses on practical, industry-oriented digital learning through projects, interactive labs, technical roadmaps, and mentorship.',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'question' => 'Is the learning project-based?',
                    'answer' => 'Yes. The page specifically highlights 100% project-based learning with production-oriented technical work.',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'question' => 'What technical tracks are available?',
                    'answer' => 'The page features Full-Stack Engineering, Cloud Systems & Infrastructure Automation, Database Systems & High-Scale Performance, and Interface Architecture & Component Systems.',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'question' => 'How long are the programs?',
                    'answer' => 'The listed tracks range from 3 months to 6 months depending on the specialization.',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'question' => 'Does the curriculum include cloud and DevOps?',
                    'answer' => 'Yes. The Cloud Systems & Infrastructure Automation track covers cloud systems, infrastructure automation, CI/CD pipelines, and related systems.',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'question' => 'Does the curriculum cover UI/UX?',
                    'answer' => 'Yes. The Interface Architecture & Component Systems track focuses on modern interfaces, component systems, Bento layouts, styling, and interactive experiences.',
                    'status' => 1,
                    'sort_order' => 6,
                ],
                [
                    'question' => 'Is career preparation included?',
                    'answer' => 'Yes. The page highlights portfolio assessments, code critiques, resume optimization, and access to technology recruitment funnels.',
                    'status' => 1,
                    'sort_order' => 7,
                ],
                [
                    'question' => 'How does the technical roadmap work?',
                    'answer' => 'Students progress through Technical Intake, Curriculum Sync, Production Labs, and Portfolio Launch.',
                    'status' => 1,
                    'sort_order' => 8,
                ],
            ];

            foreach ($faqs as $faq) {
                CommonUniversityFaq::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'question' => $faq['question'],
                    ],
                    $faq
                );
            }
        });
        // GLA university End Here


        // Massachusetts Global Start Here 


        DB::transaction(function () {
            /* START: CLEAR OLD UMASS ONLINE DATA */
            $oldUniversity = CommonUniversity::whereIn('slug', ['umass-onlinee', 'umass-online'])->first();
            if ($oldUniversity) {
                $universityId = $oldUniversity->id;
                CommonUniversityProgram::where('common_university_id', $universityId)->delete();
                CommonUniversityRecognition::where('common_university_id', $universityId)->delete();
                CommonUniversitySpecialization::where('common_university_id', $universityId)->delete();
                CommonUniversityAdmissionStep::where('common_university_id', $universityId)->delete();
                CommonUniversityDocument::where('common_university_id', $universityId)->delete();
                CommonUniversityLearningFeature::where('common_university_id', $universityId)->delete();
                CommonUniversityCareerRole::where('common_university_id', $universityId)->delete();
                CommonUniversityStatistic::where('common_university_id', $universityId)->delete();
                CommonUniversityReview::where('common_university_id', $universityId)->delete();
                CommonUniversityFaq::where('common_university_id', $universityId)->delete();
                CommonUniversityBenefit::where('common_university_id', $universityId)->delete();
                $oldUniversity->delete();
            }
            /* END: CLEAR OLD UMASS ONLINE DATA */

            // umass-online University
            $university = CommonUniversity::updateOrCreate(
                ['slug' => 'umass-online'],
                [
                    'name' => 'University of Massachusetts Global',
                    'logo' => 'img/brand/university-of-massachusetts.png',
                    'hero_image' => 'img/campus/new-hd-images/umaas_hd.png',
                    'about_image' => 'img/campus/new-hd-images/umaas_hd.png',
                    'education_type' => 'Online Education',
                    'short_description' => 'Premium online degree programs designed around flexible learning, industry-focused curriculum, corporate career growth, and modern professional skills.',
                    'established_year' => null,
                    'location' => 'India',
                    'mode' => 'Online Learning',
                    'program_count' => '3+',
                    'about_title' => 'The UMASS Online Distinction',
                    'about_intro' => 'Earn premium, industry-vetted university degrees completely online through a flexible learning ecosystem designed for working professionals and career-focused learners.',
                    'about_content' => <<<'TEXT'
UMASS Online provides a flexible digital learning experience built around modern enterprise requirements and professional career development.

The learning model combines asynchronous video learning, live interactive webinars, industry-oriented case studies, practical assignments, structured assessments, and continuous capability tracking.

Students can pursue specialized degree pathways while continuing their professional commitments and developing skills aligned with contemporary corporate environments.
TEXT,
                    'why_title' => 'Why Choose UMASS Online?',
                    'why_intro' => 'Build career-ready capabilities through UGC-entitled online education, industry-focused programs, executive faculty, and dedicated career acceleration support.',
                    'guide_content' => 'UMASS Online combines flexible digital education with practical learning, corporate-oriented curriculum, career guidance, technical development, and structured professional support.',
                    'seo_title' => 'UMASS Online | Online Degree Programs & Career-Focused Learning',
                    'seo_description' => 'Explore UMASS Online programs in Data Science, Cloud Computing, and Digital Marketing with flexible online learning and career-focused support.',
                    'status' => 1,
                    'sort_order' => 1,
                ]
            );

            // Recognitions
            $recognitions = [

                [
                    'title' => 'UGC Entitled',
                    'description' => 'UMASS Online Online Learning offers UGC entitled online degree programs.',
                    'logo' => 'img/icon/UGC-approved.png',
                    'status' => true,
                    'sort_order' => 1,
                ],

                [
                    'title' => 'NAAC A++ Grade',
                    'description' => 'UMASS Online is accredited with the prestigious NAAC A++ grade.',
                    'logo' => 'img/icon/NAAC-A-grade.png',
                    'status' => true,
                    'sort_order' => 2,
                ],

                [
                    'title' => 'AICTE Approved',
                    'description' => 'UMASS Online online programs follow the applicable AICTE approval.',
                    'logo' => 'img/icon/AICTE-approved.png',
                    'status' => true,
                    'sort_order' => 3,
                ],

                [
                    'title' => 'Member of AIU',
                    'description' => 'UMASS Online is a member of the Association of Indian Universities.',
                    'logo' => 'img/icon/AIU-member.png',
                    'status' => true,
                    'sort_order' => 4,
                ],

            ];

            foreach ($recognitions as $recognition) {
                CommonUniversityRecognition::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $recognition['title'],
                    ],
                    $recognition
                );
            }

            // Benefits
            $benefits = [
                
                [
                    'icon' => 'img/campus/master-business.jpg',
                    'title' => 'End-to-End Career Acceleration',
                    'description' => 'Get support through resume reviews, portfolio grooming, mock panels, and recruitment access.',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'icon' => 'img/campus/industry-relevant-curriculum.jpg',
                    'title' => 'Executive Corporate Faculty',
                    'description' => 'Learn through industry-oriented case studies and guidance from experienced professionals and academic faculty.',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'icon' => 'img/campus/masters-program.jpg',
                    'title' => 'Asynchronous Video Learning',
                    'description' => 'Access structured video learning and technical study material according to your schedule.',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'icon' => 'img/campus/integrated-programs03.jpg',
                    'title' => 'Live Interactive Webinars',
                    'description' => 'Connect with experts and faculty through live interactive sessions.',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'icon' => 'img/campus/master-business-03.jpg',
                    'title' => 'Continuous Skill Assessment',
                    'description' => 'Track your capabilities through practical assignments, structured tests, and industry-oriented activities.',
                    'status' => 1,
                    'sort_order' => 5,
                ],
            ];

            foreach ($benefits as $benefit) {
                CommonUniversityBenefit::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $benefit['title'],
                    ],
                    $benefit
                );
            }

            // Programs
            $programs = [
                [
                    'name' => 'MBA in Data Science',
                    'slug' => 'mba-data-science',
                    'image' => 'img/programs-universities/nmims/data_science.png',
                    'category' => 'Data Science',
                    'level' => 'Post-Graduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Suitable for graduates and professionals seeking advanced business and data-driven decision-making skills.',
                    'fee' => 0,
                    'description' => 'Develop expertise in predictive modeling, big data, analytics, and data-driven business decision-making.',
                    'url' => null,
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'MCA in Cloud Computing',
                    'slug' => 'mca-cloud-computing',
                    'image' => 'img/programs-universities/nmims/cloud_systems.png',
                    'category' => 'Cloud Computing',
                    'level' => 'Post-Graduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Suitable for graduates and technology-focused learners interested in cloud computing and systems automation.',
                    'fee' => 0,
                    'description' => 'Build advanced cloud computing capabilities covering AWS, Azure, infrastructure, and system automation.',
                    'url' => null,
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'BBA in Digital Marketing',
                    'slug' => 'bba-digital-marketing',
                    'image' => 'img/programs-universities/nmims/digital_marketing_certificate.png',
                    'category' => 'Digital Marketing',
                    'level' => 'Under-Graduate',
                    'mode' => 'Online',
                    'duration' => '3 Years',
                    'eligibility' => 'Suitable for learners interested in business, marketing, digital platforms, and performance-driven growth.',
                    'fee' => 0,
                    'description' => 'Develop digital marketing skills covering performance metrics, SEO automation, campaign management, and scalable growth strategies.',
                    'url' => null,
                    'status' => 1,
                    'sort_order' => 3,
                ],
            ];

            foreach ($programs as $program) {
                CommonUniversityProgram::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'slug' => $program['slug'],
                    ],
                    $program
                );
            }

            // Specializations
            $specializations = [
                [
                    'name' => 'Data Science',
                    'description' => 'Predictive modeling, big data, analytics, and data-driven decision-making.',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Cloud Computing',
                    'description' => 'Cloud infrastructure, AWS, Azure, system automation, and modern cloud technologies.',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Digital Marketing',
                    'description' => 'Performance marketing, SEO automation, campaign management, metrics, and scalable digital growth.',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'name' => 'Predictive Analytics',
                    'description' => 'Data analysis and predictive modeling for enterprise decision-making.',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'name' => 'Enterprise Systems',
                    'description' => 'Modern enterprise systems, architecture, infrastructure, and operational technologies.',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'name' => 'Performance Marketing',
                    'description' => 'Digital performance metrics, SEO automation, campaign optimization, and growth strategies.',
                    'status' => 1,
                    'sort_order' => 6,
                ],
            ];

            foreach ($specializations as $specialization) {
                CommonUniversitySpecialization::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'name' => $specialization['name'],
                    ],
                    $specialization
                );
            }

            // Learning Features
            $learningFeatures = [
                ['number' => '01', 'title' => 'Flexible Learning', 'description' => 'Learn at your own pace with flexible online and distance learning options designed for students and working professionals.', 'icon' => 'img/icon/book.png', 'status' => true, 'sort_order' => 1],
                ['number' => '02', 'title' => 'Interactive Sessions', 'description' => 'Engage with interactive academic sessions and learning activities designed to make online education more effective.', 'icon' => 'img/icon/interactive-session.png', 'status' => true, 'sort_order' => 2],
                ['number' => '03', 'title' => 'Comprehensive Resources', 'description' => 'Access comprehensive digital study resources and academic materials to support your learning journey.', 'icon' => 'img/icon/resources.png', 'status' => true, 'sort_order' => 3],
                ['number' => '04', 'title' => 'Dedicated Support', 'description' => 'Get access to academic and learner support throughout your online education journey.', 'icon' => 'img/icon/online-support.png', 'status' => true, 'sort_order' => 4],
            ];
            foreach ($learningFeatures as $feature) {
                CommonUniversityLearningFeature::updateOrCreate(
                    ['common_university_id' => $university->id, 'title' => $feature['title']],
                    array_merge($feature, ['common_university_id' => $university->id])
                );
            }

            // Admission Steps
            $admissionSteps = [
                ['title' => 'Register on Admission Portal', 'description' => 'Register on the UMASS Online admission portal using your basic personal and contact details.', 'sort_order' => 1, 'status' => true],
                ['title' => 'Select Desired Course', 'description' => 'Choose the online program that best matches your academic background and career goals.', 'sort_order' => 2, 'status' => true],
                ['title' => 'Fill Personal & Academic Details', 'description' => 'Complete the application form with your personal, academic and other required information.', 'sort_order' => 3, 'status' => true],
                ['title' => 'Upload Required Documents', 'description' => 'Upload the required identity, academic and supporting documents in the prescribed format.', 'sort_order' => 4, 'status' => true],
                ['title' => 'Pay Application Fee', 'description' => 'Pay the applicable application or program-related fee through the available payment options.', 'sort_order' => 5, 'status' => true],
                ['title' => 'Submit Application', 'description' => 'Review the information provided and submit the completed application for processing.', 'sort_order' => 6, 'status' => true],
                ['title' => 'Confirm Admission', 'description' => 'Complete the required admission formalities and confirm enrollment after verification.', 'sort_order' => 7, 'status' => true],
            ];
            foreach ($admissionSteps as $step) {
                CommonUniversityAdmissionStep::updateOrCreate(
                    ['common_university_id' => $university->id, 'title' => $step['title']],
                    array_merge($step, ['common_university_id' => $university->id])
                );
            }

            // Documents
            $documents = [
                ['title' => 'Academic Qualification Documents', 'description' => 'Previous qualification certificates, marksheets and academic records required for the selected program.', 'status' => true, 'sort_order' => 1],
                ['title' => 'Identity Proof', 'description' => 'A valid government-issued identity document for applicant verification.', 'status' => true, 'sort_order' => 2],
                ['title' => 'Admission Application Details', 'description' => 'Completed application information and any supporting details requested during admission.', 'status' => true, 'sort_order' => 3],
                ['title' => 'Recent Photograph', 'description' => 'A recent passport-size photograph for the admission application and student records.', 'status' => true, 'sort_order' => 4],
            ];
            foreach ($documents as $document) {
                CommonUniversityDocument::updateOrCreate(
                    ['common_university_id' => $university->id, 'title' => $document['title']],
                    array_merge($document, ['common_university_id' => $university->id])
                );
            }

            // Career Roles
            $careerRoles = [
                [
                    'role' => 'Data Analyst',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'role' => 'Data Scientist',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'role' => 'Business Analyst',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'role' => 'Cloud Engineer',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'role' => 'Cloud Architect',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'role' => 'DevOps Engineer',
                    'status' => 1,
                    'sort_order' => 6,
                ],
                [
                    'role' => 'Digital Marketing Specialist',
                    'status' => 1,
                    'sort_order' => 7,
                ],
                [
                    'role' => 'Performance Marketing Manager',
                    'status' => 1,
                    'sort_order' => 8,
                ],
                [
                    'role' => 'SEO Specialist',
                    'status' => 1,
                    'sort_order' => 9,
                ],
                [
                    'role' => 'Growth Manager',
                    'status' => 1,
                    'sort_order' => 10,
                ],
            ];

            foreach ($careerRoles as $careerRole) {
                CommonUniversityCareerRole::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'role' => $careerRole['role'],
                    ],
                    $careerRole
                );
            }

            // Statistics
            $statistics = [
                ['value' => '13,000+', 'label' => 'Happy Learners', 'icon' => 'img/icon/student.png', 'status' => true, 'sort_order' => 1],
                ['value' => '350+', 'label' => 'Hiring Partners', 'icon' => 'img/icon/onboarding.png', 'status' => true, 'sort_order' => 2],
                ['value' => '120+', 'label' => 'Programs Offered', 'icon' => 'img/icon/educational-programs.png', 'status' => true, 'sort_order' => 3],
                ['value' => '93%', 'label' => 'Learner Satisfaction', 'icon' => 'img/icon/customer-satisfaction.png', 'status' => true, 'sort_order' => 4],
                ['value' => '12+', 'label' => 'Years of Excellence', 'icon' => 'img/icon/grade.png', 'status' => true, 'sort_order' => 5],
            ];

            foreach ($statistics as $statistic) {
                CommonUniversityStatistic::updateOrCreate(
                    ['common_university_id' => $university->id, 'label' => $statistic['label']],
                    array_merge($statistic, ['common_university_id' => $university->id])
                );
            }

            // Reviews
            $reviews = [
                ['student_name' => 'Rohan Mehta', 'program' => 'MBA (Marketing)', 'review' => 'The flexible learning format helped me continue my professional career while pursuing my MBA. The learning resources and academic support made the overall experience convenient and structured.', 'rating' => 5.0, 'student_image' => 'img/live/review-01.jpg', 'status' => true, 'sort_order' => 1],
                ['student_name' => 'Priya Deshmukh', 'program' => 'Executive MBA (WX)', 'review' => 'The program offered the flexibility I needed as a working professional. The course structure and learning experience helped me manage my studies alongside my professional responsibilities.', 'rating' => 5.0, 'student_image' => 'img/live/review-03.jpg', 'status' => true, 'sort_order' => 2],
                ['student_name' => 'Ankit Verma', 'program' => 'BBA Graduate', 'review' => 'The online learning experience gave me the flexibility to continue my education while building my professional skills. The program structure was convenient and easy to follow.', 'rating' => 5.0, 'student_image' => 'img/live/review-02.jpg', 'status' => true, 'sort_order' => 3],
            ];

            foreach ($reviews as $review) {
                CommonUniversityReview::updateOrCreate(
                    ['common_university_id' => $university->id, 'student_name' => $review['student_name']],
                    array_merge($review, ['common_university_id' => $university->id])
                );
            }

            // FAQs
            $faqs = [
                [
                    'question' => 'What is UMASS Online?',
                    'answer' => 'UMASS Online is presented as an online education platform offering flexible, industry-focused degree programs designed for professional career growth.',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'question' => 'What programs are available?',
                    'answer' => 'The page currently highlights an MBA in Data Science, MCA in Cloud Computing, and BBA in Digital Marketing.',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'question' => 'What is the duration of the MBA in Data Science?',
                    'answer' => 'The MBA in Data Science is listed as a 2-year post-graduate program.',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'question' => 'What is the duration of the MCA in Cloud Computing?',
                    'answer' => 'The MCA in Cloud Computing is listed as a 2-year post-graduate program.',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'question' => 'What is the duration of the BBA in Digital Marketing?',
                    'answer' => 'The BBA in Digital Marketing is listed as a 3-year undergraduate program.',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'question' => 'Is UMASS Online learning flexible?',
                    'answer' => 'Yes. The page emphasizes flexible online learning designed to accommodate working professionals and career-focused learners.',
                    'status' => 1,
                    'sort_order' => 6,
                ],
            ];

            // Remove existing FAQs to ensure only the 6 FAQs above remain.
            CommonUniversityFaq::where('common_university_id', $university->id)->delete();

            foreach ($faqs as $faq) {
                CommonUniversityFaq::create(array_merge(
                    $faq,
                    ['common_university_id' => $university->id]
                ));
            }
        });
        // Massachusetts Global End Here 



        // Bennett University Online Start Here 


        DB::transaction(function () {
            /* START: CLEAR OLD BENNETT UNIVERSITY ONLINE DATA */
            $oldUniversity = CommonUniversity::whereIn('slug', ['bennett-university-online'])->first();
            if ($oldUniversity) {
                $universityId = $oldUniversity->id;
                CommonUniversityProgram::where('common_university_id', $universityId)->delete();
                CommonUniversityRecognition::where('common_university_id', $universityId)->delete();
                CommonUniversitySpecialization::where('common_university_id', $universityId)->delete();
                CommonUniversityAdmissionStep::where('common_university_id', $universityId)->delete();
                CommonUniversityDocument::where('common_university_id', $universityId)->delete();
                CommonUniversityLearningFeature::where('common_university_id', $universityId)->delete();
                CommonUniversityCareerRole::where('common_university_id', $universityId)->delete();
                CommonUniversityStatistic::where('common_university_id', $universityId)->delete();
                CommonUniversityReview::where('common_university_id', $universityId)->delete();
                CommonUniversityFaq::where('common_university_id', $universityId)->delete();
                CommonUniversityBenefit::where('common_university_id', $universityId)->delete();
                $oldUniversity->delete();
            }
            /* END: CLEAR OLD BENNETT UNIVERSITY ONLINE DATA */

            // Bennett University
            $university = CommonUniversity::updateOrCreate(
                ['slug' => 'bennett-university-online'],
                [
                    'name' => 'Bennett University',
                    'logo' => 'img/brand/bennett-university.png',
                    'hero_image' => 'img/campus/bennett-university.jpg',
                    'about_image' => 'img/campus/bennett-university.jpg',
                    'education_type' => 'Online Education',
                    'short_description' => 'Enroll in UGC-approved Bennett University Online programs and earn a recognized online degree in MBA, MCA, or Data Science. Flexible weekend classes, expert faculty, and placement-focused support help working professionals grow fast.',
                    'established_year' => null,
                    'location' => 'India',
                    'mode' => 'Online Learning',
                    'program_count' => '3+',
                    'about_title' => 'Bennett University Online',
                    'about_intro' => 'Advance your career with flexible, industry-focused online MBA, MCA, and Data Science degree programs designed for working professionals, career switchers, and fresh graduates.',
                    'about_content' => <<<'TEXT'
Bennett University Online offers flexible, industry-focused online education designed for working professionals, career switchers, and fresh graduates. The programs combine academic learning with practical skills, expert faculty guidance, and career-oriented support.

The online learning experience is designed around flexible weekend classes, recorded sessions, interactive live sessions, modern LMS access, academic mentoring, and placement-focused support to help learners progress while managing professional commitments.
TEXT,
                    'why_title' => 'Why Choose Bennett University Online?',
                    'why_intro' => 'Build your career through UGC-approved online degrees, industry-aligned curriculum, experienced faculty, global networking, flexible learning, and dedicated academic and placement support.',
                    'guide_content' => 'Explore Bennett University Online programs based on your academic background, professional experience, and career goals. Admissions counselors can help identify the most suitable MBA, MCA, or Data Science pathway.',
                    'seo_title' => 'Bennett University Online MBA, MCA & Data Science Programs',
                    'seo_description' => 'Explore Bennett University Online MBA, MCA, and Data Science programs with flexible learning, expert faculty, placement support, and career-focused online education.',
                    'status' => 1,
                    'sort_order' => 1,
                ]
            );

            // Recognitions
            $recognitions = [

                [
                    'title' => 'UGC Entitled',
                    'description' => 'Bennett University Online Online Learning offers UGC entitled online degree programs.',
                    'logo' => 'img/icon/UGC-approved.png',
                    'status' => true,
                    'sort_order' => 1,
                ],

                [
                    'title' => 'NAAC A++ Grade',
                    'description' => 'Bennett University Online is accredited with the prestigious NAAC A++ grade.',
                    'logo' => 'img/icon/NAAC-A-grade.png',
                    'status' => true,
                    'sort_order' => 2,
                ],

                [
                    'title' => 'AICTE Approved',
                    'description' => 'Bennett University Online online programs follow the applicable AICTE approval.',
                    'logo' => 'img/icon/AICTE-approved.png',
                    'status' => true,
                    'sort_order' => 3,
                ],

                [
                    'title' => 'Member of AIU',
                    'description' => 'Bennett University Online is a member of the Association of Indian Universities.',
                    'logo' => 'img/icon/AIU-member.png',
                    'status' => true,
                    'sort_order' => 4,
                ],

            ];

            foreach ($recognitions as $recognition) {
                CommonUniversityRecognition::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $recognition['title'],
                    ],
                    $recognition
                );
            }

            // Benefits
            $benefits = [
               
                [
                    'icon' => 'img/campus/integrated-programs02.jpg',
                    'title' => 'Placement Support for Online Learners',
                    'description' => 'Access resume coaching, mock interviews, career events, and placement-focused support designed for online students.',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'icon' => 'img/campus/executive.jpg',
                    'title' => 'Dedicated Academic Mentors',
                    'description' => 'Receive personal guidance from admission through graduation for your online degree journey.',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'icon' => 'img/campus/flexible-learning.jpg',
                    'title' => 'Flexible Online Learning',
                    'description' => 'Study through interactive live sessions, recorded classes, and a modern LMS platform according to your schedule.',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'icon' => 'img/campus/industry-relevant-curriculum.jpg',
                    'title' => 'Industry-Aligned Curriculum',
                    'description' => 'Learn through course content built for today’s digital economy and future-ready online careers.',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'icon' => 'img/campus/global-recognition.jpg',
                    'title' => 'Global Online Networking',
                    'description' => 'Join Bennett University Online alumni and corporate leaders across technology, business, and analytics.',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'icon' => 'img/campus/comprehensive-support.jpg',
                    'title' => 'Career Acceleration',
                    'description' => 'Fast-track your promotion or career switch with Bennett University Online MBA, MCA, and Data Science programs.',
                    'status' => 1,
                    'sort_order' => 6,
                ],
                [
                    'icon' => 'img/campus/certificate-programs.jpg',
                    'title' => 'Elite Online Faculty',
                    'description' => 'Learn from experienced faculty and industry leaders who deliver practical remote learning sessions.',
                    'status' => 1,
                    'sort_order' => 7,
                ],
            ];

            foreach ($benefits as $benefit) {
                CommonUniversityBenefit::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'title' => $benefit['title'],
                    ],
                    array_merge($benefit, [
                        'common_university_id' => $university->id,
                    ])
                );
            }

            // Programs
            $programs = [
                [
                    'name' => 'Bennett University Online MBA',
                    'slug' => 'bennett-university-online-mba',
                    'image' => 'img/programs-universities/nmims/mba_executive_in_business_analytics.png',
                    'category' => 'Strategic Management',
                    'level' => 'Post-Graduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Graduation from a recognized university or equivalent qualification.',
                    'fee' => 0,
                    'description' => 'Master global business leadership, strategic marketing, and digital transformation in a top-ranked online MBA program.',
                    'url' => null,
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Bennett University Online MCA',
                    'slug' => 'bennett-university-online-mca',
                    'image' => 'img/programs-universities/nmims/mca.png',
                    'category' => 'Software Systems',
                    'level' => 'Post-Graduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Graduation from a recognized university or equivalent qualification.',
                    'fee' => 0,
                    'description' => 'Build expertise in cloud computing, full-stack development, and cybersecurity through a flexible online MCA degree.',
                    'url' => null,
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Bennett University Online Data Science',
                    'slug' => 'bennett-university-online-data-science',
                    'image' => 'img/programs-universities/nmims/data_science.png',
                    'category' => 'Advanced Analytics',
                    'level' => 'Post-Graduate',
                    'mode' => 'Online',
                    'duration' => '2 Years',
                    'eligibility' => 'Graduation from a recognized university or equivalent qualification.',
                    'fee' => 0,
                    'description' => 'Leverage machine learning, AI analytics, and big data pipelines in a career-ready online data science curriculum.',
                    'url' => null,
                    'status' => 1,
                    'sort_order' => 3,
                ],
            ];

            foreach ($programs as $program) {
                CommonUniversityProgram::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'slug' => $program['slug'],
                    ],
                    array_merge($program, [
                        'common_university_id' => $university->id,
                    ])
                );
            }

            // Specializations
            $specializations = [
                [
                    'name' => 'Strategic Management',
                    'description' => 'Global business leadership, strategic decision-making, business transformation, and management practices.',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Strategic Marketing',
                    'description' => 'Modern marketing strategies, digital transformation, customer engagement, and business growth.',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Digital Transformation',
                    'description' => 'Digital business transformation, technology adoption, innovation, and modern enterprise strategies.',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'name' => 'Cloud Computing',
                    'description' => 'Cloud technologies, infrastructure, cloud-based application development, and modern computing environments.',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'name' => 'Full-Stack Development',
                    'description' => 'Frontend and backend development, modern application architecture, and full-stack software engineering.',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'name' => 'Cybersecurity',
                    'description' => 'Modern cybersecurity concepts, secure systems, threat awareness, and digital security practices.',
                    'status' => 1,
                    'sort_order' => 6,
                ],
                [
                    'name' => 'Machine Learning',
                    'description' => 'Machine learning models, predictive analytics, intelligent systems, and data-driven decision-making.',
                    'status' => 1,
                    'sort_order' => 7,
                ],
                [
                    'name' => 'AI Analytics',
                    'description' => 'Artificial intelligence analytics, data interpretation, automation, and advanced analytical techniques.',
                    'status' => 1,
                    'sort_order' => 8,
                ],
                [
                    'name' => 'Big Data Analytics',
                    'description' => 'Big data pipelines, advanced analytics, large-scale data processing, and enterprise data insights.',
                    'status' => 1,
                    'sort_order' => 9,
                ],
            ];

            foreach ($specializations as $specialization) {
                CommonUniversitySpecialization::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'name' => $specialization['name'],
                    ],
                    array_merge($specialization, [
                        'common_university_id' => $university->id,
                    ])
                );
            }

            // Learning Features
            $learningFeatures = [
                ['number' => '01', 'title' => 'Flexible Learning', 'description' => 'Learn at your own pace with flexible online and distance learning options designed for students and working professionals.', 'icon' => 'img/icon/book.png', 'status' => true, 'sort_order' => 1],
                ['number' => '02', 'title' => 'Interactive Sessions', 'description' => 'Engage with interactive academic sessions and learning activities designed to make online education more effective.', 'icon' => 'img/icon/interactive-session.png', 'status' => true, 'sort_order' => 2],
                ['number' => '03', 'title' => 'Comprehensive Resources', 'description' => 'Access comprehensive digital study resources and academic materials to support your learning journey.', 'icon' => 'img/icon/resources.png', 'status' => true, 'sort_order' => 3],
                ['number' => '04', 'title' => 'Dedicated Support', 'description' => 'Get access to academic and learner support throughout your online education journey.', 'icon' => 'img/icon/online-support.png', 'status' => true, 'sort_order' => 4],
            ];
            foreach ($learningFeatures as $feature) {
                CommonUniversityLearningFeature::updateOrCreate(['common_university_id' => $university->id, 'title' => $feature['title']], array_merge($feature, ['common_university_id' => $university->id]));
            }

            // Admission Steps
            $admissionSteps = [
                ['title' => 'Register on Admission Portal', 'description' => 'Register on the Bennett University Online admission portal using your basic personal and contact details.', 'sort_order' => 1, 'status' => true],
                ['title' => 'Select Desired Course', 'description' => 'Choose the online program that best matches your academic background and career goals.', 'sort_order' => 2, 'status' => true],
                ['title' => 'Fill Personal & Academic Details', 'description' => 'Complete the application form with your personal, academic and other required information.', 'sort_order' => 3, 'status' => true],
                ['title' => 'Upload Required Documents', 'description' => 'Upload the required identity, academic and supporting documents in the prescribed format.', 'sort_order' => 4, 'status' => true],
                ['title' => 'Pay Application Fee', 'description' => 'Pay the applicable application or program-related fee through the available payment options.', 'sort_order' => 5, 'status' => true],
                ['title' => 'Submit Application', 'description' => 'Review the information provided and submit the completed application for processing.', 'sort_order' => 6, 'status' => true],
                ['title' => 'Confirm Admission', 'description' => 'Complete the required admission formalities and confirm enrollment after verification.', 'sort_order' => 7, 'status' => true],
            ];
            foreach ($admissionSteps as $step) {
                CommonUniversityAdmissionStep::updateOrCreate(['common_university_id' => $university->id, 'title' => $step['title']], array_merge($step, ['common_university_id' => $university->id]));
            }

            // Documents
            $documents = [
                ['title' => 'Academic Qualification Documents', 'description' => 'Previous qualification certificates, marksheets and academic records required for the selected program.', 'status' => true, 'sort_order' => 1],
                ['title' => 'Identity Proof', 'description' => 'A valid government-issued identity document for applicant verification.', 'status' => true, 'sort_order' => 2],
                ['title' => 'Admission Application Details', 'description' => 'Completed application information and any supporting details requested during admission.', 'status' => true, 'sort_order' => 3],
                ['title' => 'Recent Photograph', 'description' => 'A recent passport-size photograph for the admission application and student records.', 'status' => true, 'sort_order' => 4],
            ];
            foreach ($documents as $document) {
                CommonUniversityDocument::updateOrCreate(['common_university_id' => $university->id, 'title' => $document['title']], array_merge($document, ['common_university_id' => $university->id]));
            }

            // Career Roles
            $careerRoles = [
                [
                    'role' => 'Business Manager',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'role' => 'Product Manager',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'role' => 'Digital Strategy Manager',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'role' => 'Software Developer',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'role' => 'Full-Stack Developer',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'role' => 'Cloud Engineer',
                    'status' => 1,
                    'sort_order' => 6,
                ],
                [
                    'role' => 'Cybersecurity Analyst',
                    'status' => 1,
                    'sort_order' => 7,
                ],
                [
                    'role' => 'Data Analyst',
                    'status' => 1,
                    'sort_order' => 8,
                ],
                [
                    'role' => 'Data Scientist',
                    'status' => 1,
                    'sort_order' => 9,
                ],
                [
                    'role' => 'AI & Analytics Specialist',
                    'status' => 1,
                    'sort_order' => 10,
                ],
            ];

            foreach ($careerRoles as $careerRole) {
                CommonUniversityCareerRole::updateOrCreate(
                    [
                        'common_university_id' => $university->id,
                        'role' => $careerRole['role'],
                    ],
                    array_merge($careerRole, [
                        'common_university_id' => $university->id,
                    ])
                );
            }

            // Statistics
            $statistics = [
                ['value' => '85,00+', 'label' => 'Happy Learners', 'icon' => 'img/icon/student.png', 'status' => true, 'sort_order' => 1],
                ['value' => '480+', 'label' => 'Hiring Partners', 'icon' => 'img/icon/onboarding.png', 'status' => true, 'sort_order' => 2],
                ['value' => '105+', 'label' => 'Programs Offered', 'icon' => 'img/icon/educational-programs.png', 'status' => true, 'sort_order' => 3],
                ['value' => '90%', 'label' => 'Learner Satisfaction', 'icon' => 'img/icon/customer-satisfaction.png', 'status' => true, 'sort_order' => 4],
                ['value' => '30+', 'label' => 'Years of Excellence', 'icon' => 'img/icon/grade.png', 'status' => true, 'sort_order' => 5],
            ];
            foreach ($statistics as $statistic) {
                CommonUniversityStatistic::updateOrCreate(['common_university_id' => $university->id, 'label' => $statistic['label']], array_merge($statistic, ['common_university_id' => $university->id]));
            }

            // Reviews
            $reviews = [
                ['student_name' => 'Rohan Mehta', 'program' => 'MBA (Marketing)', 'review' => 'The flexible learning format helped me continue my professional career while pursuing my MBA. The learning resources and academic support made the overall experience convenient and structured.', 'rating' => 5.0, 'student_image' => 'img/live/review-01.jpg', 'status' => true, 'sort_order' => 1],
                ['student_name' => 'Priya Deshmukh', 'program' => 'Executive MBA (WX)', 'review' => 'The program offered the flexibility I needed as a working professional. The course structure and learning experience helped me manage my studies alongside my professional responsibilities.', 'rating' => 5.0, 'student_image' => 'img/live/review-03.jpg', 'status' => true, 'sort_order' => 2],
                ['student_name' => 'Ankit Verma', 'program' => 'BBA Graduate', 'review' => 'The online learning experience gave me the flexibility to continue my education while building my professional skills. The program structure was convenient and easy to follow.', 'rating' => 5.0, 'student_image' => 'img/live/review-02.jpg', 'status' => true, 'sort_order' => 3],
            ];
            foreach ($reviews as $review) {
                CommonUniversityReview::updateOrCreate(['common_university_id' => $university->id, 'student_name' => $review['student_name']], array_merge($review, ['common_university_id' => $university->id]));
            }

            // FAQs
            $faqs = [
                [
                    'question' => 'What programs are available at Bennett University Online?',
                    'answer' => 'The page highlights Bennett University Online MBA, MCA, and Data Science degree programs.',
                    'status' => 1,
                    'sort_order' => 1,
                ],
                [
                    'question' => 'Who can benefit from Bennett University Online programs?',
                    'answer' => 'The programs are designed for working professionals, career switchers, and fresh graduates seeking flexible online degree pathways.',
                    'status' => 1,
                    'sort_order' => 2,
                ],
                [
                    'question' => 'What is the duration of the Bennett University Online MBA?',
                    'answer' => 'The online MBA is presented as a 2-year post-graduate program.',
                    'status' => 1,
                    'sort_order' => 3,
                ],
                [
                    'question' => 'What is the duration of the Bennett University Online MCA?',
                    'answer' => 'The online MCA is presented as a 2-year post-graduate program.',
                    'status' => 1,
                    'sort_order' => 4,
                ],
                [
                    'question' => 'What is the duration of the Bennett University Online Data Science program?',
                    'answer' => 'The Data Science program is presented as a 2-year post-graduate online program.',
                    'status' => 1,
                    'sort_order' => 5,
                ],
                [
                    'question' => 'Is Bennett University Online learning flexible?',
                    'answer' => 'Yes. The page highlights flexible weekend classes, interactive live sessions, recorded classes, and a modern LMS platform.',
                    'status' => 1,
                    'sort_order' => 6,
                ],

            ];

            CommonUniversityFaq::where('common_university_id', $university->id)->delete();
            foreach ($faqs as $faq) {
                CommonUniversityFaq::create(array_merge($faq, ['common_university_id' => $university->id]));
            }
        });


        // Bennett University Online End Here 

    }
}
