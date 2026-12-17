<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/jobs', [JobController::class, 'index']);

Route :: get('/jobs/create', [JobController::class, 'create']);

Route :: post('/jobs' , [JobController::class, 'store']);


Route::get('/jobs/{id}', [JobController::class, 'show'])
    ->whereNumber('id');

Route::get('/jobs/{id}/edit', [JobController::class, 'edit'])
    ->whereNumber('id');

Route::put('/jobs/{id}', [JobController::class, 'update'])
    ->whereNumber('id');

Route::delete('/jobs/{id}', [JobController::class, 'destroy'])
    ->whereNumber('id');




Route::get('/companies', [CompanyController::class, 'index']);

Route::get('/companies/{id}', [CompanyController::class, 'show'])->whereNumber('id');

Route::get('/companies/create', [CompanyController::class, 'create']);

Route::post('/companies', [CompanyController::class, 'store']);

