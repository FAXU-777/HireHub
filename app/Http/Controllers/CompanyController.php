<?php

namespace App\Http\Controllers;
use App\Models\Company;


class CompanyController extends Controller{

    public function index()
    {
        $companies = Company::all();
        return view('companies', ['companies' => $companies]);
    }

    public function show($id)
    {
        $company = Company::findOrFail($id);

        return view('company-detail', ['company' => $company]);
    }

}
