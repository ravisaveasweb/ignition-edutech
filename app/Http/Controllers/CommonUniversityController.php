<?php

namespace App\Http\Controllers;

use App\Models\CommonUniversity;

class CommonUniversityController extends Controller
{
    public function show(string $slug)
    {
        $university = CommonUniversity::query()
            ->where('slug', $slug)
            ->where('status', true)
            ->with([
                'programs',
                'recognitions',
                'specializations',
                'admissionSteps',
                'documents',
                'learningFeatures',
                'careerRoles',
                'statistics',
                'reviews',
                'faqs',
                'benefits',
            ])
            ->firstOrFail();

        return view('common-universities.show', compact('university'));
    }
}