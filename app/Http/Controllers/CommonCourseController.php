<?php

namespace App\Http\Controllers;

use App\Models\CommonCourse;
use Illuminate\Http\Request;
use App\Models\ApplicationMasterData;


class CommonCourseController extends Controller
{

    public function index(Request $request)
    {
        $courses = CommonCourse::query()
            ->where('status', true)
            ->with('details')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $applicationCourses = ApplicationMasterData::where('type', 'course')
            ->where('status', 1)
            ->orderBy('name')
            ->pluck('name');

        $courseCategories = CommonCourse::query()
            ->where('status', true)
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('ignition-courses.index', compact(
            'courses',
            'courseCategories',
            'applicationCourses'
        ));
    }

    /**
     * Display an individual course.
     */
    public function show($slug)
    {
        $courseModel = CommonCourse::query()
            ->where('slug', $slug)
            ->where('status', true)
            ->with([
                'details',
                'universities' => function ($query) {
                    $query->where('status', true)
                        ->orderBy('sort_order')
                        ->orderBy('university_name');
                },
                'contents' => function ($query) {
                    $query->where('status', true)
                        ->orderBy('sort_order')
                        ->orderBy('id');
                },
            ])
            ->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | Course Information
        |--------------------------------------------------------------------------
        */

        $course = [
            'id' => $courseModel->id,
            'name' => $courseModel->name,
            'short_name' => $courseModel->short_name,
            'full_form' => $courseModel->full_form ?: $courseModel->name,
            'slug' => $courseModel->slug,
            'description' => $courseModel->description,
            'overview' => $courseModel->overview,
            'image' => $courseModel->image,
            'duration' => $courseModel->duration,
            'level' => $courseModel->level,
            'stream' => $courseModel->category,
            'category' => $courseModel->category,
            'mode' => $courseModel->mode,
            'eligibility' => $courseModel->details?->eligibility
                ?? 'Eligibility requirements may vary by university.',
        ];

        /*
        |--------------------------------------------------------------------------
        | Course Contents
        |--------------------------------------------------------------------------
        */

        $contents = $courseModel->contents;

        /*
        |--------------------------------------------------------------------------
        | Specializations
        |--------------------------------------------------------------------------
        */

        $specializations = $contents
            ->where('content_type', 'specialization')
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->title,
                    'description' => $item->description,
                    'icon' => $item->icon,
                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Career Opportunities
        |--------------------------------------------------------------------------
        */

        $careers = $contents
            ->where('content_type', 'career')
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->title,
                    'description' => $item->description,
                    'icon' => $item->icon,
                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Admission Process
        |--------------------------------------------------------------------------
        */

        $admissionSteps = $contents
            ->where('content_type', 'admission_step')
            ->map(function ($item) {
                $data = $item->content_data ?? [];

                return [
                    'id' => $item->id,
                    'label' => $data['label'] ?? $item->subtitle ?? '',
                    'title' => $item->title,
                    'description' => $item->description,
                    'tasks' => $data['tasks'] ?? [],
                    'outcome' => $data['outcome'] ?? '',
                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Syllabus
        |--------------------------------------------------------------------------
        */

        $syllabusSubjects = $contents
            ->where('content_type', 'syllabus')
            ->map(function ($item) {
                $data = $item->content_data ?? [];

                return [
                    'id' => $item->id,
                    'title' => $item->title,
                    'semester' => $data['semester'] ?? $item->title,
                    'description' => $item->description,
                    'subjects' => $data['subjects'] ?? [],
                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Frequently Asked Questions
        |--------------------------------------------------------------------------
        */

        $faqs = $contents
            ->where('content_type', 'faq')
            ->map(function ($item) {
                $data = $item->content_data ?? [];

                return [
                    'id' => $item->id,
                    'question' => $data['question'] ?? $item->title,
                    'answer' => $data['answer'] ?? $item->description,
                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Course Universities
        |--------------------------------------------------------------------------
        | Uses only the independent common_course_university table.
        |--------------------------------------------------------------------------
        */

        $universities = $courseModel->universities
            ->map(function ($university) {

                $location = trim($university->location ?? '');
                $state = trim($university->state ?? '');
                return [
                    'id' => $university->id,
                    'name' => $university->university_name,
                    'slug' => $university->slug,
                    'location' => $location ?? 'Location not available',
                    'state' => $state ?: (
                        str_contains($location, ',')
                        ? trim(substr($location, strrpos($location, ',') + 1))
                        : ''
                    ),
                    'type' => $university->university_type ?? '',
                    'mode' => $university->study_mode ?? '',
                    'duration' => $university->duration ?? '',
                    'recognition' => $university->recognition ?? '',
                    'specialization' => '',
                    'eligibility' => $university->eligibility ?? '',
                    'description' => $university->description ?? '',
                    'logo' => $university->logo ?? '',
                    'website_url' => $university->website_url ?? '',
                ];
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Course Details
        |--------------------------------------------------------------------------
        */

        $courseDetails = $courseModel->details;
        $educationalQualification = $courseDetails?->educational_qualification
            ?? 'Qualification requirements vary by university.';

        $applicationCourses = ApplicationMasterData::where('type', 'course')
            ->where('status', 1)
            ->orderBy('name')
            ->pluck('name');

        return view('ignition-courses.show', compact(
            'course',
            'courseDetails',
            'specializations',
            'careers',
            'admissionSteps',
            'syllabusSubjects',
            'faqs',
            'universities',
            'educationalQualification',
            'applicationCourses'
        ));
    }
}
