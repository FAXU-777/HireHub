@extends('layouts.app')

@section('title', $job->title)

@section('content')

    <h1>{{ $job->title }}</h1>

    <p>
        Company:
        <a href="/companies/{{ $job->company->id }}">
            {{ $job->company->name }}
        </a>

        <a href="/jobs/{{ $job->id }}/edit">Edit Job</a>
    </p>

    <p>Salary: {{ $job->salary }}</p>

    <h2>Job Description</h2>

    <p>{{ $job->description }}</p>

    <a href="/jobs">Back to Jobs</a>

@endsection