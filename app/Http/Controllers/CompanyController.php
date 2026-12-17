<?php

namespace App\Http\Controllers;
use App\Models\Company;

use Illuminate\Http\Request;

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

    public function create(){
        return view('company-create');   
    }


    public function store(Request $request){
        $validated = $request -> validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'industry' => 'required|string|max:255'
        ]
        );

        Company::create($validated);

        return redirect('/companies');

    }

}
