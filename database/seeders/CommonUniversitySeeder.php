<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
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
        /*
        |--------------------------------------------------------------------------
        | NMIMS University
        |--------------------------------------------------------------------------
        */

        $university = CommonUniversity::updateOrCreate(
            ['slug' => 'nmims'],
            [
                'name' => 'NMIMS',

                'logo' => 'img/brand/brand-logos/nmims-logo2.png',

                'hero_image' => 'img/campus/legacy-excellence.jpg',

                'about_image' => 'img/campus/legacy-excellence.jpg',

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


        /*
        |--------------------------------------------------------------------------
        | Programs
        |--------------------------------------------------------------------------
        */

        $programs = [

            [
                'name' => 'BBA',
                'slug' => 'bba',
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

        $recognitions = [
            [
                'title' => 'UGC Category 1',
                'description' => 'NMIMS is recognized under the UGC framework and offers recognized online and distance education programs through its Centre for Distance and Online Education.',
                'logo' => 'img/icon/UGC-approved.png',
                'status' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'NAAC A+ Accredited',
                'description' => 'NMIMS has received an A+ accreditation from NAAC, reflecting its established academic standards and institutional quality.',
                'logo' => 'img/icon/NAAC-A-grade.png',
                'status' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'UGC-DEB Recognized',
                'description' => 'Eligible online and distance learning programs are offered under the applicable UGC-DEB framework.',
                'logo' => 'img/icon/UGC-approved.png',
                'status' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'AICTE Approved',
                'description' => 'Applicable programs follow the relevant AICTE recognition and approval requirements.',
                'logo' => 'img/icon/AICTE-approved.png',
                'status' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Member of AIU',
                'description' => 'NMIMS is associated with the Association of Indian Universities and its academic ecosystem.',
                'logo' => 'img/icon/AIU-member.png',
                'status' => true,
                'sort_order' => 5,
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

        $admissionSteps = [
            [
                'title' => 'Register on Admission Portal',
                'description' => 'Register on the applicable NMIMS admission portal using your basic personal and contact details.',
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


        $documents = [
            [
                'title' => 'Passport Size Photograph',
                'description' => 'A recent passport-size photograph as required for the admission application.',
                'status' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Aadhaar / PAN / Passport',
                'description' => 'A valid government-issued identity document for applicant verification.',
                'status' => true,
                'sort_order' => 2,
            ],
            [
                'title' => '10th & 12th Marksheets',
                'description' => 'Academic marksheets or certificates required for verification of qualifying education.',
                'status' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Graduation Documents',
                'description' => 'Graduation marksheets, degree certificate or other applicable qualification documents.',
                'status' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Work Experience Certificate (If Required)',
                'description' => 'Work experience proof where required for the selected program or admission category.',
                'status' => true,
                'sort_order' => 5,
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
                'icon' => 'img/icon/exceptional.png',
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
            [
                'question' => 'How do I apply for NMIMS online courses admission?',
                'answer' => 'Applicants can register through the applicable admission process, select their desired program, complete the application form, upload the required documents, pay the applicable fee and submit the application for further processing.',
                'status' => true,
                'sort_order' => 7,
            ],
            [
                'question' => 'What is the fee for NMIMS CDOE programs?',
                'answer' => 'Program fees vary according to the selected course and applicable admission cycle. Students should verify the latest fee structure for their chosen program before completing admission.',
                'status' => true,
                'sort_order' => 8,
            ],
            [
                'question' => 'How long does it take to complete an NMIMS online MBA?',
                'answer' => 'The standard duration of an online MBA program is generally 2 years, subject to the applicable program structure, academic requirements and university regulations.',
                'status' => true,
                'sort_order' => 9,
            ],
            [
                'question' => 'Is a degree from NMIMS CDOE valid for government jobs and higher studies?',
                'answer' => 'The validity and acceptance of a qualification depends on the applicable recognition framework, program and the requirements of the employer or higher education institution. Students should verify the current recognition status and eligibility requirements for their intended purpose.',
                'status' => true,
                'sort_order' => 10,
            ],
            [
                'question' => 'What is the best NMIMS online course for someone starting their career?',
                'answer' => 'Students starting their careers can consider programs such as BBA, B.Com or other suitable undergraduate options based on their interests and academic background. The right choice should align with the student’s preferred career field.',
                'status' => true,
                'sort_order' => 11,
            ],
            [
                'question' => 'Does NMIMS CDOE offer placement support for distance learners?',
                'answer' => 'NMIMS CDOE provides career-oriented support and learning opportunities, while placement assistance and career services can depend on the applicable program and university offerings. Students should confirm the current placement support available for their selected program.',
                'status' => true,
                'sort_order' => 12,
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

        $benefits = [
            [
                'icon' => 'img/icon/verified.png',
                'title' => 'UGC Entitled Online Degree Programs',
                'description' => 'Access eligible online degree programs offered under the applicable UGC recognition framework.',
                'status' => true,
                'sort_order' => 1,
            ],
            [
                'icon' => 'img/icon/NAAC-A-grade.png',
                'title' => 'NAAC A+ Accredited University',
                'description' => 'Study through an institution with an established academic reputation and NAAC A+ accreditation.',
                'status' => true,
                'sort_order' => 2,
            ],
            [
                'icon' => 'img/icon/educational-programs.png',
                'title' => 'Industry Relevant Curriculum',
                'description' => 'Programs are designed around practical knowledge and skills relevant to modern professional environments.',
                'status' => true,
                'sort_order' => 3,
            ],
            [
                'icon' => 'img/icon/book.png',
                'title' => 'Experienced Faculty From Top Institutes',
                'description' => 'Learn through structured academic content and guidance from experienced faculty and subject experts.',
                'status' => true,
                'sort_order' => 4,
            ],
            [
                'icon' => 'img/icon/career.png',
                'title' => 'Placement and Career Support',
                'description' => 'Access career-oriented guidance and support designed to help learners plan their professional growth.',
                'status' => true,
                'sort_order' => 5,
            ],
            [
                'icon' => 'img/icon/online-support.png',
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
    }
}
