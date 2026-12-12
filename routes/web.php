<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;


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

Route::get('/', function () {
    return view('home');
});

Route::get('/jobs', [JobController::class, 'index']);

Route::get('/jobs/{id}', [JobController::class, 'show'])
 ->whereNumber('id');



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
