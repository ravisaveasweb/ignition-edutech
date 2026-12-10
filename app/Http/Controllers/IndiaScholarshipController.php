<?php

namespace App\Http\Controllers;

use App\Models\IndiaScholarshipDataset;
use Illuminate\Http\Request;
use App\Models\ApplicationMasterData;


class IndiaScholarshipController extends Controller
{
    public function index(Request $request)
    {
        // Scholarship filter columns
        $filterColumns = [
            'education_qualification', 'gender', 'community', 'religion',
            'annual_percentage', 'income', 'disability', 'sports',
            'exservice_men', 'india',
        ];

          $courses = $this->getActiveCourses();

       
        // Build the main scholarship query
        $query = IndiaScholarshipDataset::query();

        // Apply scholarship search
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . trim($request->input('search')) . '%');
        }

        // Apply selected filters
        foreach ($filterColumns as $column) {
            if ($request->filled($column)) {
                $query->where($column, trim($request->input($column)));
            }
        }

        // Get available scholarships with eligibility counts
        $scholarships = (clone $query)
            ->select('name')
            ->selectRaw('COUNT(*) as eligibility_combinations')
            ->whereNotNull('name')
            ->where('name', '!=', '')
            ->groupBy('name')
            ->orderBy('name')
            ->paginate(12, ['*'], 'scholarship_page')
            ->withQueryString();

        // Get distinct filter options from the database
        $filterColumnsForOptions = [
            'education_qualifications' => 'education_qualification',
            'genders' => 'gender',
            'communities' => 'community',
            'religions' => 'religion',
            'percentages' => 'annual_percentage',
            'incomes' => 'income',
        ];

        $filters = [];

        foreach ($filterColumnsForOptions as $key => $column) {
            $filters[$key] = IndiaScholarshipDataset::query()
                ->whereNotNull($column)
                ->where($column, '!=', '')
                ->distinct()
                ->orderBy($column)
                ->pluck($column);
        }

        // Get selected scholarship eligibility details
        $selectedScholarship = null;
        $eligibilityRecords = null;

        if ($request->filled('scholarship')) {
            $selectedScholarship = trim($request->input('scholarship'));

            $eligibilityQuery = IndiaScholarshipDataset::query()
                ->where('name', $selectedScholarship);

            // Apply active filters to eligibility records
            foreach ($filterColumns as $column) {
                if ($request->filled($column)) {
                    $eligibilityQuery->where($column, trim($request->input($column)));
                }
            }

            $eligibilityRecords = $eligibilityQuery
                ->orderBy('education_qualification')
                ->paginate(10, ['*'], 'eligibility_page')
                ->withQueryString();
        }

        // Return the scholarship listing page
        return view('study-india.india-scholarships.index', compact(
            'scholarships',
            'filters',
            'selectedScholarship',
            'eligibilityRecords' , 'courses'
        ));
    }


    private function getActiveCourses()
    {
        return ApplicationMasterData::where('type', 'course')
            ->where('status', 1)
            ->orderBy('name')
            ->pluck('name');
    }
}
