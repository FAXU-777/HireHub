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


    public function edit($id){

    $job = JobListing::findOrFail($id);

    $companies = Company::all();

    return view('job-edit', [
        'job' => $job,
        'companies' => $companies
    ]);

    }

    public function update(Request $request, $id)
{
    $job = JobListing::findOrFail($id);

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'company_id' => 'required|exists:companies,id',
        'description' => 'required|string',
        'salary' => 'required|numeric|min:0|max:99999999.99',
    ]);

    $job->update($validated);

    return redirect('/jobs/' . $job->id);
}

public function destroy($id)
{
    $job = JobListing::findOrFail($id);

    $job->delete();

    return redirect('/jobs')
        ->with('success', 'Job deleted successfully.');
}
}