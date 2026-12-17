@extends('layouts.app')

@section('title', $job->title)

@section('content')

    <h1>{{ $job->title }}</h1>

    <p>
        Company:
        <a href="/companies/{{ $job->company->id }}">
            {{ $job->company->name }}
        </a>
    </p>

    <p>Salary: {{ $job->salary }}</p>

    <h2>Job Description</h2>

    <p>{{ $job->description }}</p>

    <hr>

    <a href="/jobs/{{ $job->id }}/edit">Edit Job</a>

    <br><br>

    <form method="POST"
          action="/jobs/{{ $job->id }}"
          onsubmit="return confirm('Are you sure you want to delete this job?');">

        @csrf
        @method('DELETE')

        <button type="submit" style="color: red;">
            Delete Job
        </button>

    </form>

    <br>

    <a href="/jobs">Back to Jobs</a>

@endsection