<?php

namespace App\Http\Controllers;
use App\Models\Company;
use Illuminate\Http\Request;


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

    public function create(){
        $companies = Company::all();

        return view('job-create', ['companies' => $companies]);

    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'company_id' => 'required|exists:companies,id',
        'description' => 'required|string',
        'salary' => 'required|numeric|min:0|max:99999999.99',
    ]);

    JobListing::create($validated);

    return redirect('/jobs');
}
}