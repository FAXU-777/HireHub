<?php

use Illuminate\Support\Facades\Route;

$companies = [
    [
        'id' => 1,
        'name' => 'Exadel',
        'location' => 'Georgia',
        'industry' => 'Software Development',
    ],
    [
        'id' => 2,
        'name' => 'Google',
        'location' => 'USA',
        'industry' => 'Technology',
    ],
    [
        'id' => 3,
        'name' => 'Amazon',
        'location' => 'USA',
        'industry' => 'E-commerce',
    ],
];

$jobs = [
    [
        'id' => 1,
        'title' => 'Software Developer',
        'company' => 'Google',
        'salary' => 5000,
    ],
    [
        'id' => 2,
        'title' => 'Data Analyst',
        'company' => 'Facebook',
        'salary' => 4000,
    ],
    [
        'id' => 3,
        'title' => 'Project Manager',
        'company' => 'Amazon',
        'salary' => 6000,
    ],
];

Route::get('/', function () {
    return view('home');
});

Route::get('/jobs', function () use ($jobs) {

    return view('jobs', ['jobs' => $jobs]);
});

Route::get('/jobs/{id}', function ($id) use ($jobs) {

    foreach ($jobs as $job) {
        if ($job['id'] == $id) {
            return view('job-detail', ['job' => $job]);
        }
    }

    abort(404);

})->whereNumber('id');

Route::get('/companies', function () use ($companies) {
    return view('companies', ['companies' => $companies]);
});

Route::get('/companies/{id}', function ($id) use ($companies) {
    foreach ($companies as $company) {
        if ($company['id'] == $id) {
            return view('company-detail', ['company' => $company]);
        }
    }

    abort(404);
})->whereNumber('id');
