<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Welcome to Hire hub';
});

Route::get('/jobs', function () {
    return 'Available Jobs';
});

Route::get('/jobs/{id}', function ($id) {
    return 'Job ID: '.$id;
})->whereNumber('id');

Route::get('/companies', function () {
    return 'Available Companies';
});

Route::get('/companies/{id}', function ($id) {
    return 'Company ID: '.$id;
})->whereNumber('id');
