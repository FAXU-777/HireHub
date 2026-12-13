<?php

namespace App\Http\Controllers;

use App\Models\JobListing;

class JobController extends Controller
{
    public function index()
    {
        $jobs = JobListing::with('company')->get();

        return view('jobs', ['jobs' => $jobs]);
    }

    public function show($id)
    {
        $job = JobListing::with('company')->findOrFail($id);

        return view('job-detail', ['job' => $job]);
    }
}