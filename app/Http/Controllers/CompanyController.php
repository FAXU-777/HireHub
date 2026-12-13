<?php

namespace App\Http\Controllers;

class CompanyController extends Controller
{
    private $companies = [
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

    public function index()
    {
        return view('companies', ['companies' => $this->companies]);
    }

    public function show($id)
    {
        foreach ($this->companies as $company) {
            if ($company['id'] == $id) {
                return view('company-detail', ['company' => $company]);
            }
        }
        abort(404);
    }
}
