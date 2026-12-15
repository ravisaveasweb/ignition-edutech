<?php

namespace Database\Seeders;

use App\Models\RecognitionAuthority;
use App\Models\RecognitionDocument;
use App\Models\RecognitionUniversity;
use App\Models\UniversityRecognition;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UniversityRecognitionSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            /* DELETE PREVIOUS DATA */
            UniversityRecognition::query()->delete();
            RecognitionUniversity::query()->delete();

            /* UNIVERSITY DATA */
            $universities = [
                [
                    'name' => 'NMIMS CDOE',
                    'slug' => 'nmims',
                    'logo' => 'img/brand/brand-logos/nmims-logo.png',
                    'location' => 'Mumbai, Maharashtra',
                    'education_type' => 'Distance and Online Education',
                    'mode' => 'Online and Distance Learning',
                    'short_description' => 'Explore academic opportunities at NMIMS CDOE. Discover online degree programs designed for students and working professionals who want to advance their education while balancing personal and professional lives.',
                ],
                [
                    'name' => 'Vellore Institute Of Technology',
                    'slug' => 'vit-online',
                    'logo' => 'img/brand/university-07.png',
                    'location' => 'Vellore, Tamil Nadu',
                    'education_type' => 'Online Education',
                    'mode' => 'Online Learning',
                    'short_description' => 'Established in 2019, VIT Online Learning (VITOL) is the digital education initiative of Vellore Institute of Technology, delivering UGC approved online degree courses and certificate programs with flexibility, accessibility and academic excellence.',
                ],
                [
                    'name' => 'Amity University Online',
                    'slug' => 'amity-online',
                    'logo' => 'img/brand/university-02.png',
                    'location' => 'Noida, Uttar Pradesh',
                    'education_type' => 'UG Courses and PG Programs',
                    'mode' => 'Online Learning',
                    'short_description' => 'Amity University Online offers UGC-entitled undergraduate and postgraduate degree programs designed for students, working professionals and career changers seeking flexible online education.',
                ],
                [
                    'name' => 'Manipal Online',
                    'slug' => 'manipal-online-course',
                    'logo' => 'img/brand/university-04.png',
                    'location' => null,
                    'education_type' => 'Online Education',
                    'mode' => 'Online Learning',
                    'short_description' => 'Explore UGC-entitled online programs from the Manipal ecosystem with flexible schedules, academic support, and counselling-led guidance designed for working professionals, graduates, and career switchers.',
                ],
                [
                    'name' => 'Sikkim Manipal University',
                    'slug' => 'sikkim-manipal-university-online',
                    'logo' => 'img/brand/university-04.png',
                    'location' => null,
                    'education_type' => 'Online Education',
                    'mode' => 'Online Learning',
                    'short_description' => 'Gain a UGC-entitled, industry-recognized higher education with flexible delivery. Sikkim Manipal University provides trusted online degrees tailored for career continuity, professional growth, and structured academic progression.',
                ],
                [
                    'name' => 'Dr. D.Y. Patil Vidyapeeth',
                    'slug' => 'dpu-col',
                    'logo' => 'img/brand/university-03.png',
                    'location' => 'Pune, Maharashtra',
                    'education_type' => 'Online Education',
                    'mode' => 'Online Learning',
                    'short_description' => 'Dr. D.Y. Patil Vidyapeeth Centre for Online Learning offers a career-focused online learning environment designed for professionals and learners seeking academic progression, flexibility, and industry-relevant skills.',
                ],
                [
                    'name' => 'Jain Online',
                    'slug' => 'jain-university',
                    'logo' => 'img/brand/university03.jpg',
                    'location' => 'Bengaluru, Karnataka',
                    'education_type' => 'Education',
                    'mode' => 'Online Learning',
                    'short_description' => 'JAIN Online delivers UGC-entitled, NAAC A++ accredited higher education with flexible digital learning, career-focused specializations, and industry-oriented programs for working professionals.',
                ],
                [
                    'name' => 'N.L Dalmia Online',
                    'slug' => 'nld-online',
                    'logo' => 'img/brand/nl-dalmia.png',
                    'location' => 'India',
                    'education_type' => 'Education',
                    'mode' => 'Online Learning',
                    'short_description' => 'Master next-generation competencies with university degrees built for ambitious digital-era careers.',
                ],
                [
                    'name' => 'Vivekananda Global University (VGU)',
                    'slug' => 'vgu-online',
                    'logo' => 'img/brand/university-10.png',
                    'location' => 'India',
                    'education_type' => 'Online Education',
                    'mode' => 'Regular Learning',
                    'short_description' => 'Unlock your potential with UGC entitled online degrees designed for career growth, flexible learning, expert guidance, and professional advancement.',
                ],
                [
                    'name' => 'GLA University',
                    'slug' => 'gla-online',
                    'logo' => 'img/brand/gla-university_logo.png',
                    'location' => 'India',
                    'education_type' => 'Online Education',
                    'mode' => 'Online Learning',
                    'short_description' => 'Industry-focused online learning designed around real-world technology, engineering, design, and digital skills.',
                ],
                [
                    'name' => 'Bennett University',
                    'slug' => 'bennett-university-online',
                    'logo' => 'img/brand/bennett-university.png',
                    'location' => 'India',
                    'education_type' => 'Online Education',
                    'mode' => 'Online Learning',
                    'short_description' => 'Enroll in UGC-approved Bennett University Online programs and earn a recognized online degree in MBA, MCA, or Data Science. Flexible weekend classes, expert faculty, and placement-focused support help working professionals grow fast.',
                ],
            ];

            /* RECOGNITION TYPES */
            $recognitionTypes = [
                [
                    'title' => 'UGC Entitled',
                    'authority' => 'ugc',
                    'logo' => 'img/icon/UGC-approved.png',
                    'verification_url' => 'https://www.ugc.gov.in/',
                    'sort_order' => 1,
                ],
                [
                    'title' => 'NAAC A++ Grade',
                    'authority' => 'naac',
                    'logo' => 'img/icon/NAAC-A-grade.png',
                    'verification_url' => 'https://www.naac.gov.in/',
                    'sort_order' => 2,
                ],
                [
                    'title' => 'AICTE Approved',
                    'authority' => 'aicte',
                    'logo' => 'img/icon/AICTE-approved.png',
                    'verification_url' => 'https://www.aicte-india.org/',
                    'sort_order' => 3,
                ],
                [
                    'title' => 'Member of AIU',
                    'authority' => 'aiu',
                    'logo' => 'img/icon/AIU-member.png',
                    'verification_url' => 'https://www.aiu.ac.in/',
                    'sort_order' => 4,
                ],
            ];


            /* INSERT UNIVERSITIES AND RECOGNITIONS */
            foreach ($universities as $index => $data) {

                $university = RecognitionUniversity::create(
                    array_merge($data, [
                        'status' => true,
                        'sort_order' => $index + 1,
                    ])
                );

                foreach ($recognitionTypes as $type) {

                    $authority = RecognitionAuthority::where(
                        'slug',
                        $type['authority']
                    )->firstOrFail();

                    $authority->update([
                        'logo' => $type['logo'],
                    ]);

                    $recognition = UniversityRecognition::create([
                        'recognition_university_id' => $university->id,
                        'recognition_authority_id' => $authority->id,
                        'title' => $type['title'],
                        'description' => $type['title'] . ' — listed in the existing university source data. Confirm current institutional, programme and academic-session applicability.',
                        'verification_url' => $type['verification_url'],
                        'verification_status' => 'Approved',
                        'status' => true,
                        'sort_order' => $type['sort_order'],
                    ]);

                    /* OPTIONAL DOCUMENT DATA */
                    $documents = [];

                    foreach ($documents as $documentIndex => $document) {
                        RecognitionDocument::create(
                            array_merge($document, [
                                'university_recognition_id' => $recognition->id,
                                'status' => true,
                                'sort_order' => $documentIndex + 1,
                            ])
                        );
                    }
                }
            }
        });
    }
}
