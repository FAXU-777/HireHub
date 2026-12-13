@extends('layouts.app')

@section('title', 'Jobs')

@section('content')

    <h1>Available Jobs</h1>

    @foreach ($jobs as $job)

        <div>
            <h2>
                <a href="/jobs/{{ $job->id }}">
                    {{ $job->title }}
                </a>
            </h2>

            <p>Company: {{ $job->company->name }}</p>

            <p>Salary: {{ $job->salary }}</p>
        </div>

        <hr>

    @endforeach

@endsection