<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IgnitionCourseController extends Controller
{
    public function index()
{
    return view('ignition-courses.index');
}

public function show($slug)
{
    return view('ignition-courses.show', compact('slug'));
}
}
