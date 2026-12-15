<?php

namespace App\Http\Controllers;

use App\Models\RecognitionUniversity;
use App\Models\RecognitionAuthority;
use App\Models\ApplicationMasterData;

class UniversityRecognitionController extends Controller
{
    public function index()
    {
        $courses = $this->getActiveCourses();

        $universities = RecognitionUniversity::query()
            ->where('status', true)
            ->whereHas('recognitions', function ($query) {
                $query->where('status', true);
            })
            ->with([
                'recognitions' => function ($query) {
                    $query->where('status', true)
                        ->with([
                            'authority',
                            'documents' => function ($documentQuery) {
                                $documentQuery
                                    ->where('status', true)
                                    ->orderBy('sort_order');
                            },
                        ])
                        ->orderBy('sort_order');
                },
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'slug',
                'logo',
                'education_type',
                'location',
                'mode',
                'short_description',
            ]);

        $authorities = RecognitionAuthority::query()
            ->where('status', true)
            ->orderBy('sort_order')
            ->get();

        return view(
            'university-recognition.index',
            compact('universities', 'authorities', 'courses')
        );
    }

    private function getActiveCourses()
    {
        return ApplicationMasterData::where('type', 'course')
            ->where('status', 1)
            ->orderBy('name')
            ->pluck('name');
    }
}
