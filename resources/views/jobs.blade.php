@extends('layouts.app')

@section('title', 'Jobs')

@section('content')

    <h1>Available Jobs</h1>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <a href="/jobs/create">+ Create Job</a>

    <hr>

    @foreach ($jobs as $job)

        <h2>
            <a href="/jobs/{{ $job->id }}">
                {{ $job->title }}
            </a>
        </h2>

        <p>Company: {{ $job->company->name }}</p>

        <p>Salary: {{ $job->salary }}</p>

        <hr>

    @endforeach

@endsection