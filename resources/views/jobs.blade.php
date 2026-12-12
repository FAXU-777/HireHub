@extends('layouts.app')

@section('title', 'Jobs')

@section('content')

    <h1>Available Jobs</h1>

    @foreach ($jobs as $job)

        <h2>{{ $job['title'] }}</h2>

        <p>Company: {{ $job['company'] }}</p>

        <p>Salary: ${{ $job['salary'] }}</p>

        <a href="/jobs/{{ $job['id'] }}">
            View Details
        </a>

        <hr>

    @endforeach

@endsection