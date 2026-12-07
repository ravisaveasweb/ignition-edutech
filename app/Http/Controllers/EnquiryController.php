<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadRequest;
use App\Mail\EnquiryMail;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Models\CommonUniversity;


class EnquiryController extends Controller
{
    public function store(StoreLeadRequest $request)
    {


    // Resolve university name from its actual database record
        $university = null;

        if ($request->filled('university_slug')) {
            $university = CommonUniversity::where('slug', $request->input('university_slug'))
                ->where('status', true)
                ->firstOrFail();
        }

        $enquiry = Enquiry::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'mobile'  => $request->mobile,
            'program' => $request->input('program') ?: $request->input('course_name'),

                // Save actual university name for common university pages
            'source' => $university?->name
                ?? $request->input('source', 'Website'),

            // 'source'  => $request->source,
            'enquiry_type' => $request->input('enquiry_type'),
        ]);

        Mail::to(config('mail.admin_email'))
            ->send(new EnquiryMail($enquiry));

        return response()->json([
            'success' => true,
            'message' => 'Thank you! We will contact you shortly.'
        ]);
    }
}
