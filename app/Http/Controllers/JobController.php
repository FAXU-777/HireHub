<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JobController extends Controller
{
  private $jobs = [
        [
            'id' => 1,
            'title' => 'Software Developer',
            'company' => 'Google',
            'salary' => 5000
        ],
        [
            'id' => 2,
            'title' => 'Data Analyst',
            'company' => 'Facebook',
            'salary' => 4000
        ],
        [
            'id' => 3,
            'title' => 'Project Manager',
            'company' => 'Amazon',
            'salary' => 6000
        ]
    ];

    public function index()
    {
        return view('jobs', ['jobs' => $this->jobs]);
    }

    public function show($id){
        foreach ($this->jobs as $job){
            if($job ['id'] == $id){
                return view('job-detail', ['job' => $job]);
            } 
        }
        abort(404);
    }

    
}
